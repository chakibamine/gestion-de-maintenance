<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpVerificationMail;

class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Middleware is handled in routes
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        if (!$token = auth()->attempt($validator->validated())) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // After successful auth, check subscriptions on user's opticiens unless superuser
        $user = auth()->user();
        try {
            if (!($user && method_exists($user, 'isSuperuser') && $user->isSuperuser())) {
                $hasAnyOpticien = method_exists($user, 'opticiens') ? $user->opticiens()->exists() : false;
                if ($hasAnyOpticien) {
                    // Only enforce VIP if the user belongs to at least one opticien
                    $hasVip = $user->opticiens()->where('isVip', true)->exists();
                    if (!$hasVip) {
                        // Invalidate issued token and block login for non-VIP members
                        try { auth()->logout(); } catch (\Throwable $e) {}
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Votre abonnement a expiré. Veuillez renouveler pour accéder à la plateforme.'
                        ], 403);
                    }
                }

                // Check if any opticien has a subscription that ends today or earlier
                $opticiens = method_exists($user, 'opticiens') ? $user->opticiens()->get() : collect();
                foreach ($opticiens as $opticien) {
                    if (!empty($opticien->DateFinAbonnement)) {
                        $end = Carbon::parse($opticien->DateFinAbonnement);
                        // If subscription ends today or earlier, disable VIP
                        if ($end->isSameDay(Carbon::today()) || $end->lessThan(Carbon::today())) {
                            if ($opticien->isVip) {
                                $opticien->isVip = false;
                                $opticien->save();
                            }
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fail open if relation missing
        }

        return $this->createNewToken($token);
    }

    /**
     * Register a User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|between:2,100',
            'email' => 'required|string|email|max:100',
            'password' => 'required|string|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            $firstKey = array_key_first($errors);
            $firstMessage = $firstKey ? ($errors[$firstKey][0] ?? 'Invalid data') : 'Invalid data';
            return response()->json([
                'status' => 'error',
                'message' => $firstMessage,
                'errors' => $errors,
            ], 422);
        }

        // If user exists and not verified, regenerate OTP and return success
        $user = User::where('email', $request->email)->first();
        if ($user) {
            if (!$user->email_verified_at) {
                $otp = (string) random_int(100000, 999999);
                $user->otp_code = $otp;
                $user->otp_expires_at = Carbon::now()->addMinutes(15);
                $user->save();
                try { Mail::to($user->email)->send(new OtpVerificationMail($otp)); } catch (\Throwable $e) {}
                return response()->json([
                    'status' => 'success',
                    'message' => 'OTP renvoyé. Veuillez vérifier votre email.',
                    'debug_otp' => app()->environment('local') ? $otp : null,
                ], 200);
            }
            return response()->json(['status' => 'error', 'message' => 'Email déjà enregistré'], 409);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Generate OTP and save
        $otp = (string) random_int(100000, 999999);
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(15);
        $user->save();

        // Send OTP via email
        try {
            Mail::to($user->email)->send(new OtpVerificationMail($otp));
        } catch (\Throwable $e) {}

        return response()->json([
            'status' => 'success',
            'message' => 'User registered. Please verify OTP sent to your email.',
            // In development you may expose OTP for testing; remove in production
            'debug_otp' => app()->environment('local') ? $otp : null,
        ], 201);
    }

    public function resendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }
        if ($user->email_verified_at) {
            return response()->json(['status' => 'success', 'message' => 'Email already verified']);
        }
        $otp = (string) random_int(100000, 999999);
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(15);
        $user->save();
        try {
            Mail::to($user->email)->send(new OtpVerificationMail($otp));
        } catch (\Throwable $e) {}
        return response()->json([
            'status' => 'success',
            'message' => 'OTP resent successfully',
            'debug_otp' => app()->environment('local') ? $otp : null,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string',
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }
        if (!$user->otp_code || !$user->otp_expires_at) {
            return response()->json(['status' => 'error', 'message' => 'OTP not generated'], 400);
        }
        if (Carbon::now()->greaterThan(Carbon::parse($user->otp_expires_at))) {
            return response()->json(['status' => 'error', 'message' => 'OTP expired'], 400);
        }
        if ($user->otp_code !== $request->otp) {
            return response()->json(['status' => 'error', 'message' => 'Invalid OTP'], 400);
        }
        $user->email_verified_at = Carbon::now();
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        // Login user after verification
        $token = auth()->login($user);
        return $this->createNewToken($token);
    }

    /**
     * Send password reset OTP to user's email
     */
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();
        // Always return success to avoid user enumeration
        if (!$user) {
            return response()->json(['status' => 'success', 'message' => 'Si un compte existe, un OTP a été envoyé']);
        }
        $otp = (string) random_int(100000, 999999);
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(15);
        $user->save();
        try { Mail::to($user->email)->send(new OtpVerificationMail($otp)); } catch (\Throwable $e) {}
        return response()->json([
            'status' => 'success',
            'message' => 'OTP envoyé à votre email',
            'debug_otp' => app()->environment('local') ? $otp : null,
        ]);
    }

    /**
     * Reset password using OTP
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|string',
            'password' => 'required|string|confirmed|min:6',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            $firstKey = array_key_first($errors);
            $firstMessage = $firstKey ? ($errors[$firstKey][0] ?? 'Invalid data') : 'Invalid data';
            return response()->json([
                'status' => 'error',
                'message' => $firstMessage,
                'errors' => $errors,
            ], 422);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user || !$user->otp_code || !$user->otp_expires_at) {
            return response()->json(['status' => 'error', 'message' => 'OTP invalide'], 400);
        }
        if (Carbon::now()->greaterThan(Carbon::parse($user->otp_expires_at))) {
            return response()->json(['status' => 'error', 'message' => 'OTP expiré'], 400);
        }
        if ($user->otp_code !== $request->otp) {
            return response()->json(['status' => 'error', 'message' => 'OTP invalide'], 400);
        }
        $user->password = Hash::make($request->password);
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();
        return response()->json(['status' => 'success', 'message' => 'Mot de passe réinitialisé avec succès']);
    }

    /**
     * Validate reset OTP without consuming it
     */
    public function validateResetOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string',
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user || !$user->otp_code || !$user->otp_expires_at) {
            return response()->json(['status' => 'error', 'message' => 'OTP invalide'], 400);
        }
        if (Carbon::now()->greaterThan(Carbon::parse($user->otp_expires_at))) {
            return response()->json(['status' => 'error', 'message' => 'OTP expiré'], 400);
        }
        if ($user->otp_code !== $request->otp) {
            return response()->json(['status' => 'error', 'message' => 'OTP invalide'], 400);
        }
        return response()->json(['status' => 'success', 'message' => 'OTP valide']);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'User successfully signed out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->createNewToken(auth()->refresh());
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function userProfile()
    {
        return response()->json(auth()->user());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function createNewToken($token)
    {
        $user = auth()->user();

        // Determine associated opticien id and name (prefer VIP, else first associated)
        $opticienId = null;
        $opticienName = null;
        $roleForSelectedOpticien = null;
        $permissionsForSelectedOpticien = [
            'can_edit' => false,
            'can_delete' => false,
            'can_view_reports' => false,
        ];
        try {
            if ($user && method_exists($user, 'opticiens')) {
                $vip = $user->opticiens()->where('isVip', true)->first();
                if ($vip) {
                    $opticienId = $vip->id;
                    $opticienName = $vip->name ?? null;
                } else {
                    $first = $user->opticiens()->first();
                    if ($first) {
                        $opticienId = $first->id;
                        $opticienName = $first->name ?? null;
                    }
                }

                // Resolve role and permissions for the selected opticien (if any)
                if ($opticienId) {
                    $membership = $user->opticiens()->where('opticien_id', $opticienId)->first();
                    if ($membership && $membership->pivot) {
                        $roleForSelectedOpticien = $membership->pivot->role ?? null;
                        $permissionsForSelectedOpticien = [
                            'can_edit' => (bool) ($membership->pivot->can_edit ?? false),
                            'can_delete' => (bool) ($membership->pivot->can_delete ?? false),
                            'can_view_reports' => (bool) ($membership->pivot->can_view_reports ?? false),
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fail open if relation is missing
        }

        // Attach opticienid to user payload so frontend localStorage includes it
        try {
            if ($user) {
                $user->setAttribute('opticienid', $opticienId);
                $user->setAttribute('opticienname', $opticienName);
                $user->setAttribute('role', $roleForSelectedOpticien);
                $user->setAttribute('permissions', $permissionsForSelectedOpticien);
            }
        } catch (\Throwable $e) {}

        // If superuser, reflect that in top-level role and permissions
        if ($user && method_exists($user, 'isSuperuser') && $user->isSuperuser()) {
            $roleForSelectedOpticien = 'superuser';
            $permissionsForSelectedOpticien = [
                'can_edit' => true,
                'can_delete' => true,
                'can_view_reports' => true,
            ];
        }

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60,
            'user' => $user,
            // Added for client convenience
            'name' => $user ? $user->name : null,
            'opticienid' => $opticienId,
            'opticienname' => $opticienName,
            'role' => $roleForSelectedOpticien,
            'permissions' => $permissionsForSelectedOpticien,
        ]);
    }
}
