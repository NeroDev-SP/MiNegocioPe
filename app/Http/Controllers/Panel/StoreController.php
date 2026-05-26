<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $store = auth()->user()->store;
        return view('panel.store.edit', compact('store'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $store = auth()->user()->store;

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:stores,slug,' . $store->id,
            'description' => 'nullable|string|max:500',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20', // Importante para pedidos
            'logo' => 'nullable|image|max:2048',
        ]);

        $store->update($request->only([
            'name',
            'slug',
            'description',
            'address',
            'city',
            'phone',
            'whatsapp',
        ]));

        // Manejo del Logo
        if ($request->hasFile('logo')) {
            // Eliminar logo anterior si existe
            if ($store->logo_path) {
                Storage::disk('public')->delete($store->logo_path);
            }

            $path = $request->file('logo')->store('logos', 'public');
            $store->update(['logo_path' => $path]);
        }

        return redirect()->route('panel.settings.edit')
            ->with('success', 'Configuración actualizada correctamente.');
    }
}
