<?php

namespace App\Services\Ads;

use App\Models\User;
use Illuminate\Http\Request;

/**
 * Who is asking for ads. Premium and department always come from the
 * server (the user record), never from client headers or params.
 */
class AdViewer
{
    public ?User $user;
    public ?int $userId;
    public string $viewerHash;
    public ?string $ipHash;
    public string $audience; // guest|registered_free|premium
    public bool $isPremium;
    public ?int $departmentId;

    public function __construct(?User $user, string $viewerHash, ?string $ipHash, bool $isPremium, ?int $departmentId)
    {
        $this->user = $user;
        $this->userId = $user ? (int) $user->id : null;
        $this->viewerHash = $viewerHash;
        $this->ipHash = $ipHash;
        $this->isPremium = $isPremium;
        $this->audience = $user ? ($isPremium ? 'premium' : 'registered_free') : 'guest';
        $this->departmentId = $departmentId;
    }

    public static function fromRequest(Request $request, bool $resolvePremium = true): self
    {
        $user = auth('sanctum')->user();
        if (! $user instanceof User) {
            $user = null;
        }

        $isPremium = false;
        if ($user && $resolvePremium) {
            try {
                $isPremium = (bool) $user->isPremium();
            } catch (\Throwable $e) {
                // A failing Premium check is reported; the user is treated as free.
                report($e);
                $isPremium = false;
            }
        }

        $departmentId = null;
        if ($user) {
            $departmentId = $user->department_id ? (int) $user->department_id : null;
        } else {
            $dept = $request->query('department_id');
            if (is_scalar($dept) && ctype_digit((string) $dept) && (int) $dept > 0) {
                $departmentId = (int) $dept;
            }
        }

        $ip = (string) $request->ip();
        $ipHash = $ip !== '' ? self::hmac('ip|'.$ip) : null;

        if ($user) {
            $viewerKey = 'u:'.$user->id;
        } else {
            $header = $request->header('X-Ad-Viewer');
            if (is_string($header) && preg_match('/^[A-Za-z0-9_-]{8,64}$/', $header)) {
                $viewerKey = 'v:'.$header;
            } else {
                $viewerKey = 'ip:'.$ip.'|'.substr((string) $request->userAgent(), 0, 200);
            }
        }

        return new self($user, self::hmac($viewerKey), $ipHash, $isPremium, $departmentId);
    }

    /** Raw viewer id for rate limiting (header or IP). */
    public static function rateKey(Request $request): string
    {
        $header = $request->header('X-Ad-Viewer');
        $viewer = is_string($header) && preg_match('/^[A-Za-z0-9_-]{8,64}$/', $header) ? $header : '-';

        return $viewer.'|'.$request->ip();
    }

    public static function hmac(string $value): string
    {
        return substr(hash_hmac('sha256', $value, AdTrackingToken::key()), 0, 40);
    }
}
