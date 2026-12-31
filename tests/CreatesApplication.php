<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    public function createApplication()
    {
        $app = require __DIR__ . '/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        $this->refuseRealDatabase($app);

        return $app;
    }

    /**
     * Many tests erase the database they are connected to. On 31 December 2026
     * one of them erased the live database, so tests only run on a database with
     * "test" in its name (or SQLite in memory).
     */
    private function refuseRealDatabase($app): void
    {
        $connection = $app['config']['database.default'];
        $database = (string) $app['config']["database.connections.{$connection}.database"];

        if ($database !== ':memory:' && ! str_contains(strtolower(basename($database)), 'test')) {
            fwrite(STDERR, "\nTESTS STOPPED. They would erase the database \"{$database}\".\n"
                . "Use a separate database with \"test\" in its name, never on the live server.\n");
            exit(1);
        }
    }
}
