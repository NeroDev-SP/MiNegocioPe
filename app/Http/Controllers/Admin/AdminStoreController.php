<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\Plan;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminStoreController extends Controller
{
    /**
     * Display a listing of stores
     */
    public function index()
    {
        $stores = Store::with(["subscription.plan", "users"])
            ->latest()
            ->paginate(20);
        $plans = Plan::where("is_active", true)->get();

        return view("admin.stores.index", compact("stores", "plans"));
    }

    /**
     * Show the form for creating a new store
     */
    public function create()
    {
        $plans = Plan::where("is_active", true)->get();
        $users = User::whereIn("role", ["owner", "seller"])->get();

        return view("admin.stores.create", compact("plans", "users"));
    }

    /**
     * Store a newly created store in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "slug" => [
                "required",
                "string",
                "max:50",
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique("stores")->whereNull("deleted_at"),
            ],
            "ruc" => [
                "required",
                "string",
                "size:11",
                'regex:/^[0-9]{11}$/',
                Rule::unique("stores")->whereNull("deleted_at"),
            ],
            "business_category" => "required|string|max:100",
            "address" => "nullable|string|max:255",
            "phone" => "nullable|string|max:20",
            "plan_id" => "required|exists:plans,id",
            "user_id" => "nullable|exists:users,id",
            "logo" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            "hero_image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:5120",
        ]);

        DB::beginTransaction();

        try {
            // Handle logo upload
            $logoPath = null;
            if ($request->hasFile("logo")) {
                $logoPath = $request
                    ->file("logo")
                    ->store("stores/logos", "public");
            }

            // Handle hero image upload
            $heroPath = null;
            if ($request->hasFile("hero_image")) {
                $heroPath = $request
                    ->file("hero_image")
                    ->store("stores/heroes", "public");
            }

            // Create store
            $store = Store::create([
                "name" => $validated["name"],
                "slug" => $validated["slug"],
                "ruc" => $validated["ruc"],
                "business_category" => $validated["business_category"],
                "address" => $validated["address"] ?? null,
                "phone" => $validated["phone"] ?? null,
                "logo_path" => $logoPath,
                "hero_image" => $heroPath,
                "is_active" => true,
            ]);

            // Assign default images if not uploaded
            if (!$logoPath || !$heroPath) {
                $this->assignDefaultImages($store);
            }

            // Create subscription
            Subscription::create([
                "store_id" => $store->id,
                "plan_id" => $validated["plan_id"],
                "starts_at" => now(),
                "status" => "active",
            ]);

            // Attach user if provided
            if (!empty($validated["user_id"])) {
                $store->users()->attach($validated["user_id"]);
            }

            DB::commit();

            return redirect()
                ->route("admin.stores.index")
                ->with("success", "Tienda creada exitosamente");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors([
                    "error" => "Error al crear la tienda: " . $e->getMessage(),
                ]);
        }
    }

    /**
     * Display the specified store
     */
    public function show(Store $store)
    {
        return redirect()->route("admin.stores.edit", $store);
    }

    /**
     * Show the form for editing the specified store
     */
    public function edit(Store $store)
    {
        $store->load(["subscription.plan", "users"]);
        $plans = Plan::where("is_active", true)->get();
        $users = User::whereIn("role", ["owner", "seller"])->get();

        return view("admin.stores.edit", compact("store", "plans", "users"));
    }

    /**
     * Update the specified store in storage
     */
    public function update(Request $request, Store $store)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "slug" => [
                "required",
                "string",
                "max:50",
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique("stores")
                    ->ignore($store->id)
                    ->whereNull("deleted_at"),
            ],
            "ruc" => [
                "required",
                "string",
                "size:11",
                'regex:/^[0-9]{11}$/',
                Rule::unique("stores")
                    ->ignore($store->id)
                    ->whereNull("deleted_at"),
            ],
            "business_category" => "required|string|max:100",
            "address" => "nullable|string|max:255",
            "phone" => "nullable|string|max:20",
            "logo" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            "hero_image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:5120",
            // Tax configuration
            "tax_region" => "required|string|in:costa,selva",
            "charges_tax" => "nullable|boolean",
            "tax_rate" => "nullable|numeric|min:0|max:100",
            // Social media
            "instagram_url" => "nullable|url|max:255",
            "facebook_url" => "nullable|url|max:255",
            "twitter_url" => "nullable|url|max:255",
            "tiktok_url" => "nullable|url|max:255",
        ]);

        DB::beginTransaction();

        try {
            $updateData = [
                "name" => $validated["name"],
                "slug" => $validated["slug"],
                "ruc" => $validated["ruc"],
                "business_category" => $validated["business_category"],
                "address" => $validated["address"] ?? null,
                "phone" => $validated["phone"] ?? null,
                // Tax configuration
                "tax_region" => $validated["tax_region"],
                "charges_tax" => $validated["tax_region"] === 'selva' ? false : ($validated["charges_tax"] ?? false),
                "tax_rate" => $validated["tax_rate"] ?? 18.00,
                // Social media
                "instagram_url" => $validated["instagram_url"] ?? null,
                "facebook_url" => $validated["facebook_url"] ?? null,
                "twitter_url" => $validated["twitter_url"] ?? null,
                "tiktok_url" => $validated["tiktok_url"] ?? null,
            ];

            // Handle logo upload
            if ($request->hasFile("logo")) {
                // Delete old logo if exists
                if (
                    $store->logo_path &&
                    Storage::disk("public")->exists($store->logo_path)
                ) {
                    Storage::disk("public")->delete($store->logo_path);
                }
                $updateData["logo_path"] = $request
                    ->file("logo")
                    ->store("stores/logos", "public");
            }

            // Handle hero image upload
            if ($request->hasFile("hero_image")) {
                // Delete old hero image if exists
                if (
                    $store->hero_image_path &&
                    Storage::disk("public")->exists($store->hero_image_path)
                ) {
                    Storage::disk("public")->delete($store->hero_image_path);
                }
                $updateData["hero_image"] = $request
                    ->file("hero_image")
                    ->store("stores/heroes", "public");
            }

            $store->update($updateData);

            DB::commit();

            return redirect()
                ->route("admin.stores.index")
                ->with("success", "Tienda actualizada exitosamente");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors([
                    "error" =>
                        "Error al actualizar la tienda: " . $e->getMessage(),
                ]);
        }
    }

    /**
     * Remove the specified store from storage (soft delete)
     */
    public function destroy(Store $store)
    {
        DB::beginTransaction();

        try {
            // Cancel active subscriptions
            Subscription::where("store_id", $store->id)
                ->where("status", "active")
                ->update([
                    "status" => "cancelled",
                    "ends_at" => now(),
                ]);

            // Soft delete the store
            $store->delete();

            DB::commit();

            return redirect()
                ->route("admin.stores.index")
                ->with("success", "Tienda eliminada exitosamente");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors([
                "error" => "Error al eliminar la tienda: " . $e->getMessage(),
            ]);
        }
    }

    /**
     * Toggle store active status
     */
    public function toggle(Store $store)
    {
        $store->update([
            "is_active" => !$store->is_active,
        ]);

        return back()->with("success", "Estado de la tienda actualizado");
    }

    /**
     * Update store plan
     */
    /**
     * Update store plan
     */
    public function updatePlan(Request $request, Store $store)
    {
        $request->validate([
            "plan_id" => "required|exists:plans,id",
        ]);

        $newPlan = Plan::findOrFail($request->input("plan_id"));

        try {
            DB::transaction(function () use ($store, $newPlan) {
                // 1. Cancel active subscriptions explicitly
                Subscription::where("store_id", $store->id)
                    ->where("status", "active")
                    ->update([
                        "status" => "cancelled",
                        "ends_at" => now(),
                    ]);

                // 2. Create new subscription with snapshot using Service
                // This ensures metadata.plan_snapshot is created correctly
                \App\Services\SubscriptionService::createWithPlan($store, $newPlan);
            });

            return back()->with("success", "Plan actualizado correctamente. Los límites se han recalculado.");
        } catch (\Exception $e) {
            return back()->withErrors(["error" => "Error al actualizar el plan: " . $e->getMessage()]);
        }
    }

    /**
     * Assign default images to store based on business category
     */
    private function assignDefaultImages(Store $store)
    {
        $defaultImages = [
            "restaurante" => [
                "logo" => "defaults/restaurante/logo.png",
                "hero" => "defaults/restaurante/hero.jpg",
            ],
            "tienda" => [
                "logo" => "defaults/tienda/logo.png",
                "hero" => "defaults/tienda/hero.jpg",
            ],
            "farmacia" => [
                "logo" => "defaults/farmacia/logo.png",
                "hero" => "defaults/farmacia/hero.jpg",
            ],
            "bodega" => [
                "logo" => "defaults/bodega/logo.png",
                "hero" => "defaults/bodega/hero.jpg",
            ],
            "default" => [
                "logo" => "defaults/general/logo.png",
                "hero" => "defaults/general/hero.jpg",
            ],
        ];

        $category = strtolower($store->business_category);
        $images = $defaultImages[$category] ?? $defaultImages["default"];

        $updateData = [];
        if (!$store->logo_path) {
            $updateData["logo_path"] = $images["logo"];
        }
        if (!$store->hero_image) {
            $updateData["hero_image"] = $images["hero"];
        }

        if (!empty($updateData)) {
            $store->update($updateData);
        }
    }

    /**
     * Attach a user to a store
     */
    public function attachUser(Request $request, Store $store)
    {
        $validated = $request->validate([
            "user_id" => "required|exists:users,id",
        ]);

        if (
            $store->users()->where("user_id", $validated["user_id"])->exists()
        ) {
            return back()->withErrors([
                "error" => "El usuario ya está asociado a esta tienda",
            ]);
        }

        $store->users()->attach($validated["user_id"]);

        return back()->with(
            "success",
            "Usuario asociado a la tienda exitosamente",
        );
    }

    /**
     * Detach a user from a store
     */
    public function detachUser(Store $store, User $user)
    {
        $store->users()->detach($user->id);

        return back()->with(
            "success",
            "Usuario desvinculado de la tienda exitosamente",
        );
    }
}
