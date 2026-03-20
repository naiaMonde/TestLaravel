<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Employe;

class CheckEmployeHasCampus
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
        $id = $request->route('id');
        $employe = Employe::find($id);

        if (!$employe || $employe->campus()->count() === 0) {
            return redirect()->route('employes.index')
                ->with('error', "Cet employé n'appartient à aucun campus. Accès refusé.");
        }

        return $next($request);
    }
}
