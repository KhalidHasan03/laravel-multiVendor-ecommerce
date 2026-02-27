<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if(!Auth::check()){
            return redirect()->role('login');
        }

        $authUserRole = Auth()->user()->role;

        switch($role){
            case 'admin':
                if($authUserRole == 0){
                    return $next($request);
                }
                break;
            case 'vendor':
                if($authUserRole == 1){
                    return $next($request);
                }
                break;
            case 'customer':
                if($authUserRole == 2){
                    return $next($request);
                }
                break;
            case 'manager':
                if($authUserRole == 3){
                    return $next($request);
                }
                break;
            case 'editor':
                if($authUserRole == 4){
                    return $next($request);
                }
            default:
                return redirect()->route('login');
        }

        switch($authUserRole){
            case 0:
                return redirect()->route('admin');
            case 1:
                return redirect()->route('vendor');
            case 2:
                return redirect()->route('dashboard');
            case 3:
                return redirect()->route('manager');
            case 4:
                return redirect()->route('editor');
        }
        
        return redirect()->route('login');

    }
}
