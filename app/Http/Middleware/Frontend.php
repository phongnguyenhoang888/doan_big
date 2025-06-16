<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Frontend
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
{
    // Những URL cho phép truy cập không cần login
    $index_vaodc = [
        'Frontend/home/index',
        'Frontend/member/Login',
        'Frontend/member/Register',
    ];

    if (in_array($request->path(), $index_vaodc)) {
        return $next($request);
    }

    if (!Auth::check()) {
        return redirect('/Frontend/member/Login');
    }

    return $next($request);
}

    // public function handle(Request $request, Closure $next): Response
    // {
    //     if(Auth::check()&& Auth::user()->level==0){
    //         return $next($request);
    //    }else{
    //        //Auth::logout();
    //        return redirect('/Frontend/home/index');
    //    }
    // }
}
