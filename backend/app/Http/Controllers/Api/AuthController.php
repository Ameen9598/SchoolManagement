<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])
            ->orWhere('phone', $data['email'])
            ->first();

        if (! $user || ! Hash::check($data['password'], $user->password) || ! $user->is_active) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = auth('api')->login($user);

        return $this->respondWithToken($token, $user);
    }

    public function sendOtp(Request $request): JsonResponse
    {
        $data = $request->validate(['identifier' => 'required|string']);

        $user = User::where('email', $data['identifier'])
            ->orWhere('phone', $data['identifier'])
            ->first();

        if (! $user) {
            return response()->json(['message' => 'Account not found'], 404);
        }

        $otp = (string) random_int(100000, 999999);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        NotificationLog::create([
            'school_id' => $user->school_id,
            'user_id' => $user->id,
            'channel' => 'sms',
            'title' => 'Login OTP',
            'body' => "Your Kalam International School verification code is {$otp}",
            'status' => 'sent',
        ]);

        return response()->json([
            'message' => 'OTP sent successfully',
            'demo_otp' => app()->environment(['local', 'testing']) ? $otp : null,
        ]);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'identifier' => 'required|string',
            'otp' => 'required|string',
        ]);

        $user = User::where(function ($q) use ($data) {
            $q->where('email', $data['identifier'])
              ->orWhere('phone', $data['identifier']);
        })
            ->where('otp_code', $data['otp'])
            ->where('otp_expires_at', '>', now())
            ->first();

        if (! $user) {
            return response()->json(['message' => 'Invalid or expired OTP'], 401);
        }

        $user->update(['otp_code' => null, 'otp_expires_at' => null]);
        $token = auth('api')->login($user);

        return $this->respondWithToken($token, $user);
    }

    public function me(): JsonResponse
    {
        $user = auth('api')->user();
        return response()->json($this->buildUserPayload($user));
    }

    public function updateFcmToken(Request $request): JsonResponse
    {
        $data = $request->validate(['fcm_token' => 'required|string']);
        auth('api')->user()->update(['fcm_token' => $data['fcm_token']]);
        return response()->json(['message' => 'FCM token updated']);
    }

    public function refresh(): JsonResponse
    {
        $token = auth('api')->refresh();
        return $this->respondWithToken($token, auth('api')->user());
    }

    public function logout(): JsonResponse
    {
        auth('api')->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }

    protected function respondWithToken(string $token, User $user): JsonResponse
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => $this->buildUserPayload($user),
        ]);
    }

    protected function buildUserPayload(User $user): array
    {
        $user->load([
            'school.apiModule',
            'staffDetail.classAllotments.grade',
            'staffDetail.classAllotments.section',
            'staffDetail.subjectAllotments.subject',
            'children.grade',
            'children.section',
        ]);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'user_type' => $user->user_type,
            'school_id' => $user->school_id,
            'school' => $user->school,
            'api_modules' => $user->school?->apiModule,
            'staff_detail' => $user->staffDetail,
            'children' => $user->children,
        ];
    }
}
