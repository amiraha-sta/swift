<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use App\Models\Swift_Plus;

class AuthenticateSwift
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

        $data = $request->all();
        if($data['Username'] === null || $data['Token'] === null ){
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $verified = Swift_Plus::where('Username','=', $data['Username'])
                                ->where('Token','=',$data['Token'])
                                ->get();

        if($verified->isEmpty()){
            return response()->json(['message' => 'Unauthorized'], 401);
        }else{
            return $next($request);
        }

    }
}
