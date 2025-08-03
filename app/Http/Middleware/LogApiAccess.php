<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use OwenIt\Auditing\Models\Audit;

class LogApiAccess
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only log if there is an authenticated user
        if ($request->user()) {
            $audit = new Audit([
                'event'          => 'accessed',
                'auditable_type' => get_class($request->user()),
                'auditable_id'   => $request->user()->id,
                'user_id'        => $request->user()->id, // Assuming the user is the one accessing
                'url'            => $request->fullUrl(),
                'ip_address'     => $request->ip(),
                'user_agent'     => $request->userAgent(),
                'new_values'     => [
                    'route' => $request->path(),
                ],
            ]);

            $audit->save();
        }

        return $response;
    }
}
