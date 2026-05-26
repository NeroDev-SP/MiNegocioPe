<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreAboutController extends Controller
{
    /**
     * Muestra el formulario para editar la sección Nosotros
     */
    public function edit()
    {
        $store = auth()->user()->store;

        // Verificar si el plan permite esta función
        if ($store->plan && $store->plan->code === 'free') {
            return redirect()->route('panel.dashboard')
                ->with('error', 'Tu plan actual no permite personalizar la sección Nosotros. Actualiza a un plan superior.');
        }

        // Obtener o inicializar el modelo (sin guardarlo aún)
        $about = $store->about ?? new \App\Models\StoreAbout();

        return view('panel.store.about', compact('store', 'about'));
    }

    /**
     * Actualiza la información de la sección Nosotros
     */
    public function update(Request $request)
    {
        $store = auth()->user()->store;

        // Verificar permisos del plan nuevamente por seguridad
        if ($store->plan && $store->plan->code === 'free') {
            abort(403, 'Plan no autorizado para esta acción.');
        }

        $validated = $request->validate([
            'business_description' => 'nullable|string|max:1000',
            'story' => 'nullable|string|max:2000',
            'mission' => 'nullable|string|max:1000',
            'vision' => 'nullable|string|max:1000',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'action' => 'required|in:draft,publish'
        ]);

        $about = $store->about ?? new \App\Models\StoreAbout(['store_id' => $store->id]);

        $about->business_description = $validated['business_description'];
        $about->story = $validated['story'];
        $about->mission = $validated['mission'];
        $about->vision = $validated['vision'];

        if ($request->hasFile('hero_image')) {
            // Eliminar imagen anterior si existe
            if ($about->hero_image && Storage::disk('public')->exists($about->hero_image)) {
                Storage::disk('public')->delete($about->hero_image);
            }

            // Subir nueva imagen
            $path = $request->file('hero_image')->store("stores/{$store->id}/about", 'public');
            $about->hero_image = $path;
        }

        if ($validated['action'] === 'publish') {
            $about->is_published = true;
            $about->published_at = now();
            $message = 'La sección "Nosotros" ha sido publicada en tu tienda.';
        } else {
            $about->is_published = false;
            $message = 'Borrador guardado correctamente. La sección aún no es visible al público.';
        }

        // Si es un modelo nuevo, usamos save() en lugar de asignarlo
        if (!$about->exists) {
            $store->about()->save($about);
        } else {
            $about->save();
        }

        return redirect()->route('panel.store.about')->with('success', $message);
    }
}
