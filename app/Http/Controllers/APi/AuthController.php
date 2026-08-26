<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
 
use App\Models\User;
use App\Models\PasswordOtp;
use App\Mail\SendOtpMail;

class AuthController extends Controller
{
    // 1. REGISTER
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username'    => 'required|string|max:50|unique:users,username',
            'firstName'   => 'required|string|max:100',
            'lastName'    => 'required|string|max:100',
            'email'       => 'required|email|max:100|unique:users,email',
            'phoneNumber' => 'required|string|max:20|unique:users,phone_number',
            'password'    => 'required|string|min:6|',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Ada Kesalahan Validasi',
                'data'    => $validator->errors(),
            ], 422);
        }

        try {
            $user = DB::transaction(function () use ($request) {
                return User::create([
                    'username'     => $request->username,
                    'name'         => trim($request->firstName . ' ' . $request->lastName),
                    'first_name'   => $request->firstName,
                    'last_name'    => $request->lastName,
                    'email'        => $request->email,
                    'phone_number' => $request->phoneNumber,
                    'password'     => bcrypt($request->password),
                ]);
            });
            
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Registrasi gagal, silakan coba lagi',
                'data'    => null,
            ], 500);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Sukses register',
            'data'    => $this->formatUserResponse($user, $token),
        ], 201);
    }

    // 2. LOGIN (Mendukung Login via Email ATAU Username)
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|string', // bisa diisi email/username dari Flutter
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Email/Username dan Password wajib diisi',
                'data'    => $validator->errors(),
            ], 422);
        }

        $identifier = $request->email;
        $fieldType  = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (!Auth::attempt([$fieldType => $identifier, 'password' => $request->password])) {
            return response()->json([
                'success' => false,
                'message' => 'Cek email/username dan password lagi',
                'data'    => null,
            ], 401);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();



        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login sukses',
            'data'    => $this->formatUserResponse($user, $token),
        ], 200);
    }

    // Helper supaya struktur response register & login SAMA
    private function formatUserResponse(User $user, string $token): array
    {
        return [
            'token'    => $token,
            'id'       => $user->id,
            'username' => $user->username,
            'name'     => $user->name,
            'email'    => $user->email,
        ];
    }


    // 3. LOGOUT 
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil logout'
        ], 200);
    }

    // 4. FORGOT PASSWORD - REQUEST OTP
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak ditemukan',
                'data'    => $validator->errors()
            ], 404);
        }

        $otp = rand(100000, 999999);

        PasswordOtp::updateOrCreate(
            ['email' => $request->email],
            [
                'otp'        => $otp,
                'expires_at' => Carbon::now()->addMinutes(10),
            ]
        );

        // Kirim email via Mailtrap/SMTP
        Mail::to($request->email)->send(new SendOtpMail($otp));

        return response()->json([
            'success' => true,
            'message' => 'Kode OTP berhasil dikirim ke email Anda.'
        ], 200);
    }

    // 5. VERIFY OTP
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp'   => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'data' => $validator->errors()], 422);
        }

        $otpRecord = PasswordOtp::where('email', $request->email)
                                ->where('otp', $request->otp)
                                ->first();

        if (!$otpRecord) {
            return response()->json(['success' => false, 'message' => 'Kode OTP salah!'], 400);
        }

        if (Carbon::now()->isAfter($otpRecord->expires_at)) {
            return response()->json(['success' => false, 'message' => 'Kode OTP sudah kadaluarsa!'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP Valid, silakan lanjutkan reset password.'
        ], 200);
    }

    // 6. RESET PASSWORD
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email|exists:users,email',
            'otp'      => 'required',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'data' => $validator->errors()], 422);
        }

        $otpRecord = PasswordOtp::where('email', $request->email)
                                ->where('otp', $request->otp)
                                ->first();

        if (!$otpRecord || Carbon::now()->isAfter($otpRecord->expires_at)) {
            return response()->json(['success' => false, 'message' => 'Sesi OTP tidak valid atau kadaluarsa!'], 400);
        }

        $user = User::where('email', $request->email)->first();
        $user->password = bcrypt($request->password);
        $user->save();

        $otpRecord->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah, silakan login kembali.'
        ], 200);
    }
}