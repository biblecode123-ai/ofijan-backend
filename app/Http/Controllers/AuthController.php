<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\StudentActivityLog;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Register a new user
     *
     * SECURITY: Uses RegisterRequest for input validation and sanitization
     *
     * @param  RegisterRequest  $request
     * @param  TelegramService  $telegramService
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(RegisterRequest $request, TelegramService $telegramService): \Illuminate\Http\JsonResponse
    {
        // Validation is handled by RegisterRequest
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student', // SECURITY: Always default to student role
            'is_active' => true, // SET TO ACTIVE BY DEFAULT
            'telegram_username' => $validated['telegram_username'] ?? null,
            'telegram_chat_id' => $validated['telegram_chat_id'] ?? null,
        ]);

        // Create token for the user
        $token = $user->createToken('auth_token')->plainTextToken;

        // Log the registration (security monitoring)
        \Log::info('User registered successfully', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
        ]);

        // Notify admins via Telegram
        $telegramService->notifyAdmins("🆕 <b>New User Registered!</b>\n\nName: {$user->name}\nEmail: {$user->email}\nRole: {$user->role}");

        // Log to Activity Log
        StudentActivityLog::create([
            'student_id' => $user->id,
            'activity_type' => 'registration',
            'description' => 'User registered a new account',
        ]);

        return response()->json([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * Login user and create token
     *
     * SECURITY: Uses LoginRequest for input validation
     * Rate limiting is handled by Laravel's throttle middleware
     *
     * @param  LoginRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(LoginRequest $request): \Illuminate\Http\JsonResponse
    {
        // Validation is handled by LoginRequest
        
        if (! Auth::attempt($request->only('email', 'password'))) {
            // Log failed login attempt (security monitoring)
            \Log::warning('Failed login attempt', [
                'email' => $request->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Invalid login credentials',
            ], 401);
        }

        $user = User::where('email', $request->email)->first();

        // Check if user account is active
        if (!$user->is_active) {
            \Log::warning('Inactive user attempted login', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Your account is currently inactive. Please contact the administrator.',
            ], 403);
        }

        // Create token for the user with limited abilities and expiration
        $token = $user->createToken('auth_token', [
            'read:profile',
            'update:profile', 
            'read:exams',
            'exams:attempt',
            'read:questions',
            'submit:answers'
        ], ['expires_at' => now()->addHours(2)])->plainTextToken;

        // Log successful login (security monitoring)
        \Log::info('User logged in successfully', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
        ]);

        // Log to Activity Log
        StudentActivityLog::create([
            'student_id' => $user->id,
            'activity_type' => 'login',
            'description' => 'User logged into the system',
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * Get authenticated user profile
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function profile(Request $request): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'user' => new UserResource($request->user()->load(['studentScholarshipPreferences', 'studentExamPreferences', 'studentActivityLogs'])),
        ]);
    }

    /**
     * Update user profile
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,'.$user->id,
            'telegram_username' => 'nullable|string|max:255',
            'telegram_chat_id' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->update($request->only(['name', 'email', 'telegram_username', 'telegram_chat_id']));

        return response()->json([
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Change password
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function changePassword(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => [
                'required',
                'string',
                'min:12', // Increased minimum length
                'confirmed', // Must match password_confirmation
                // Enforce password complexity
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/',
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        // Check current password
        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect',
            ], 422);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Password changed successfully',
        ]);
    }

    /**
     * Send password reset link to user's email
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function forgotPassword(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'We could not find a user with that email address.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Generate a random token instead of using the default reset link
        $user = User::where('email', $request->email)->first();

        // Create a simple reset token stored in the user's record or a separate table
        // For simplicity, we'll use Laravel's built-in password broker
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => 'We have emailed your password reset link to your registered email address!',
            ], 200);
        }

        return response()->json([
            'message' => 'Unable to send reset link. Please try again later.',
        ], 500);
    }

    /**
     * Reset user's password
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function resetPassword(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
            'token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid input data.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                // Revoke all tokens for security after password reset
                $user->tokens()->delete();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'Your password has been reset successfully!',
            ], 200);
        }

        return response()->json([
            'message' => 'This password reset token is invalid or has expired.',
        ], 400);
    }

    /**
     * Logout user (revoke token)
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request): \Illuminate\Http\JsonResponse
    {
        // Log to Activity Log before revoking token
        StudentActivityLog::create([
            'student_id' => $request->user()->id,
            'activity_type' => 'logout',
            'description' => 'User logged out of the system',
        ]);

        // Revoke the token that was used to authenticate the current request
        /** @var \Laravel\Sanctum\PersonalAccessToken $token */
        $token = $request->user()->currentAccessToken();
        $token->delete();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    /**
     * Logout user from all devices (revoke all tokens)
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logoutAll(Request $request): \Illuminate\Http\JsonResponse
    {
        // Revoke all tokens for the user
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Successfully logged out from all devices',
        ]);
    }
}
