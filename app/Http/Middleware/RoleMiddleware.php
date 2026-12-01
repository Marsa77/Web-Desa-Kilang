<?php

namespace App\Http\Middleware;

use App\Models\Role;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Jika user belum login
        if (! Auth::check()) {
            // Redirect ke halaman login
            return redirect()->route('loginView');
        }

        $rolename = Role::find(Auth::user()->role_id)->name;

        if (! in_array($rolename, $roles)) {
            // Redirect ke halaman login (atau halaman error, tergantung kebutuhan)
            return redirect()->route('loginView'); // Atau, return abort(403, 'Unauthorized.');
        }

        // Jika sudah login dan memiliki peran yang sesuai, lanjutkan request
        return $next($request);
    }
}
