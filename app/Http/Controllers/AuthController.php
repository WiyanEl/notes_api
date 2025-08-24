<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

/**
 * @author Wiyan
 */

class AuthController extends Controller
{
    public function __construct()
    {
        
    }

    /**
     * Registrasi Users
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:25',
            'username' => 'required|string|unique:users,username',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:8'
        ]);

        DB::beginTransaction();
        try {
            $newData = [
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password'])
            ];

            $user = User::create($newData);

            DB::commit();
            $result = [
                'response' => $user,
                'metaData' => [
                    'message' => 'Ok',
                    'code' => Response::HTTP_CREATED
                ]
            ];

            return response()->json($result, Response::HTTP_CREATED);
        } catch (Exception $e) {
            DB::rollBack();
            $result = [
                'response' => null,
                'metaData' => [
                    'message' => 'Gagal',
                    'code' => Response::HTTP_BAD_REQUEST
                ]
            ];

            return response()->json($result, Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Login Users
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        $credentials = $request->only('username', 'password');

        if (!$token = auth()->attempt($credentials)) {
            $result = [
                'response' => null,
                'metaData' => [
                    'message' => 'Username atau Password salah',
                    'code' => Response::HTTP_UNAUTHORIZED
                ]
            ];
            return response()->json($result, Response::HTTP_UNAUTHORIZED);
        }

        return $this->respondWithToken($token);
    }

    protected function respondWithToken($token)
    {
        $result = [
            'response' => [
                'auth' => [
                    'access_token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => auth()->factory()->getTTL() * 60
                ]
            ],
            'metaData' => [
                'message' => 'Ok',
                'code' => Response::HTTP_OK
            ]
        ];
        return response()->json($result, Response::HTTP_OK);
    }

    public function me()
    {
        return response()->json(auth()->user());
    }

    public function logout()
    {
        auth()->logout();
        $result = [
            'response' => null,
            'metaData' => [
                'message' => 'Successfully logged out',
                'code' => Response::HTTP_OK
            ]
        ];
        return response()->json($result, Response::HTTP_OK);
    }
}