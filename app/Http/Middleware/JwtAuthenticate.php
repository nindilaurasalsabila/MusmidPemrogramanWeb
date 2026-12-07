<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class JwtAuthenticate
{
    public function __construct(private JwtService $jwt)
    {
    }

    /**
     * Memeriksa header Authorization: Bearer <token> sebelum meneruskan request ke controller.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        try {
            $payload = $this->jwt->decodeToken($token);
            $user = User::find($payload['sub'] ?? null);

            if ($user === null) {
                return response()->json([
                    'message' => 'Token is invalid.',
                ], 401);
            }

            Auth::setUser($user);
            $request->setUserResolver(fn () => $user);
        } catch (Throwable) {
            return response()->json([
                'message' => 'Token is invalid.',
            ], 401);
        }

        return $next($request);
    }
}
