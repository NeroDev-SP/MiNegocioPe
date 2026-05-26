<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StoreSettingController extends Controller
{
    public function edit()
    {
        $settings = \Illuminate\Support\Facades\Auth::user()->store->settings;
        return view('panel.store.settings', compact('settings'));
    }

    public function update(\Illuminate\Http\Request $request)
    {
        $store = \Illuminate\Support\Facades\Auth::user()->store;
        $settings = $store->settings;

        $validated = $request->validate([
            'logo' => ['nullable', 'image', 'max:2048'], // 2MB
            'hero_image' => ['nullable', 'image', 'max:5120'], // 5MB
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:255'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'tiktok' => ['nullable', 'url', 'max:255'],
            // Checkboxes don't send anything if unchecked, handle manually
        ]);

        // Handle File Uploads
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('stores/' . $store->id . '/logo', 'public');
            $settings->logo = $path;
        }

        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('stores/' . $store->id . '/hero', 'public');
            $settings->hero_image = $path;
        }

        // Handle Text Fields
        $settings->hero_title = $request->hero_title;
        $settings->hero_subtitle = $request->hero_subtitle;
        $settings->facebook = $request->facebook;
        $settings->instagram = $request->instagram;
        $settings->tiktok = $request->tiktok;

        // Handle Toggles
        $settings->show_hero = $request->has('show_hero');
        $settings->show_categories = $request->has('show_categories');
        $settings->show_products = $request->has('show_products');

        $settings->save();

        return back()->with('status', 'settings-updated');
    }
}
