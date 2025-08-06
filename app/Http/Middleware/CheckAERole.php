<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckAERole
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
        $currentUser = Auth::user();
        
        if (!$currentUser) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $hasAERole = DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->where('upcn_roles.role', 'AE')
            ->exists();

        if (!$hasAERole) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk melakukan revisi. Hanya user dengan role AE yang dapat melakukan revisi.');
        }

        return $next($request);
    }
} 