<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Penggunaan: Route::middleware('role:superadmin')
     *             Route::middleware('role:admin_kanwil,admin_kppn')
     *
     * Role yang valid: superadmin, admin_kanwil, admin_kppn, any_admin, sekretaris
     */
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        foreach ($roles as $role) {
            $pass = match ($role) {
                'superadmin'   => $user->isSuperadmin(),
                'admin_kanwil' => $user->isAdminKanwil(),
                'admin_kppn'   => $user->isAdminKppn(),
                'any_admin'    => $user->isAdmin(),
                'sekretaris'   => $user->isSekretaris(),
                default        => false,
            };

            if ($pass) {
                return $next($request);
            }
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
