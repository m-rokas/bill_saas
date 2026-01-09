<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class ApiAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken() ?? $request->header('X-API-Key');

        if (!$token) {
            return response()->json(['error' => 'API key required'], 401);
        }

        // Parse token: billsaas_{user_id}_{hash}
        if (!preg_match('/^billsaas_(\d+)_([a-f0-9]{16})$/', $token, $matches)) {
            return response()->json(['error' => 'Invalid API key format'], 401);
        }

        $userId = $matches[1];
        $hash = $matches[2];

        $user = User::find($userId);

        if (!$user) {
            return response()->json(['error' => 'Invalid API key'], 401);
        }

        // Verify hash
        $expectedHash = substr(md5($user->email), 0, 16);
        if ($hash !== $expectedHash) {
            return response()->json(['error' => 'Invalid API key'], 401);
        }

        // Check if user has API access (Business plan)
        if (!$user->canAccessApi()) {
            return response()->json(['error' => 'API access requires Business plan'], 403);
        }

        // Set authenticated user for the request
        $request->setUserResolver(fn() => $user);

        return $next($request);
    }
}
