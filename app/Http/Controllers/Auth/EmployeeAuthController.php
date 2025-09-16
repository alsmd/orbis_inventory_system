<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;

class EmployeeAuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            $employee = Employee::where('email', $validated['email'])->first();

            if (!$employee || !Hash::check($validated['password'], $employee->password)) {
                throw ValidationException::withMessages([
                    'email' => ['Credenciais inválidas.'],
                ]);
            }

            $token = $employee->createToken('employee-token')->plainTextToken;

            return response()->json([
                'message' => 'Login realizado com sucesso!',
                'employee' => $employee->load('sectors'),
                'token' => $token,
                'must_change_password' => $employee->must_change_password,
                'email_verified' => $employee->hasVerifiedEmail()
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);
        }
    }

    public function changePassword(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'current_password' => 'required|string',
                'new_password' => ['required', 'confirmed', Password::min(8)],
            ]);

            $employee = $request->user();

            if (!Hash::check($validated['current_password'], $employee->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['Senha atual incorreta.'],
                ]);
            }

            $employee->update([
                'password' => Hash::make($validated['new_password']),
                'must_change_password' => false,
                'password_changed_at' => now(),
                'temporary_password' => null,
            ]);

            return response()->json([
                'message' => 'Senha alterada com sucesso!'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);
        }
    }

    public function verifyEmail(Request $request): JsonResponse
    {
        $employee = $request->user();
        
        if ($employee->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email já verificado.'
            ]);
        }

        $employee->markEmailAsVerified();

        return response()->json([
            'message' => 'Email verificado com sucesso!'
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout realizado com sucesso!'
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'employee' => $request->user()->load('sectors'),
            'must_change_password' => $request->user()->must_change_password,
            'email_verified' => $request->user()->hasVerifiedEmail()
        ]);
    }
}
