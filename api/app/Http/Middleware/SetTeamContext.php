<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTeamContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Get team from header OR use user's first team as default
        $teamId = $request->header('X-Team-ID');

        if (!$teamId) {
            // ✅ Use first available team as default
            $defaultTeam = $user->teams()->first();
            $teamId = $defaultTeam?->id;
        }

        if ($teamId) {
            // SECURITY: Check if user belongs to this team
            if ($user->teams()->where('teams.id', $teamId)->exists()) {
                setPermissionsTeamId($teamId);
            } else {
                return response()->json([
                    'message' => 'Forbidden: You are not a member of this team.'
                ], 403);
            }
        }

        return $next($request);
    }
}
