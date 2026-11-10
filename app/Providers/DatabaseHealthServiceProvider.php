<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DatabaseHealthServiceProvider extends ServiceProvider
{
    /**
     * Maximum number of connection retry attempts.
     */
    protected int $maxRetries = 5;

    /**
     * Delay between retries in milliseconds (exponential backoff).
     */
    protected int $baseDelay = 1000;

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('db.health', function () {
            return $this;
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningUnitTests() || $this->app->environment('testing') || ($this->app->runningInConsole() && str_contains(implode(' ', $_SERVER['argv'] ?? []), 'test'))) { return; }
        // Test database connection on startup
        $this->testConnection();
    }

    /**
     * Test database connection with retry logic.
     */
    public function testConnection(): bool
    {
        $attempt = 1;
        
        while ($attempt <= $this->maxRetries) {
            try {
                DB::connection()->getPdo();
                DB::connection()->select('SELECT 1');
                
                if ($attempt > 1) {
                    Log::info("Database connection successful after {$attempt} attempts");
                }
                
                return true;
            } catch (\Exception $e) {
                $delay = $this->baseDelay * pow(2, $attempt - 1);
                
                Log::warning("Database connection attempt {$attempt} failed: {$e->getMessage()}. Retrying in {$delay}ms...");
                
                if ($attempt < $this->maxRetries) {
                    usleep($delay * 1000); // Convert to microseconds
                }
                
                $attempt++;
            }
        }
        
        Log::error("Database connection failed after {$this->maxRetries} attempts");
        return false;
    }

    /**
     * Check if database is connected.
     */
    public function isConnected(): bool
    {
        try {
            DB::connection()->getPdo();
            DB::connection()->select('SELECT 1');
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get database health status with details.
     */
    public function getHealthStatus(): array
    {
        $status = [
            'connected' => false,
            'connection' => config('database.default'),
            'host' => config('database.connections.' . config('database.default') . '.host'),
            'database' => config('database.connections.' . config('database.default') . '.database'),
            'error' => null,
            'timestamp' => now()->toIso8601String(),
        ];

        try {
            DB::connection()->getPdo();
            DB::connection()->select('SELECT 1');
            $status['connected'] = true;
            
            // Get additional metrics
            $status['tables_count'] = $this->getTablesCount();
            $status['metrics'] = [
                'uptime' => $this->getDatabaseUptime(),
                'version' => $this->getDatabaseVersion(),
            ];
        } catch (\Exception $e) {
            $status['error'] = $e->getMessage();
        }

        return $status;
    }

    /**
     * Get count of database tables.
     */
    protected function getTablesCount(): ?int
    {
        try {
            $connection = config('database.default');
            $database = config('database.connections.' . $connection . '.database');
            
            if ($connection === 'mysql') {
                $result = DB::select("SHOW TABLES");
                return count($result);
            } elseif ($connection === 'pgsql') {
                $result = DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");
                return count($result);
            } elseif ($connection === 'sqlite') {
                $result = DB::select("SELECT name FROM sqlite_master WHERE type='table'");
                return count($result);
            }
            
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get database uptime.
     */
    protected function getDatabaseUptime(): ?string
    {
        try {
            $connection = config('database.default');
            
            if ($connection === 'mysql') {
                $result = DB::select("SHOW STATUS LIKE 'Uptime'");
                if (!empty($result)) {
                    $seconds = (int) $result[0]->Value;
                    return $this->formatDuration($seconds);
                }
            } elseif ($connection === 'pgsql') {
                $result = DB::select("SELECT EXTRACT(EPOCH FROM (now() - pg_postmaster_start_time())) as uptime");
                if (!empty($result)) {
                    return $this->formatDuration((int) $result[0]->uptime);
                }
            }
            
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get database version.
     */
    protected function getDatabaseVersion(): ?string
    {
        try {
            $result = DB::select('SELECT version() as version');
            return $result[0]->version ?? null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Format duration in human readable format.
     */
    protected function formatDuration(int $seconds): string
    {
        $days = floor($seconds / 86400);
        $hours = floor(($seconds % 86400) / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        $parts = [];
        if ($days > 0) $parts[] = "{$days}d";
        if ($hours > 0) $parts[] = "{$hours}h";
        if ($minutes > 0) $parts[] = "{$minutes}m";
        if ($secs > 0 || empty($parts)) $parts[] = "{$secs}s";

        return implode(' ', $parts);
    }
}
