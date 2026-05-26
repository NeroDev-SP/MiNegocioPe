<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Product Policy for Multi-tenant Authorization
 *
 * Maneja autorización de productos con validación de:
 * - Límites de plan por suscripción
 * - Ownership multi-tenant por store_id
 * - Roles de usuario (admin/owner)
 * - Estado de suscripción activa
 */
class ProductPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admin puede ver productos de todas las tiendas
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Owner debe tener tienda
        return $user->store_id !== null;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Product $product): bool
    {
        // Admin puede ver cualquier producto
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Owner solo puede ver productos de su tienda
        return $user->store_id === $product->store_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Admin siempre puede crear
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Owner debe tener tienda
        $store = $user->store;
        if (!$store || !$store->is_active) {
            return false;
        }

        // Verificar suscripción activa
        $subscription = $store->subscription;
        if (!$subscription || !$subscription->isActive()) {
            return false;
        }

        // Verificar límites del plan
        return $this->checkPlanLimits($store);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product): bool
    {
        // Admin puede actualizar cualquier producto
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Owner solo puede actualizar productos de su tienda
        if ($user->store_id !== $product->store_id) {
            return false;
        }

        // Verificar que la tienda esté activa
        return $user->store->is_active;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): bool
    {
        // Admin puede eliminar cualquier producto
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Owner solo puede eliminar productos de su tienda
        if ($user->store_id !== $product->store_id) {
            return false;
        }

        // Verificar que la tienda esté activa
        return $user->store->is_active;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Product $product): bool
    {
        // Solo admin puede restaurar productos
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Owner puede restaurar si cumple límites del plan
        if ($user->store_id !== $product->store_id) {
            return false;
        }

        return $this->checkPlanLimits($user->store);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Product $product): bool
    {
        // Solo admin puede eliminar permanentemente
        return $user->role === User::ROLE_ADMIN;
    }

    /**
     * Verifica si la tienda puede crear más productos según su plan
     *
     * @param \App\Models\Store $store
     * @return bool
     */
    private function checkPlanLimits($store): bool
    {
        $subscription = $store->subscription;

        if (!$subscription) {
            return false;
        }

        // Obtener límites del plan desde el snapshot
        $planSnapshot = $subscription->getPlanSnapshot();
        if (!$planSnapshot) {
            return false;
        }

        $limits = $planSnapshot["limits"] ?? [];
        $maxProducts = $limits["max_products"] ?? 0;

        // Si es null (unlimited), permitir
        if ($maxProducts === null) {
            return true;
        }

        // Contar productos actuales (solo activos)
        $currentProducts = $store->products()->count();

        return $currentProducts < $maxProducts;
    }

    /**
     * Verifica si el usuario puede subir imágenes para el producto
     *
     * @param User $user
     * @param Product $product
     * @param int $imageCount Número de imágenes que se quieren subir
     * @return bool
     */
    public function uploadImages(
        User $user,
        Product $product,
        int $imageCount = 1,
    ): bool {
        // Verificar permisos básicos de actualización
        if (!$this->update($user, $product)) {
            return false;
        }

        // Verificar límite de 3 imágenes por producto
        $currentImages = $product->images()->count();
        $totalImages = $currentImages + $imageCount;

        return $totalImages <= 3;
    }

    /**
     * Verifica si el usuario puede cambiar el estado del producto
     *
     * @param User $user
     * @param Product $product
     * @return bool
     */
    public function toggleStatus(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }

    /**
     * Verifica si el usuario puede ver las métricas del producto
     *
     * @param User $user
     * @param Product $product
     * @return bool
     */
    public function viewMetrics(User $user, Product $product): bool
    {
        // Admin puede ver métricas de cualquier producto
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Owner solo de su tienda
        return $user->store_id === $product->store_id;
    }
}
