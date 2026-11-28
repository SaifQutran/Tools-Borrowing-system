<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getFilteredUsersQuery($request);
        $users = $query->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function getData(Request $request)
    {
        $query = $this->getFilteredUsersQuery($request);
        $users = $query->paginate(20);

        return response()->json([
            'html' => view('admin.users.table-rows', compact('users'))->render(),
            'count' => $users->total()
        ]);
    }

    private function getFilteredUsersQuery(Request $request)
    {
        $query = User::with(['major', 'level', 'department']);

        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        if ($request->has('approved') && $request->approved != '') {
            $query->where('is_approved', $request->approved == '1');
        }

        return $query->latest();
    }

    public function storeAdmin(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'غير مصرح لك بإضافة مسؤولين. هذه الصلاحية للأدمن الرئيسي فقط.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:4'],
            'role' => ['required', 'in:admin,sub_admin'],
        ], [
            'name.required' => 'اسم المسؤول مطلوب',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.unique' => 'البريد الإلكتروني مُسجل مسبقاً',
            'phone.required' => 'رقم الهاتف مطلوب',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن لا تقل عن 4 أحرف',
            'role.required' => 'نوع المسؤول مطلوب',
            'role.in' => 'نوع المسؤول غير صالح',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_approved' => true,
        ]);

        $roleName = $request->role === 'admin' ? 'أدمن رئيسي' : 'أدمن فرعي';
        return back()->with('success', "تم إضافة حساب ({$roleName}) بنجاح");
    }

    public function approve(User $user)
    {
        $user->update(['is_approved' => true]);
        return back()->with('success', 'تم الموافقة على المستخدم بنجاح');
    }

    public function resetPassword(User $user)
    {
        $user->update([
            'password' => '0000',
            'must_change_password' => true,
        ]);

        return back()->with('success', 'تم تعيين كلمة المرور المؤقتة للمستخدم إلى 0000. يجب عليه تغييرها عند تسجيل الدخول.');
    }

    public function reject(User $user)
    {
        if (!auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'غير مصرح لك بالحذف. هذه الصلاحية للأدمن الرئيسي فقط.');
        }

        $user->delete();
        return back()->with('success', 'تم رفض المستخدم وحذف حسابه');
    }

    public function destroy(User $user)
    {
        if (!auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'غير مصرح لك بالحذف. هذه الصلاحية للأدمن الرئيسي فقط.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الحالي');
        }

        $user->delete();
        return back()->with('success', 'تم حذف المستخدم بنجاح');
    }
}
