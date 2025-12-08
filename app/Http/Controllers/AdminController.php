<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function home()
    {
        return view('admin.home');
    }

    public function login(Request $request)
    {
        // Validate the request
        $request->validate([
            'admin_id' => 'required',
            'admin_password' => 'required',
        ],[
            'admin_id.required' => 'กรุณากรอกชื่อผู้ใช้',
            'admin_password.required' => 'กรุณากรอกรหัสผ่าน',
        ]);

        // ค้นหา admin_id จาก Table admins
        $admin = Admin::where('admin_id', $request->admin_id)->first();

        // ตรวจสอบรหัสผ่าน
        if ($admin && $admin->admin_password === $request->admin_password) {

            // ทำการล็อกอิน
            Auth::guard('admin')->login($admin);
            return redirect()->route('admin.home');
        }
        // หากชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง ส่งกลับพร้อมข้อความแสดงข้อผิดพลาด
        return back()->withErrors(['error' => 'ไม่สามารถเข้าสู่ระบบได้ ลองใหม่อีกครั้ง']);
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.home');
    }
}