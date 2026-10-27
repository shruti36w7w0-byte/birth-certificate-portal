<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Database\QueryException;

class AuthController extends Controller
{
    // Register a new citizen account
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        try {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'username' => $data['username'],

                // User model hashes the password automatically
                'password' => $data['password'],

                // Public registration can create citizens only
                'role' => 'ROLE_USER',
                'enabled' => true,
            ]);
        } catch (QueryException $e) {
            report($e);

            return response()->json([
                'message' => 'Account could not be created.',
            ], 500);
        }

        $token = Auth::guard('api')->login($user);

        return response()->json([
            'message' => 'Registration successful.',
            'user' => $user,
            'authorization' => $this->tokenResponse($token),
        ], 201);
    }

    // Login using username and password
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where(
            'username',
            $credentials['username']
        )
            ->where('enabled', true)
            ->first();

        if (
            !$user ||
            !Hash::check(
                $credentials['password'],
                $user->password
            )
        ) {
            return response()->json([
                'message' => 'Invalid credentials.',
            ], 401);
        }

        $token = Auth::guard('api')->login($user);

        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
            'authorization' => $this->tokenResponse($token),
        ]);
    }

    // Get the currently authenticated user
    public function me()
    {
        return response()->json([
            'user' => Auth::guard('api')->user(),
        ]);
    }

    // Logout the authenticated user
    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    // Create a consistent JWT response
    private function tokenResponse(string $token): array
    {
        return [
            'token' => $token,
            'type' => 'Bearer',
            'expires_in' => Auth::guard('api')
                ->factory()
                ->getTTL() * 60,
        ];
    }
}
