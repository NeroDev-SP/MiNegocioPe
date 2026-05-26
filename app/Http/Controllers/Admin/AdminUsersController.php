<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Store;
use App\Models\Plan;
use App\Models\Subscription;
use App\Enums\BusinessType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminUsersController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index()
    {
        $users = User::with(["stores.subscription.plan"])
            ->latest()
            ->paginate(20);

        return view("admin.users.index", compact("users"));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $plans = Plan::where("is_active", true)->get();
        $businessTypes = BusinessType::cases();

        return view("admin.users.create", compact("plans", "businessTypes"));
    }

    /**
     * Store a newly created user and optionally their store
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // User data
            "name" => "required|string|max:255",
            "email" => "required|string|email|max:255|unique:users",
            "password" => "nullable|string|min:8|confirmed",
            "role" => "required|in:admin,owner,seller",

            // Store data (optional, but if provided must be complete)
            "create_store" => "boolean",
            "store_name" => "required_if:create_store,true|string|max:255",
            "slug" => [
                "required_if:create_store,true",
                "string",
                "max:50",
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique("stores")->whereNull("deleted_at"),
            ],
            "ruc" => [
                "required_if:create_store,true",
                "string",
                "size:11",
                'regex:/^[0-9]{11}$/',
                Rule::unique("stores")->whereNull("deleted_at"),
            ],
            "business_category" =>
                "required_if:create_store,true|string|max:100",
            "plan_id" => "required_if:create_store,true|exists:plans,id",
            "address" => "nullable|string|max:255",
            "phone" => "nullable|string|max:20",
        ]);

        DB::beginTransaction();

        try {
            // Create user
            $user = User::create([
                "name" => $validated["name"],
                "email" => $validated["email"],
                "password" => $validated["password"]
                    ? Hash::make($validated["password"])
                    : Hash::make(Str::random(16)), // Generate random password if not provided
                "role" => $validated["role"],
            ]);

            \Log::info('User created', ['user_id' => $user->id]);
            \Log::info('Checking create_store', ['value' => $request->boolean("create_store"), 'input' => $request->all()]);

            // Create store if requested
            if ($request->boolean("create_store")) {
                \Log::info('Entering create_store block');
                $store = Store::create([
                    "name" => $validated["store_name"],
                    "slug" => $validated["slug"],
                    "ruc" => $validated["ruc"],
                    "business_name" => $validated["store_name"], // Usar el mismo nombre de la tienda
                    "business_category" => $validated["business_category"],
                    "address" => $validated["address"] ?? null,
                    "phone" => $validated["phone"] ?? null,
                    "is_active" => true,
                ]);

                // Attach user to store (Many-to-Many)
                $user->stores()->attach($store->id);

                // Assign primary store to user (One-to-Many / BelongsTo)
                $user->store_id = $store->id;
                $user->save();

                // Create subscription using Service to generate snapshots correctly
                $plan = \App\Models\Plan::findOrFail($validated["plan_id"]);
                \App\Services\SubscriptionService::createWithPlan($store, $plan);

                // Assign default images based on business category
                $this->assignDefaultImages($store);
            }

            DB::commit();

            return redirect()
                ->route("admin.users.index")
                ->with(
                    "success",
                    "Usuario creado exitosamente" .
                    ($request->boolean("create_store")
                        ? " con su tienda asociada"
                        : ""),
                );
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors([
                    "error" => "Error al crear el usuario: " . $e->getMessage(),
                ]);
        }
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        $user->load(["stores.subscription.plan"]);

        return view("admin.users.show", compact("user"));
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        $user->load("stores");
        $plans = Plan::where("is_active", true)->get();

        return view("admin.users.edit", compact("user", "plans"));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => [
                "required",
                "string",
                "email",
                "max:255",
                Rule::unique("users")->ignore($user->id),
            ],
            "password" => "nullable|string|min:8|confirmed",
            "role" => "required|in:admin,owner,seller",
            "is_active" => "boolean",
        ]);

        DB::beginTransaction();

        try {
            $updateData = [
                "name" => $validated["name"],
                "email" => $validated["email"],
                "role" => $validated["role"],
            ];

            // Only update password if provided
            if (!empty($validated["password"])) {
                $updateData["password"] = Hash::make($validated["password"]);
            }

            $user->update($updateData);

            DB::commit();

            return redirect()
                ->route("admin.users.index")
                ->with("success", "Usuario actualizado exitosamente");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors([
                    "error" =>
                        "Error al actualizar el usuario: " . $e->getMessage(),
                ]);
        }
    }

    /**
     * Remove the specified user from storage
     */
    public function destroy(User $user)
    {
        // Prevent deleting the last admin
        if ($user->role === "admin") {
            $adminCount = User::where("role", "admin")->count();
            if ($adminCount <= 1) {
                return back()->withErrors([
                    "error" =>
                        "No puedes eliminar el último administrador del sistema",
                ]);
            }
        }

        DB::beginTransaction();

        try {
            // Soft delete associated stores
            foreach ($user->stores as $store) {
                // Renombrar slug y RUC para permitir reutilización inmediata
                $store->update([
                    'slug' => $store->slug . '-deleted-' . time(),
                    'ruc' => $store->ruc . '-deleted-' . time(),
                    'is_active' => false,
                ]);
                $store->delete();
            }

            // Delete user
            $user->delete();

            DB::commit();

            return redirect()
                ->route("admin.users.index")
                ->with("success", "Usuario eliminado exitosamente");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors([
                "error" => "Error al eliminar el usuario: " . $e->getMessage(),
            ]);
        }
    }

    /**
     * Toggle user active status
     */
    public function toggle(User $user)
    {
        $user->update([
            "is_active" => !$user->is_active,
        ]);

        return back()->with("success", "Estado del usuario actualizado");
    }

    /**
     * Assign default images to store based on business category
     */
    private function assignDefaultImages(Store $store)
    {
        // Define default images by category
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

        $store->update([
            "logo_path" => $images["logo"],
            "hero_image" => $images["hero"],
        ]);
    }

    /**
     * Attach a store to a user
     */
    public function attachStore(Request $request, User $user)
    {
        $validated = $request->validate([
            "store_id" => "required|exists:stores,id",
        ]);

        if (
            $user->stores()->where("store_id", $validated["store_id"])->exists()
        ) {
            return back()->withErrors([
                "error" => "El usuario ya está asociado a esta tienda",
            ]);
        }

        $user->stores()->attach($validated["store_id"]);

        return back()->with(
            "success",
            "Tienda asociada al usuario exitosamente",
        );
    }

    /**
     * Detach a store from a user
     */
    public function detachStore(User $user, Store $store)
    {
        $user->stores()->detach($store->id);

        return back()->with(
            "success",
            "Tienda desvinculada del usuario exitosamente",
        );
    }
}
