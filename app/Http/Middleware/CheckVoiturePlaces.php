<?php

namespace App\Http\Middleware;

use App\Models\Voiture;
use Closure;
use Illuminate\Http\Request;

class CheckVoiturePlaces
{
    public function handle(Request $request, Closure $next)
    {
        $id = $request->route('id');
        $voiture = Voiture::find($id);

        // Si nb_places >= 8 → on reste sur la vue n°2 avec message rouge
        if (!$voiture || $voiture->nb_places >= 8) {
            return redirect()->route('employes.show', ['id' => $voiture->id_emp])
                ->with('bus_warning', 'Visualisation des bus en cours');
        }

        // Sinon → on laisse passer vers la vue n°3
        return $next($request);
    }
}