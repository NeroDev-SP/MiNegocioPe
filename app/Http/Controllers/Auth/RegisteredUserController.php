<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $store = \App\Models\Store::create([
            'name' => $request->name . ' Store',
            'slug' => \Illuminate\Support\Str::slug($request->name . '-' . uniqid()),
            'ruc' => str_pad(mt_rand(10000000000, 20999999999), 11, '0', STR_PAD_LEFT), // Dummy RUC
            'business_name' => $request->name . ' S.A.C.', // Dummy Business Name
            'business_type' => $request->business_type ?? 'general',
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'store_id' => $store->id,
            'role' => User::ROLE_OWNER,
        ]);

        // Fix store owner reference
        $store->owner_id = $user->id;
        $store->save();

        // Create Default Settings
        \App\Models\StoreSetting::create([
            'store_id' => $store->id,
            'hero_title' => 'Bienvenido a ' . $store->name,
            'hero_subtitle' => 'Encuentra los mejores productos aquí.',
            'show_categories' => true,
            'show_products' => true,
            'show_hero' => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('panel.dashboard', absolute: false));
    }
}
