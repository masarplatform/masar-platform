<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Send Reset Link
    |--------------------------------------------------------------------------
    */

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        // Always return success to prevent email enumeration
        if (!$user) {
            return response()->json([
                'status'  => true,
                'message' => 'إذا كان البريد الإلكتروني مسجلاً، سيصلك رابط إعادة التعيين.',
            ]);
        }

        // Delete any existing tokens for this email
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        // Generate token
        $token = Str::random(64);

        // Store token (expires in 60 minutes)
        DB::table('password_reset_tokens')->insert([
            'email'      => $request->email,
            'token'      => Hash::make($token),
            'created_at' => Carbon::now(),
        ]);

        // Build reset URL
        $resetUrl = config('app.frontend_url', 'http://localhost:3000')
            . '/reset-password?token=' . $token
            . '&email=' . urlencode($request->email);

        // Send email
        try {
            Mail::send('emails.password-reset', [
                'resetUrl' => $resetUrl,
                'user'     => $user,
                'token'    => $token,
            ], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('إعادة تعيين كلمة المرور — منصة مسار');
            });
        } catch (\Exception $e) {
            // Log error but don't expose it
            \Log::error('Password reset email failed: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => true,
            'message' => 'إذا كان البريد الإلكتروني مسجلاً، سيصلك رابط إعادة التعيين.',
            // Only in development — remove in production
            'reset_url' => app()->environment('local') ? $resetUrl : null,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Verify Token
    |--------------------------------------------------------------------------
    */

    public function verifyToken(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return response()->json([
                'status'  => false,
                'message' => 'الرابط غير صالح أو منتهي الصلاحية.',
            ], 422);
        }

        // Check expiry — 60 minutes
        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return response()->json([
                'status'  => false,
                'message' => 'انتهت صلاحية رابط إعادة التعيين. يرجى طلب رابط جديد.',
            ], 422);
        }

        if (!Hash::check($request->token, $record->token)) {
            return response()->json([
                'status'  => false,
                'message' => 'الرابط غير صالح.',
            ], 422);
        }

        return response()->json([
            'status'  => true,
            'message' => 'الرابط صالح.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return response()->json([
                'status'  => false,
                'message' => 'الرابط غير صالح أو منتهي الصلاحية.',
            ], 422);
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return response()->json([
                'status'  => false,
                'message' => 'انتهت صلاحية الرابط. يرجى طلب رابط جديد.',
            ], 422);
        }

        // Update password
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'المستخدم غير موجود.',
            ], 404);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Delete used token — prevents reuse
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم تغيير كلمة المرور بنجاح. يمكنك الآن تسجيل الدخول.',
        ]);
    }
}
