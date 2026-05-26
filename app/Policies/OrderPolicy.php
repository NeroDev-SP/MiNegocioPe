<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Order Policy for Multi-tenant Authorization
 *
 * Maneja autorización de pedidos con validación estricta de:
 * - Ownership multi-tenant (store_id)
 * - Roles de usuario (admin/owner/staff)
 * - Restricciones de modificación
 */
class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admin puede ver todo
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Owner/Staff deben tener tienda
        return $user->store_id !== null;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        // Admin puede ver cualquier pedido
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Usuario debe pertenecer a la misma tienda que el pedido
        return $user->store_id === $order->store_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Los pedidos se crean públicamente, pero si un usuario quiere crear manual:
        return $user->store_id !== null && $user->store->is_active;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        // Admin puede editar cualquier pedido
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Usuario debe pertenecer a la misma tienda
        if ($user->store_id !== $order->store_id) {
            return false;
        }

        // Solo Owner y Staff pueden editar pedidos
        return in_array($user->role, [User::ROLE_OWNER, User::ROLE_STAFF]);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        // Admin puede eliminar
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        // Solo Owner puede eliminar pedidos de su tienda
        return $user->store_id === $order->store_id &&
            $user->role === User::ROLE_OWNER;
    }

    /**
     * Determine whether the user can manage payments for the order.
     */
    public function managePayments(User $user, Order $order): bool
    {
        return $this->update($user, $order);
    }
}
