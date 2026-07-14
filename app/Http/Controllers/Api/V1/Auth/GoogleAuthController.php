<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\User;
use App\Models\UserActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends BaseController
{
    /**
     * Redirect the user to Google for authentication.
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    /**
     * Handle the callback from Google (web).
     *
     * Authenticates or registers a user based on the Google OAuth response.
     *
     * @return \Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return $this->errorResponse('Unable to complete Google authentication. Please try again.', 422);
        }

        $user = User::where('google_id', $googleUser->id)->first();

        if ($user) {
            Auth::login($user);
            $token = $user->createToken('auth-token')->plainTextToken;

            UserActivityLog::create([
                'user_id' => $user->id,
                'activity_type' => 'login',
                'description' => 'Logged in with Google',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $this->successResponse([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_premium' => $user->isPremium(),
                    'avatar' => $user->avatar,
                ],
                'token' => $token,
            ], 'Successfully logged in with Google');
        }

        $existingUser = User::where('email', $googleUser->email)->first();

        if ($existingUser) {
            if ($existingUser->google_id !== null) {
                return $this->errorResponse('This email is already associated with another Google account.', 409);
            }

            $existingUser->update([
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'email_verified' => true,
            ]);

            Auth::login($existingUser);
            $token = $existingUser->createToken('auth-token')->plainTextToken;

            UserActivityLog::create([
                'user_id' => $existingUser->id,
                'activity_type' => 'login',
                'description' => 'Linked and logged in with Google',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $this->successResponse([
                'user' => [
                    'id' => $existingUser->id,
                    'name' => $existingUser->name,
                    'email' => $existingUser->email,
                    'role' => $existingUser->role,
                    'is_premium' => $existingUser->isPremium(),
                    'avatar' => $existingUser->avatar,
                ],
                'token' => $token,
            ], 'Successfully linked Google account');
        }

        $user = User::create([
            'name' => $googleUser->name,
            'email' => $googleUser->email,
            'google_id' => $googleUser->id,
            'avatar' => $googleUser->avatar,
            'email_verified' => true,
            'password' => Hash::make(\Illuminate\Support\Str::random(24)),
            'role' => 'student',
        ]);

        if (class_exists(Role::class)) {
            $studentRole = \App\Models\Role::where('slug', 'student')->first();
            if ($studentRole) {
                $user->roles()->sync([$studentRole->id]);
            }
        }

        Auth::login($user);
        $token = $user->createToken('auth-token')->plainTextToken;

        UserActivityLog::create([
            'user_id' => $user->id,
            'activity_type' => 'registration',
            'description' => 'Registered with Google',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return $this->createdResponse([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_premium' => $user->isPremium(),
                'avatar' => $user->avatar,
            ],
            'token' => $token,
        ], 'Successfully registered with Google');
    }

    /**
     * Authenticate or register a user via Google from a mobile app.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handleGoogleMobile(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'google_id' => 'required|string',
            'email' => 'required|email',
            'name' => 'required|string',
            'avatar' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $user = User::where('google_id', $request->google_id)->first();

        if ($user) {
            Auth::login($user);
            $token = $user->createToken('auth-token')->plainTextToken;

            UserActivityLog::create([
                'user_id' => $user->id,
                'activity_type' => 'login',
                'description' => 'Logged in with Google (Mobile)',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $this->successResponse([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_premium' => $user->isPremium(),
                    'avatar' => $user->avatar,
                ],
                'token' => $token,
            ], 'Successfully logged in with Google');
        }

        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            $existingUser->update([
                'google_id' => $request->google_id,
                'avatar' => $request->avatar ?? $existingUser->avatar,
                'email_verified' => true,
            ]);

            Auth::login($existingUser);
            $token = $existingUser->createToken('auth-token')->plainTextToken;

            UserActivityLog::create([
                'user_id' => $existingUser->id,
                'activity_type' => 'login',
                'description' => 'Linked and logged in with Google (Mobile)',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $this->successResponse([
                'user' => [
                    'id' => $existingUser->id,
                    'name' => $existingUser->name,
                    'email' => $existingUser->email,
                    'role' => $existingUser->role,
                    'is_premium' => $existingUser->isPremium(),
                    'avatar' => $existingUser->avatar,
                ],
                'token' => $token,
            ], 'Successfully linked Google account');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'google_id' => $request->google_id,
            'avatar' => $request->avatar,
            'email_verified' => true,
            'password' => Hash::make(\Illuminate\Support\Str::random(24)),
            'role' => 'student',
        ]);

        if (class_exists(\App\Models\Role::class)) {
            $studentRole = \App\Models\Role::where('slug', 'student')->first();
            if ($studentRole) {
                $user->roles()->sync([$studentRole->id]);
            }
        }

        Auth::login($user);
        $token = $user->createToken('auth-token')->plainTextToken;

        UserActivityLog::create([
            'user_id' => $user->id,
            'activity_type' => 'registration',
            'description' => 'Registered with Google (Mobile)',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return $this->createdResponse([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_premium' => $user->isPremium(),
                'avatar' => $user->avatar,
            ],
            'token' => $token,
        ], 'Successfully registered with Google');
    }

    /**
     * Link Google account to an existing authenticated user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function linkGoogleAccount(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return $this->unauthorizedResponse('You must be logged in to link your Google account.');
        }

        if ($user->google_id !== null) {
            return $this->validationErrorResponse(['google_id' => ['Your account is already linked to a Google account.']], 'Already linked');
        }

        try {
            return Socialite::driver('google')->stateless()->redirect();
        } catch (\Exception $e) {
            return $this->errorResponse('Unable to connect your Google account. Please try again.', 422);
        }
    }

    /**
     * Handle the callback for linking Google account.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function handleLinkCallback(Request $request): JsonResponse
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return $this->errorResponse('Unable to complete Google authentication. Please try again.', 422);
        }

        $user = Auth::user();

        if (! $user) {
            return $this->unauthorizedResponse('Session expired. Please log in again.');
        }

        $existingGoogleUser = User::where('google_id', $googleUser->id)->first();

        if ($existingGoogleUser && $existingGoogleUser->id !== $user->id) {
            return $this->errorResponse('This Google account is already linked to another user.', 409);
        }

        $existingEmailUser = User::where('email', $googleUser->email)
            ->where('id', '!=', $user->id)
            ->first();

        if ($existingEmailUser) {
            return $this->errorResponse('This Google email is already registered with another account.', 409);
        }

        $user->update([
            'google_id' => $googleUser->id,
            'avatar' => $googleUser->avatar ?? $user->avatar,
            'email_verified' => true,
        ]);

        return $this->successResponse([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_premium' => $user->isPremium(),
                'avatar' => $user->avatar,
            ],
        ], 'Google account linked successfully');
    }

    /**
     * Unlink Google account from an authenticated user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function unlinkGoogleAccount(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return $this->unauthorizedResponse('You must be logged in to unlink your Google account.');
        }

        if ($user->google_id === null) {
            return $this->validationErrorResponse(['google_id' => ['Your account is not linked to Google.']], 'Not linked');
        }

        if (! $user->password) {
            return $this->validationErrorResponse(
                ['password' => ['Please set a password before unlinking Google. This is required for security.']],
                'Cannot unlink'
            );
        }

        $user->update([
            'google_id' => null,
            'email_verified' => $user->email_verified,
        ]);

        return $this->successResponse(null, 'Google account unlinked successfully');
    }

    /**
     * Check if a Google account can be linked (pre-validation).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkGoogleLink(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'google_email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $googleEmail = $request->google_email;
        $user = $request->user();

        $existingGoogleUser = User::where('google_id', '!=', null)
            ->where('email', $googleEmail)
            ->where('id', '!=', $user ? $user->id : 0)
            ->first();

        if ($existingGoogleUser) {
            return $this->successResponse([
                'can_link' => false,
            ], 'This Google account is already linked to another user.');
        }

        $existingEmailUser = User::where('email', $googleEmail)
            ->where('id', '!=', $user ? $user->id : 0)
            ->first();

        if ($existingEmailUser) {
            return $this->successResponse([
                'can_link' => false,
            ], 'This Google email is already registered with another account.');
        }

        return $this->successResponse([
            'can_link' => true,
        ], 'This Google account can be linked.');
    }
}
