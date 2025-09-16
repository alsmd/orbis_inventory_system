<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class EmployeeWebAuthController extends Controller
{
    public function showLogin()
    {
        return Inertia::render('Employee/Login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $employee = Employee::where('email', $request->email)->first();

        if (!$employee || !Hash::check($request->password, $employee->password)) {
            throw ValidationException::withMessages([
                'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
            ]);
        }

        Auth::guard('employee')->login($employee);

        $request->session()->regenerate();

        // Determinar para onde redirecionar
        $redirectUrl = '/funcionario/dashboard';
        
        if ($employee->must_change_password) {
            $redirectUrl = '/funcionario/change-password';
        } elseif (!$employee->hasVerifiedEmail()) {
            $redirectUrl = '/funcionario/verify-email';
        }

        return response()->json([
            'message' => 'Login realizado com sucesso!',
            'redirect' => $redirectUrl
        ]);
    }

    public function showChangePassword()
    {
        $employee = Auth::guard('employee')->user();
        
        if (!$employee->must_change_password) {
            return redirect()->route('employee.dashboard');
        }

        return Inertia::render('Employee/ChangePassword');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $employee = Auth::guard('employee')->user();

        if (!Hash::check($request->current_password, $employee->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'A senha atual está incorreta.',
            ]);
        }

        $employee->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
            'password_changed_at' => now(),
            'temporary_password' => null,
        ]);

        // Determinar para onde redirecionar
        $redirectUrl = '/funcionario/dashboard';
        
        if (!$employee->hasVerifiedEmail()) {
            $redirectUrl = '/funcionario/verify-email';
        }

        return response()->json([
            'message' => 'Senha alterada com sucesso!',
            'redirect' => $redirectUrl
        ]);
    }

    public function showVerifyEmail()
    {
        $employee = Auth::guard('employee')->user();
        
        if ($employee->hasVerifiedEmail()) {
            return redirect()->route('employee.dashboard');
        }

        return Inertia::render('Employee/VerifyEmail');
    }

    public function verifyEmail(Request $request)
    {
        $employee = Auth::guard('employee')->user();
        
        if ($employee->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email já verificado.',
                'redirect' => '/funcionario/dashboard'
            ]);
        }

        $employee->markEmailAsVerified();

        return response()->json([
            'message' => 'Email verificado com sucesso!',
            'redirect' => '/funcionario/dashboard'
        ]);
    }

    public function dashboard()
    {
        $employee = Auth::guard('employee')->user();

        return Inertia::render('Employee/Dashboard', [
            'employee' => $employee->load('sectors')
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('employee')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logout realizado com sucesso!',
            'redirect' => '/funcionario/login'
        ]);
    }
}
