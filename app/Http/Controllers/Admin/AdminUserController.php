<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Store;
use App\Models\Plan;
use App\Models\Subscription;
use App\Enums\BusinessType;
use App\Enums\SubscriptionStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

/**
 * Admin User Controller
 *
 * Gestión completa de usuarios y tiendas por parte del administrador:
 * - CRUD completo de usuarios con tiendas asociadas
 * - Asignación automática de imágenes por rubro
 * - Gestión de planes y suscripciones
 * - Reset de contraseñas
 * - Banear/desbanear usuarios
 * - Activar/desactivar tiendas
 */
class AdminUserController extends Controller
{
    /**
     * Muestra el listado de usuarios con filtros
     */
    public function index(Request $request)
    {
        $query = User::with(["store"]);

        // Filtro por búsqueda
        if ($request->filled("search")) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where("name", "like", "%{$search}%")
                    ->orWhere("email", "like", "%{$search}%")
                    ->orWhereHas("store", function ($sq) use ($search) {
                        $sq->where("name", "like", "%{$search}%")->orWhere(
                            "slug",
                            "like",
                            "%{$search}%",
                        );
                    });
            });
        }

        // Filtro por rol
        if ($request->filled("role")) {
            $query->where("role", $request->role);
        }

        // Filtro por estado (activo/baneado)
        if ($request->filled("status")) {
            if ($request->status === "active") {
                $query->whereNull("banned_at");
            } elseif ($request->status === "banned") {
                $query->whereNotNull("banned_at");
            }
        }

        $users = $query->latest()->paginate(20);

        return view("admin.users.index", compact("users"));
    }

    /**
     * Muestra el formulario de creación de usuario + tienda
     */
    public function create()
    {
        $plans = Plan::where("is_active", true)->get();
        $businessTypes = BusinessType::cases();

        return view("admin.users.create", compact("plans", "businessTypes"));
    }

    /**
     * Almacena un nuevo usuario con su tienda
     */
    public function store(Request $request)
    {
        // Validación completa
        $validated = $request->validate([
            // Usuario
            "user_name" => "required|string|max:255",
            "user_email" => "required|email|unique:users,email",
            "user_password" => "nullable|string|min:8",
            "user_phone" => "nullable|string|max:20",
            "user_role" => ["required", "in:owner,seller"],

            // Tienda
            "store_name" => "required|string|max:255",
            "store_slug" => [
                "required",
                "string",
                "max:100",
                "regex:/^[a-z0-9-]+$/",
                "unique:stores,slug",
            ],
            "store_address" => "nullable|string|max:500",
            "store_city" => "nullable|string|max:100",
            "store_region" => "nullable|string|max:100",
            "store_country" => "required|string|max:2|default:PE",
            "store_ruc" => [
                "required",
                "string",
                "max:20",
                "unique:stores,ruc",
            ],
            "business_type" => [
                "required",
                Rule::in(
                    array_map(fn($type) => $type->value, BusinessType::cases()),
                ),
            ],
            "store_phone" => "required|string|max:20",
            "store_email" => "required|email|max:255",
            "store_whatsapp" => "nullable|string|max:20",
            "currency" => "required|string|max:3|default:PEN",
            "timezone" => "required|string|default:America/Lima",

            // Plan
            "plan_id" => "required|exists:plans,id",
        ]);

        DB::beginTransaction();
        try {
            // 1. Crear la tienda primero
            $store = Store::create([
                "name" => $validated["store_name"],
                "slug" => $validated["store_slug"],
                "description" => "Tienda creada desde panel administrativo",
                "address" => $validated["store_address"] ?? null,
                "city" => $validated["store_city"] ?? null,
                "region" => $validated["store_region"] ?? null,
                "country" => $validated["store_country"],
                "ruc" => $validated["store_ruc"],
                "business_name" => $validated["store_name"],
                "business_type" => BusinessType::from(
                    $validated["business_type"],
                ),
                "phone" => $validated["store_phone"],
                "email" => $validated["store_email"],
                "whatsapp" =>
                    $validated["store_whatsapp"] ?? $validated["store_phone"],
                "currency" => $validated["currency"],
                "timezone" => $validated["timezone"],
                "is_active" => true,
            ]);

            // 2. Asignar imágenes por defecto según el rubro
            $this->assignDefaultImages(
                $store,
                BusinessType::from($validated["business_type"]),
            );

            // 3. Crear el usuario asociado a la tienda
            $password = $validated["user_password"] ?? Str::random(12);
            $user = User::create([
                "name" => $validated["user_name"],
                "email" => $validated["user_email"],
                "password" => Hash::make($password),
                "phone" => $validated["user_phone"] ?? null,
                "role" => $validated["user_role"],
                "store_id" => $store->id,
                "email_verified_at" => now(), // Auto-verificado por admin
            ]);

            // 4. Crear suscripción
            $plan = Plan::findOrFail($validated["plan_id"]);
            Subscription::create([
                "store_id" => $store->id,
                "plan_id" => $plan->id,
                "status" => SubscriptionStatus::ACTIVE,
                "starts_at" => now(),
                "ends_at" => now()->addMonth(), // 1 mes por defecto
            ]);

            DB::commit();

            // Mensaje de éxito con la contraseña generada
            $successMessage = "Usuario y tienda creados exitosamente.";
            if (!$request->filled("user_password")) {
                $successMessage .=
                    " Contraseña generada: <strong>" .
                    $password .
                    "</strong> (Compártela con el usuario)";
            }

            return redirect()
                ->route("admin.users.show", $user->id)
                ->with("success", $successMessage)
                ->with(
                    "generated_password",
                    !$request->filled("user_password") ? $password : null,
                );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors([
                    "error" =>
                        "Error al crear usuario y tienda: " . $e->getMessage(),
                ]);
        }
    }

    /**
     * Muestra los detalles de un usuario y su tienda
     */
    public function show(User $user)
    {
        $user->load(["store.subscription.plan"]);
        $plans = Plan::where("is_active", true)->get();

        return view("admin.users.show", compact("user", "plans"));
    }

    /**
     * Muestra el formulario de edición
     */
    public function edit(User $user)
    {
        $user->load("store");
        $plans = Plan::where("is_active", true)->get();
        $businessTypes = BusinessType::cases();
        $currentPlan = $user->store?->subscription?->plan;

        return view(
            "admin.users.edit",
            compact("user", "plans", "businessTypes", "currentPlan"),
        );
    }

    /**
     * Actualiza un usuario y su tienda
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            // Usuario
            "user_name" => "required|string|max:255",
            "user_email" => [
                "required",
                "email",
                Rule::unique("users", "email")->ignore($user->id),
            ],
            "user_password" => "nullable|string|min:8",
            "user_phone" => "nullable|string|max:20",
            "user_role" => ["required", "in:owner,seller,admin"],

            // Tienda (solo si tiene tienda asociada)
            "store_name" => "nullable|string|max:255",
            "store_slug" => [
                "nullable",
                "string",
                "max:100",
                "regex:/^[a-z0-9-]+$/",
                Rule::unique("stores", "slug")->ignore($user->store_id),
            ],
            "store_address" => "nullable|string|max:500",
            "store_city" => "nullable|string|max:100",
            "store_region" => "nullable|string|max:100",
            "store_country" => "nullable|string|max:2",
            "store_ruc" => [
                "nullable",
                "string",
                "max:20",
                Rule::unique("stores", "ruc")->ignore($user->store_id),
            ],
            "business_type" => [
                "nullable",
                Rule::in(
                    array_map(fn($type) => $type->value, BusinessType::cases()),
                ),
            ],
            "store_phone" => "nullable|string|max:20",
            "store_email" => "nullable|email|max:255",
            "store_whatsapp" => "nullable|string|max:20",
            "currency" => "nullable|string|max:3",
            "timezone" => "nullable|string",
            "store_is_active" => "nullable|boolean",

            // Plan
            "plan_id" => "nullable|exists:plans,id",
        ]);

        DB::beginTransaction();
        try {
            // Actualizar usuario
            $userData = [
                "name" => $validated["user_name"],
                "email" => $validated["user_email"],
                "phone" => $validated["user_phone"] ?? null,
                "role" => $validated["user_role"],
            ];

            // Solo actualizar password si se proporcionó uno nuevo
            if ($request->filled("user_password")) {
                $userData["password"] = Hash::make($validated["user_password"]);
            }

            $user->update($userData);

            // Actualizar tienda si existe
            if ($user->store && $request->filled("store_name")) {
                $storeData = [
                    "name" => $validated["store_name"],
                    "slug" => $validated["store_slug"],
                    "address" => $validated["store_address"] ?? null,
                    "city" => $validated["store_city"] ?? null,
                    "region" => $validated["store_region"] ?? null,
                    "country" => $validated["store_country"] ?? "PE",
                    "ruc" => $validated["store_ruc"],
                    "business_name" => $validated["store_name"],
                    "phone" => $validated["store_phone"],
                    "email" => $validated["store_email"],
                    "whatsapp" =>
                        $validated["store_whatsapp"] ??
                        $validated["store_phone"],
                    "currency" => $validated["currency"] ?? "PEN",
                    "timezone" => $validated["timezone"] ?? "America/Lima",
                    "is_active" => $request->boolean("store_is_active", true),
                ];

                // Actualizar business_type si se proporcionó
                if ($request->filled("business_type")) {
                    $newBusinessType = BusinessType::from(
                        $validated["business_type"],
                    );
                    $storeData["business_type"] = $newBusinessType;

                    // Si cambió el rubro, actualizar imágenes
                    if (
                        $user->store->business_type !== $newBusinessType ||
                        !$user->store->logo_image ||
                        !$user->store->hero_image
                    ) {
                        $this->assignDefaultImages(
                            $user->store,
                            $newBusinessType,
                        );
                    }
                }

                $user->store->update($storeData);

                // Actualizar plan si se proporcionó
                if ($request->filled("plan_id")) {
                    $this->updateStorePlan($user->store, $validated["plan_id"]);
                }
            }

            DB::commit();

            return redirect()
                ->route("admin.users.show", $user->id)
                ->with(
                    "success",
                    "Usuario y tienda actualizados correctamente",
                );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors([
                    "error" =>
                        "Error al actualizar usuario y tienda: " .
                        $e->getMessage(),
                ]);
        }
    }

    /**
     * Elimina un usuario (soft delete)
     */
    public function destroy(User $user)
    {
        try {
            // Si tiene tienda, también eliminarla (soft delete)
            if ($user->store) {
                $user->store->delete();
            }

            $user->delete();

            return redirect()
                ->route("admin.users.index")
                ->with("success", "Usuario eliminado correctamente");
        } catch (\Exception $e) {
            return back()->withErrors([
                "error" => "Error al eliminar usuario: " . $e->getMessage(),
            ]);
        }
    }

    /**
     * Resetea la contraseña de un usuario
     */
    public function resetPassword(User $user)
    {
        $newPassword = Str::random(12);
        $user->update([
            "password" => Hash::make($newPassword),
        ]);

        return back()->with(
            "success",
            "Contraseña reseteada correctamente. Nueva contraseña: <strong>" .
                $newPassword .
                "</strong>",
        );
    }

    /**
     * Banea o desbanea un usuario
     */
    public function toggleBan(User $user)
    {
        if ($user->banned_at) {
            // Desbanear
            $user->update(["banned_at" => null]);
            $message = "Usuario desbaneado correctamente";
        } else {
            // Banear
            $user->update(["banned_at" => now()]);
            $message = "Usuario baneado correctamente";
        }

        return back()->with("success", $message);
    }

    /**
     * Cambia el rol de un usuario
     */
    public function changeRole(Request $request, User $user)
    {
        $validated = $request->validate([
            "role" => ["required", "in:admin,owner,seller"],
        ]);

        $user->update(["role" => $validated["role"]]);

        return back()->with("success", "Rol actualizado correctamente");
    }

    /**
     * Busca usuarios (AJAX)
     */
    public function search(Request $request)
    {
        $search = $request->get("q", "");

        $users = User::with("store")
            ->where(function ($query) use ($search) {
                $query
                    ->where("name", "like", "%{$search}%")
                    ->orWhere("email", "like", "%{$search}%")
                    ->orWhereHas("store", function ($q) use ($search) {
                        $q->where("name", "like", "%{$search}%");
                    });
            })
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    "id" => $user->id,
                    "name" => $user->name,
                    "email" => $user->email,
                    "role" => $user->role,
                    "store_name" => $user->store?->name,
                    "is_banned" => $user->banned_at !== null,
                ];
            });

        return response()->json($users);
    }

    /**
     * Asigna imágenes por defecto según el tipo de negocio
     */
    private function assignDefaultImages(
        Store $store,
        BusinessType $businessType,
    ) {
        // Mapeo de tipos de negocio a imágenes
        $imageMap = [
            BusinessType::RESTAURANT->value => [
                "logo" => "defaults/restaurant/logo.png",
                "hero" => "defaults/restaurant/hero.jpg",
            ],
            BusinessType::CLOTHING->value => [
                "logo" => "defaults/clothing/logo.png",
                "hero" => "defaults/clothing/hero.jpg",
            ],
            BusinessType::HARDWARE->value => [
                "logo" => "defaults/hardware/logo.png",
                "hero" => "defaults/hardware/hero.jpg",
            ],
            BusinessType::GROCERY->value => [
                "logo" => "defaults/grocery/logo.png",
                "hero" => "defaults/grocery/hero.jpg",
            ],
            BusinessType::BEAUTY->value => [
                "logo" => "defaults/beauty/logo.png",
                "hero" => "defaults/beauty/hero.jpg",
            ],
            BusinessType::ELECTRONICS->value => [
                "logo" => "defaults/electronics/logo.png",
                "hero" => "defaults/electronics/hero.jpg",
            ],
            BusinessType::SERVICES->value => [
                "logo" => "defaults/services/logo.png",
                "hero" => "defaults/services/hero.jpg",
            ],
            BusinessType::GENERAL->value => [
                "logo" => "defaults/general/logo.png",
                "hero" => "defaults/general/hero.jpg",
            ],
        ];

        $images =
            $imageMap[$businessType->value] ??
            $imageMap[BusinessType::GENERAL->value];

        $store->update([
            "logo_image" => $images["logo"],
            "hero_image" => $images["hero"],
        ]);
    }

    /**
     * Actualiza el plan de una tienda
     */
    private function updateStorePlan(Store $store, int $newPlanId)
    {
        // Cancelar suscripción activa actual
        Subscription::where("store_id", $store->id)
            ->where("status", SubscriptionStatus::ACTIVE)
            ->update([
                "status" => SubscriptionStatus::CANCELLED,
                "ends_at" => now(),
            ]);

        // Crear nueva suscripción
        Subscription::create([
            "store_id" => $store->id,
            "plan_id" => $newPlanId,
            "status" => SubscriptionStatus::ACTIVE,
            "starts_at" => now(),
            "ends_at" => now()->addMonth(),
        ]);
    }
}
