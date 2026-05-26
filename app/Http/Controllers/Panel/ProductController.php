<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Services\DefaultImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Product Controller for Panel
 *
 * Gestiona productos con validación de límites de plan:
 * - CRUD productos con límites por suscripción
 * - Upload de imágenes (máximo 3 por producto)
 * - Integración con sistema de imágenes por defecto
 * - Validación en tiempo real de límites
 * - Alpine.js friendly responses
 */
class ProductController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    /**
     * Muestra el listado de productos con filtros
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $store = $request->user()->store;
        $query = $store->products()->with(["images", "categories"]);

        // Filtros
        if ($request->filled("search")) {
            $search = $request->search;
            $query
                ->where("name", "ILIKE", "%{$search}%")
                ->orWhere("description", "ILIKE", "%{$search}%")
                ->orWhere("sku", "ILIKE", "%{$search}%");
        }

        if ($request->filled("category")) {
            $query->whereHas("categories", function ($q) use ($request) {
                $q->where("categories.id", $request->category);
            });
        }

        if ($request->filled("status")) {
            if ($request->status === "active") {
                $query->where("is_active", true);
            } elseif ($request->status === "inactive") {
                $query->where("is_active", false);
            }
        }

        // Ordenamiento
        $sortBy = $request->get("sort", "created_at");
        $sortOrder = $request->get("order", "desc");

        if (in_array($sortBy, ["name", "price", "stock", "created_at"])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $products = $query->paginate(12)->withQueryString();

        // Obtener límites del plan
        $planLimits = $this->getPlanLimits($store);

        // Categorías para filtros
        $categories = $store->categories()->pluck("name", "id");

        return view(
            "panel.products.index",
            compact("products", "categories", "planLimits"),
        );
    }

    /**
     * Muestra el formulario para crear un producto
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create(Request $request)
    {
        $store = $request->user()->store;
        $planLimits = $this->getPlanLimits($store);

        // Validar límite de productos (SOLO ACTIVOS)
        if (!$this->canCreateProduct($store)) {
            return redirect()
                ->route("panel.products.index")
                ->with(
                    "error",
                    "Has alcanzado el límite de productos activos ({$planLimits['max_products']}) de tu plan. Desactiva algunos productos para crear nuevos.",
                )
                ->with("upgrade_suggestion", true);
        }

        $categories = $store->categories()->pluck("name", "id");
        $businessType = $store->business_type;

        return view(
            "panel.products.create",
            compact("categories", "planLimits", "businessType"),
        );
    }

    /**
     * Almacena un nuevo producto
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $store = $request->user()->store;

        // Validar límite antes de crear
        if (!$this->canCreateProduct($store)) {
            if ($request->wantsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "error" => "Has alcanzado el límite de productos activos. Desactiva otros para crear nuevos.",
                        "upgrade_required" => true,
                    ],
                    422,
                );
            }

            return back()->withErrors([
                "limit" => "Has alcanzado el límite de productos activos de tu plan. Desactiva otros para continuar.",
            ]);
        }

        $validated = $request->validate([
            "name" => "required|string|max:255",
            "description" => "required|string|max:2000",
            "notes" => "nullable|string|max:1000",
            "price" => "required|numeric|min:0|max:999999.99",
            "stock" => "required|integer|min:0|max:999999",
            "is_digital" => "boolean",
            "is_active" => "boolean",
            "categories" => "nullable|array",
            "categories.*" => "exists:categories,id",
            "images" => "nullable|array|max:3",
            "images.*" => "image|mimes:jpeg,png,jpg,gif|max:2048", // 2MB max
        ]);

        DB::beginTransaction();

        try {
            // Generar SKU único
            $sku = $this->generateUniqueSKU($store, $validated["name"]);

            // Crear producto
            $product = $store->products()->create([
                "name" => $validated["name"],
                "description" => $validated["description"],
                "notes" => $validated["notes"] ?? null,
                "price" => $validated["price"],
                "stock" => $validated["stock"] ?? 0,
                "is_digital" => $validated["is_digital"] ?? false,
                "is_active" => $validated["is_active"] ?? true,
                "sku" => $sku,
                "currency" => $store->currency ?? "PEN",
                "tax_rate" => 18.0, // IGV Perú
                "is_tax_included" => true,
            ]);

            // Asociar categorías
            if (!empty($validated["categories"])) {
                $product->categories()->attach($validated["categories"]);
            }

            // Subir imágenes
            if ($request->hasFile("images")) {
                $this->uploadProductImages($product, $request->file("images"));
            }

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    "success" => true,
                    "message" => "Producto creado exitosamente.",
                    "product" => [
                        "id" => $product->id,
                        "name" => $product->name,
                        "price" => $product->price,
                        "is_active" => $product->is_active,
                    ],
                    "redirect_url" => route("panel.products.show", $product),
                ]);
            }

            return redirect()
                ->route("panel.products.show", $product)
                ->with("success", "Producto creado exitosamente.");
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->wantsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "error" =>
                            "Error al crear el producto: " . $e->getMessage(),
                    ],
                    500,
                );
            }

            return back()
                ->withInput()
                ->withErrors([
                    "error" =>
                        "Error al crear el producto: " . $e->getMessage(),
                ]);
        }
    }

    /**
     * Muestra un producto específico
     *
     * @param Product $product
     * @return \Illuminate\View\View
     */
    public function show(Product $product)
    {
        // Verificar que el producto pertenece a la tienda del usuario
        $this->authorize("view", $product);

        $product->load(["categories", "images"]);

        return view("panel.products.show", compact("product"));
    }

    /**
     * Muestra el formulario de edición
     *
     * @param Product $product
     * @return \Illuminate\View\View
     */
    public function edit(Product $product)
    {
        $this->authorize("update", $product);

        $product->load(["categories", "images"]);
        $store = $product->store;
        $categories = $store->categories()->pluck("name", "id");
        $selectedCategories = $product->categories->pluck("id")->toArray();

        return view(
            "panel.products.edit",
            compact("product", "categories", "selectedCategories"),
        );
    }

    /**
     * Actualiza un producto
     *
     * @param Request $request
     * @param Product $product
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Product $product)
    {
        $this->authorize("update", $product);

        $validated = $request->validate([
            "name" => "required|string|max:255",
            "description" => "required|string|max:2000",
            "notes" => "nullable|string|max:1000",
            "price" => "required|numeric|min:0|max:999999.99",
            "stock" => "required|integer|min:0|max:999999",
            "is_digital" => "boolean",
            "is_active" => "boolean",
            "categories" => "nullable|array",
            "categories.*" => "exists:categories,id",
            "new_images" => "nullable|array|max:3",
            "new_images.*" => "image|mimes:jpeg,png,jpg,gif|max:2048",
            "remove_images" => "nullable|array",
            "remove_images.*" => "exists:product_images,id",
        ]);

        DB::beginTransaction();

        try {
            // Actualizar producto
            $product->update([
                "name" => $validated["name"],
                "description" => $validated["description"],
                "notes" => $validated["notes"] ?? null,
                "price" => $validated["price"],
                "stock" => $validated["stock"] ?? 0,
                "is_digital" => $validated["is_digital"] ?? false,
                "is_active" => $validated["is_active"] ?? true,
            ]);

            // Actualizar categorías
            if (array_key_exists("categories", $validated)) {
                $product->categories()->sync($validated["categories"] ?? []);
            }

            // Eliminar imágenes seleccionadas
            if (!empty($validated["remove_images"])) {
                $this->removeProductImages(
                    $product,
                    $validated["remove_images"],
                );
            }

            // Subir nuevas imágenes (validar límite total)
            if ($request->hasFile("new_images")) {
                $currentImagesCount = $product->images()->count();
                $newImagesCount = count($request->file("new_images"));
                $totalImages = $currentImagesCount + $newImagesCount;

                if ($totalImages > 3) {
                    throw new \Exception(
                        "El producto no puede tener más de 3 imágenes en total.",
                    );
                }

                $this->uploadProductImages(
                    $product,
                    $request->file("new_images"),
                );
            }

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    "success" => true,
                    "message" => "Producto actualizado exitosamente.",
                ]);
            }

            return back()->with(
                "success",
                "Producto actualizado exitosamente.",
            );
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->wantsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "error" =>
                            "Error al actualizar el producto: " .
                            $e->getMessage(),
                    ],
                    500,
                );
            }

            return back()
                ->withInput()
                ->withErrors([
                    "error" =>
                        "Error al actualizar el producto: " . $e->getMessage(),
                ]);
        }
    }

    /**
     * Elimina un producto
     *
     * @param Product $product
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function destroy(Product $product)
    {
        $this->authorize("delete", $product);

        try {
            // Eliminar imágenes físicas
            $this->removeAllProductImages($product);

            // Soft delete del producto
            $product->delete();

            if (request()->wantsJson()) {
                return response()->json([
                    "success" => true,
                    "message" => "Producto eliminado exitosamente.",
                ]);
            }

            return redirect()
                ->route("panel.products.index")
                ->with("success", "Producto eliminado exitosamente.");
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "error" =>
                            "Error al eliminar el producto: " .
                            $e->getMessage(),
                    ],
                    500,
                );
            }

            return back()->withErrors([
                "error" => "Error al eliminar el producto: " . $e->getMessage(),
            ]);
        }
    }

    /**
     * API para verificar límites del plan en tiempo real
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkLimits(Request $request)
    {
        $store = $request->user()->store;
        $planLimits = $this->getPlanLimits($store);

        return response()->json([
            "success" => true,
            "limits" => $planLimits,
            "can_create" => $this->canCreateProduct($store),
        ]);
    }

    /**
     * Obtiene los límites del plan actual
     *
     * @param \App\Models\Store $store
     * @return array
     */
    private function getPlanLimits($store): array
    {
        $subscription = $store->subscription;

        if (!$subscription) {
            return [
                "has_plan" => false,
                "max_products" => 0,
                "current_products" => $store->products()->where('is_active', true)->count(),
                "total_products" => $store->products()->count(),
                "can_create" => false,
            ];
        }

        $planSnapshot = $subscription->getPlanSnapshot();
        $limits = $planSnapshot["limits"] ?? [];
        $maxProducts = $limits["max_products"] ?? 0;

        // Contamos SOLO los activos para el límite
        $activeProducts = $store->products()->where('is_active', true)->count();
        $totalProducts = $store->products()->count();

        return [
            "has_plan" => true,
            "plan_name" => $planSnapshot["name"] ?? "Plan Actual",
            "max_products" => $maxProducts,
            "current_products" => $activeProducts,
            "total_products" => $totalProducts,
            "remaining" => $maxProducts
                ? max(0, $maxProducts - $activeProducts)
                : "unlimited",
            "percentage" => $maxProducts
                ? min(100, round(($activeProducts / $maxProducts) * 100, 1))
                : 0,
            "can_create" => $this->canCreateProduct($store),
            "is_unlimited" => $maxProducts === null,
        ];
    }

    /**
     * Verifica si se puede crear un nuevo producto
     *
     * @param \App\Models\Store $store
     * @return bool
     */
    private function canCreateProduct($store): bool
    {
        $subscription = $store->subscription;

        if (!$subscription) {
            return false;
        }

        $planSnapshot = $subscription->getPlanSnapshot();
        $limits = $planSnapshot["limits"] ?? [];
        $maxProducts = $limits["max_products"] ?? 0;

        // Si es unlimited (null), permitir
        if ($maxProducts === null) {
            return true;
        }

        // Validación SaaS Pro: Solo bloqueamos si ya tiene LÍMITE de activos
        // No importa cuántos inactivos tenga
        $activeProducts = $store->products()->where('is_active', true)->count();
        return $activeProducts < $maxProducts;
    }

    /**
     * Genera un SKU único para el producto
     *
     * @param \App\Models\Store $store
     * @param string $productName
     * @return string
     */
    private function generateUniqueSKU($store, $productName): string
    {
        // Generar SKU basado en el nombre del producto
        $baseSku = Str::upper(Str::slug(Str::limit($productName, 20, ""), ""));
        $baseSku = preg_replace("/[^A-Z0-9]/", "", $baseSku);

        if (empty($baseSku)) {
            $baseSku = "PROD";
        }

        // Agregar número incremental si ya existe
        $counter = 1;
        $sku = $baseSku;

        while ($store->products()->where("sku", $sku)->exists()) {
            $sku = $baseSku . $counter;
            $counter++;
        }

        return $sku;
    }

    /**
     * Sube imágenes para un producto
     *
     * @param Product $product
     * @param array $images
     * @return void
     */
    private function uploadProductImages(Product $product, array $images): void
    {
        foreach ($images as $index => $image) {
            $path = $image->store("products/{$product->store_id}", "public");

            $product->images()->create([
                "path" => $path,
                "is_main" =>
                    $index === 0 && $product->images()->count() === 0,
                "position" => $product->images()->max("position") + 1,
            ]);
        }
    }

    /**
     * Elimina imágenes específicas de un producto
     *
     * @param Product $product
     * @param array $imageIds
     * @return void
     */
    private function removeProductImages(
        Product $product,
        array $imageIds,
    ): void {
        $images = $product->images()->whereIn("id", $imageIds)->get();

        foreach ($images as $image) {
            // Eliminar archivo físico
            if (Storage::disk("public")->exists($image->path)) {
                Storage::disk("public")->delete($image->path);
            }

            // Eliminar registro
            $image->delete();
        }
    }

    /**
     * Elimina todas las imágenes de un producto
     *
     * @param Product $product
     * @return void
     */
    private function removeAllProductImages(Product $product): void
    {
        $images = $product->images;

        foreach ($images as $image) {
            if (Storage::disk("public")->exists($image->path)) {
                Storage::disk("public")->delete($image->path);
            }
        }

        $product->images()->delete();
    }
}
