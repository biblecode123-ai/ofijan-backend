<?php

/**
 * Patch GoogleAuthController.php:
 *
 * 1. redirectToGoogle()  – store callback_url in the session before redirecting to Google
 * 2. handleGoogleCallback() – redirect to the frontend callback URL with
 *    ?success=1&token=...&user=...&message=... instead of returning JSON
 *
 * Run once from the project root: php fix_google_redirect.php
 */

$file = __DIR__ . '/app/Http/Controllers/GoogleAuthController.php';
$raw  = file_get_contents($file);

// Normalise line-endings so our heredoc strings match
$content = str_replace("\r\n", "\n", $raw);

// ─────────────────────────────────────────────────────────────────
// 1. Patch redirectToGoogle()
// ─────────────────────────────────────────────────────────────────
$oldRedirect = <<<'OLD'
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }
OLD;

$newRedirect = <<<'NEW'
    public function redirectToGoogle(Request $request)
    {
        // Store the frontend callback URL in the session so handleGoogleCallback
        // can redirect back to it after authentication completes.
        if ($request->has('callback_url')) {
            session(['google_callback_url' => $request->query('callback_url')]);
        }

        return Socialite::driver('google')->stateless()->redirect();
    }
NEW;

// ─────────────────────────────────────────────────────────────────
// Helper: build a redirect URL that carries auth data back to the
// frontend's /auth/google/callback page.
// ─────────────────────────────────────────────────────────────────
$helperMethod = <<<'HELPER'

    /**
     * Build the frontend redirect URL after a successful Google OAuth exchange.
     * The frontend /auth/google/callback page reads these query params and sends
     * a postMessage to the opener window.
     */
    private function buildFrontendRedirect(array $userData, string $token, string $message): \Illuminate\Http\RedirectResponse
    {
        // Retrieve the frontend callback URL stored before the Google redirect.
        // Fall back to the APP_URL env variable so it always resolves somewhere.
        $callbackUrl = session('google_callback_url')
            ?? config('app.frontend_url', config('app.url')) . '/auth/google/callback';

        session()->forget('google_callback_url');

        $params = http_build_query([
            'success' => '1',
            'token'   => $token,
            'user'    => urlencode(json_encode($userData)),
            'message' => $message,
        ]);

        return redirect($callbackUrl . '?' . $params);
    }

    /**
     * Build the frontend redirect URL for an error.
     */
    private function buildFrontendErrorRedirect(string $error): \Illuminate\Http\RedirectResponse
    {
        $callbackUrl = session('google_callback_url')
            ?? config('app.frontend_url', config('app.url')) . '/auth/google/callback';

        session()->forget('google_callback_url');

        $params = http_build_query(['error' => $error]);

        return redirect($callbackUrl . '?' . $params);
    }

HELPER;

// ─────────────────────────────────────────────────────────────────
// 2. Patch handleGoogleCallback() – replace every response()->json()
//    with a redirect, and fix the error catch block too.
// ─────────────────────────────────────────────────────────────────

// 2a. Error catch block
$oldCatch = <<<'OLD'
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to authenticate with Google',
                'message' => 'Unable to complete Google authentication. Please try again.',
            ], 422);
        }
OLD;

$newCatch = <<<'NEW'
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return $this->buildFrontendErrorRedirect('Failed to authenticate with Google. Please try again.');
        }
OLD;
// NOTE: "OLD" label reused intentionally for multi-step; we're using separate find/replace pairs.

// Actually keep separate variables to avoid confusion:
$patch2a_old = <<<'OLD'
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to authenticate with Google',
                'message' => 'Unable to complete Google authentication. Please try again.',
            ], 422);
        }
OLD;

$patch2a_new = <<<'NEW'
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return $this->buildFrontendErrorRedirect('Failed to authenticate with Google. Please try again.');
        }
NEW;

// 2b. "User exists" success response
$patch2b_old = <<<'OLD'
            return response()->json([
                'message' => 'Successfully logged in with Google',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_premium' => $user->isPremium(),
                    'avatar' => $user->avatar,
                ],
                'token' => $token,
            ]);
        }

        // Check if user exists with the same email
OLD;

$patch2b_new = <<<'NEW'
            return $this->buildFrontendRedirect([
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'role'       => $user->role,
                'is_premium' => $user->isPremium(),
                'avatar'     => $user->avatar,
            ], $token, 'Successfully logged in with Google');
        }

        // Check if user exists with the same email
NEW;

// 2c. "Email conflict" JSON → error redirect
$patch2c_old = <<<'OLD'
                return response()->json([
                    'error' => 'Account conflict',
                    'message' => 'This email is already associated with another Google account.',
                    'code' => 'GOOGLE_EMAIL_CONFLICT',
                ], 409);
OLD;

$patch2c_new = <<<'NEW'
                return $this->buildFrontendErrorRedirect('This email is already associated with another Google account.');
NEW;

// 2d. "Linked existing user" success response
$patch2d_old = <<<'OLD'
            return response()->json([
                'message' => 'Successfully linked Google account',
                'user' => [
                    'id' => $existingUser->id,
                    'name' => $existingUser->name,
                    'email' => $existingUser->email,
                    'role' => $existingUser->role,
                    'is_premium' => $existingUser->isPremium(),
                    'avatar' => $existingUser->avatar,
                ],
                'token' => $token,
            ]);
        }

        // Create new user
OLD;

$patch2d_new = <<<'NEW'
            return $this->buildFrontendRedirect([
                'id'         => $existingUser->id,
                'name'       => $existingUser->name,
                'email'      => $existingUser->email,
                'role'       => $existingUser->role,
                'is_premium' => $existingUser->isPremium(),
                'avatar'     => $existingUser->avatar,
            ], $token, 'Successfully linked Google account');
        }

        // Create new user
NEW;

// 2e. "New user registered" success response
$patch2e_old = <<<'OLD'
        return response()->json([
            'message' => 'Successfully registered with Google',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_premium' => $user->isPremium(),
                'avatar' => $user->avatar,
            ],
            'token' => $token,
        ], 201);
    }

    /**
     * Link Google account to an existing authenticated user.
OLD;

$patch2e_new = <<<'NEW'
        return $this->buildFrontendRedirect([
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'role'       => $user->role,
            'is_premium' => $user->isPremium(),
            'avatar'     => $user->avatar,
        ], $token, 'Successfully registered with Google');
    }

    /**
     * Link Google account to an existing authenticated user.
NEW;

// ─── Apply all patches ────────────────────────────────────────────

$patches = [
    [$oldRedirect,   $newRedirect],
    [$patch2a_old,   $patch2a_new],
    [$patch2b_old,   $patch2b_new],
    [$patch2c_old,   $patch2c_new],
    [$patch2d_old,   $patch2d_new],
    [$patch2e_old,   $patch2e_new],
];

$totalReplaced = 0;

foreach ($patches as $i => [$search, $replace]) {
    $new = str_replace($search, $replace, $content, $count);
    if ($count === 0) {
        echo "WARNING: patch " . ($i + 1) . " – pattern not found.\n";
    } else {
        $totalReplaced += $count;
        $content = $new;
        echo "Patch " . ($i + 1) . " applied ({$count} replacement(s)).\n";
    }
}

// 3. Insert the two helper methods just before the closing brace of redirectToGoogle,
//    i.e. right after the patched redirectToGoogle block and before handleGoogleCallback.
//    Find the boundary and inject.
$insertAfter = <<<'MARKER'
        return Socialite::driver('google')->stateless()->redirect();
    }

    /**
     * Handle the callback from Google.
MARKER;

$insertWith  = <<<'INJECT'
        return Socialite::driver('google')->stateless()->redirect();
    }

INJECT;

// Append the helper right between the two methods
$helperInjected = str_replace(
    "        return Socialite::driver('google')->stateless()->redirect();\n    }\n\n    /**\n     * Handle the callback from Google.",
    "        return Socialite::driver('google')->stateless()->redirect();\n    }\n" . $helperMethod . "\n    /**\n     * Handle the callback from Google.",
    $content,
    $helperCount
);

if ($helperCount === 0) {
    echo "WARNING: helper injection point not found.\n";
} else {
    $content = $helperInjected;
    echo "Helper methods injected ({$helperCount} time(s)).\n";
}

// Restore CRLF and write
$output = str_replace("\n", "\r\n", $content);
file_put_contents($file, $output);

echo "\nDone. Total patches applied: {$totalReplaced}.\n";
