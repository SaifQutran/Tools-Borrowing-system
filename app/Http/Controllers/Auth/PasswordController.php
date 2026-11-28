<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View|RedirectResponse
    {
        if (!request()->user()->must_change_password) {
            return redirect()->route(request()->user()->isAdmin() ? 'admin.dashboard' : 'dashboard');
        }

        return view('auth.change-password');
    }

    public function forceUpdate(Request $request): RedirectResponse
    {
        abort_unless($request->user()->must_change_password, 404);

        $validated = $request->validate([
            'password' => ['required', Password::defaults(), 'confirmed', 'not_in:0000'],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
            'must_change_password' => false,
        ]);

        return redirect()->route($request->user()->isAdmin() ? 'admin.dashboard' : 'dashboard')
            ->with('success', 'تم تغيير كلمة المرور بنجاح.');
    }

    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
        ]);

        return back()->with('status', 'password-updated');
    }
}
