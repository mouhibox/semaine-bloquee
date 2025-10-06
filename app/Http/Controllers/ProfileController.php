<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $institution = Institution::latest()->first();

        return view('profile.show', compact('user', 'institution'));
    }

    // عرض نموذج تغيير كلمة المرور أثناء تسجيل الدخول
    public function changePasswordForm()
    {
        return view('profile.change-password');
    }

    // تحديث كلمة المرور أثناء تسجيل الدخول
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed|min:8',
        ], [
            'current_password.required' => 'الرجاء إدخال كلمة المرور الحالية',
            'new_password.required' => 'الرجاء إدخال كلمة المرور الجديدة',
            'new_password.confirmed' => 'تأكيد كلمة المرور الجديدة غير متطابق',
            'new_password.min' => 'كلمة المرور الجديدة يجب أن تكون على الأقل 8 أحرف',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'كلمة المرور الحالية غير صحيحة'
            ]);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('profile.show')->with('success', 'تم تغيير كلمة المرور بنجاح');
    }
}
