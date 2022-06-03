<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use App\Models\Verified;

class AuthenticateToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if($request->bearerToken() === null || $request->header('appID') === null){
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token = $request->bearerToken();
        $appID = $request->header('appID');

        $auth = Verified::where('applicationID','=',$appID)->where('token','=',$token)->get();

        if($auth->isEmpty()){
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
