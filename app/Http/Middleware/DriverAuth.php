<?php

namespace App\Http\Middleware;
use App\Models\Driver;

use Closure;
use Illuminate\Http\Request;

class DriverAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
{
    if(!session('driver_logged_in')){
        return redirect('/driver/register');
    }

    $driver = Driver::where('email',session('driver_email'))->first();

    if($driver->status != 'approved'){
        return redirect('/driver/waiting');
    }

    return $next($request);
}

}
