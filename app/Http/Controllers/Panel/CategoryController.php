<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = auth()->user()->store->categories()
            ->withCount('products')
            ->latest()
            ->paginate(10);

        return view('panel.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!\Illuminate\Support\Facades\Gate::allows('create', Category::class)) {
            return redirect()->route('panel.categories.index')
                ->with('error', 'Has alcanzado el límite de categorías de tu plan actual.');
        }

        return view('panel.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!\Illuminate\Support\Facades\Gate::allows('create', Category::class)) {
            return redirect()->route('panel.categories.index')
                ->with('error', 'Has alcanzado el límite de categorías de tu plan actual.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $store = auth()->user()->store;

        $store->categories()->create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(6),
        ]);

        return redirect()->route('panel.categories.index')
            ->with('success', 'Categoría creada exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        if ($category->store_id !== auth()->user()->store_id) {
            abort(403);
        }

        return view('panel.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        if ($category->store_id !== auth()->user()->store_id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update([
            'name' => $request->name,
            // No actualizamos slug para no romper enlaces SEO existentes
        ]);

        return redirect()->route('panel.categories.index')
            ->with('success', 'Categoría actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if ($category->store_id !== auth()->user()->store_id) {
            abort(403);
        }

        // Desvincular productos antes de borrar (Opcional, depende de FK)
        $category->products()->detach();
        $category->delete();

        return redirect()->route('panel.categories.index')
            ->with('success', 'Categoría eliminada.');
    }
}
