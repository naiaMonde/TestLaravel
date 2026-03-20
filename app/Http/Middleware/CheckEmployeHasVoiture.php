<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Employe;

class CheckEmployeHasVoiture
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

        if (!$employe || $employe->voitureCount($employe->id) === 0) {
            return redirect()->route('voitures.create.for.employe', ['id' => $id])
                ->with('warning', "Cet employé ne possède aucune voiture.");
        }

        return $next($request);
    }
}
