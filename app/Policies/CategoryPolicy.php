<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
{
    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Admin
        if ($user->role === 'admin') {
            return true;
        }

        $store = $user->store;
        if (!$store)
            return false;

        $plan = $store->plan;
        if (!$plan)
            return false;

        $maxCategories = $plan->max_categories;
        if ($maxCategories === null) {
            return true;
        }

        return $store->categories()->count() < $maxCategories;
    }

    public function update(User $user, Category $category): bool
    {
        return $user->store_id === $category->store_id;
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->store_id === $category->store_id;
    }
}
