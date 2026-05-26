<?php

namespace App\Models;

use App\Enums\BusinessType;
use App\Services\DefaultImageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "name",
        "slug",
        "description",
        "logo_path",
        "hero_image_path",
        "phone",
        "whatsapp",
        "email",
        "plan",
        "is_active",
        "ruc",
        "business_name",
        "business_category",
        "address",
        "country",
        "currency",
        "timezone",
        "trial_ends_at",
        "business_type",
        "logo_image",
        "hero_image",
        "charges_tax",
        "tax_region",
        "tax_rate",
        "instagram_url",
        "facebook_url",
        "twitter_url",
        "tiktok_url",
    ];

    protected $casts = [
        "is_active" => "boolean",
        "trial_ends_at" => "datetime",
        "business_type" => BusinessType::class,
        "charges_tax" => "boolean",
        "tax_rate" => "decimal:2",
    ];

    /**
     * Check if store has any social media links configured
     */
    public function hasSocials(): bool
    {
        return !empty($this->instagram_url)
            || !empty($this->facebook_url)
            || !empty($this->twitter_url)
            || !empty($this->tiktok_url);
    }

    /**
     * Get array of configured social links
     */
    public function socialLinks(): array
    {
        return array_filter([
            'instagram' => $this->instagram_url,
            'facebook' => $this->facebook_url,
            'twitter' => $this->twitter_url,
            'tiktok' => $this->tiktok_url,
        ]);
    }

    /**
     * Check if store has logo configured
     */
    public function hasLogo(): bool
    {
        return !empty($this->logo_path)
            || !empty($this->logo_image)
            || !empty(optional($this->settings)->logo);
    }

    /**
     * Many-to-Many relationship with users
     * A store can have multiple users associated
     */
    public function users()
    {
        return $this->belongsToMany(
            User::class,
            "store_user",
        )->withTimestamps();
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Get the public URL of the store.
     * Use {slug}.localhost:8000 in local
     * Use {slug}.minegocio.pe in production
     */
    public function getPublicUrlAttribute()
    {
        $port = app()->environment('local') ? ':8000' : '';
        $domain = app()->environment('local') ? 'localhost' : 'minegocio.pe';
        $scheme = app()->environment('local') ? 'http' : 'https';

        return "{$scheme}://{$this->slug}.{$domain}{$port}";
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function getPlanAttribute()
    {
        return $this->subscription?->plan;
    }

    public function onboardingSteps()
    {
        return $this->hasMany(StoreOnboardingStep::class);
    }
    public function settings()
    {
        return $this->hasOne(StoreSetting::class)->withDefault([
            "show_hero" => false,
            "show_categories" => true,
            "show_products" => true,
        ]);
    }

    public function about()
    {
        return $this->hasOne(StoreAbout::class);
    }

    /**
     * Obtiene la URL del hero de la tienda (personalizada o por defecto)
     */
    public function getHeroImageUrl(): string
    {
        return DefaultImageService::getStoreImageUrl(
            $this,
            "hero",
            $this->hero_image,
        );
    }

    /**
     * Obtiene la URL del logo de la tienda (personalizada o por defecto)
     */
    public function getLogoImageUrl(): string
    {
        return DefaultImageService::getStoreImageUrl(
            $this,
            "card",
            $this->logo_image,
        );
    }

    /**
     * Obtiene la URL del placeholder de producto para esta tienda
     */
    public function getProductPlaceholderUrl(): string
    {
        $businessType = $this->business_type ?: BusinessType::GENERAL;
        return DefaultImageService::getDefaultProductPlaceholderUrl(
            $businessType,
        );
    }

    /**
     * Verifica si la tienda tiene todas las imágenes por defecto disponibles
     */
    public function hasCompleteDefaultImages(): bool
    {
        $businessType = $this->business_type ?: BusinessType::GENERAL;
        $validation = DefaultImageService::validateDefaultImages($businessType);
        return !in_array(false, $validation, true);
    }

    /**
     * Obtiene el nombre del rubro de negocio legible
     */
    public function getBusinessTypeLabel(): string
    {
        $businessType = $this->business_type ?: BusinessType::GENERAL;
        return $businessType->label();
    }

    /**
     * Determina si la tienda debe cobrar impuestos (IGV)
     * La selva está automáticamente exonerada
     */
    public function shouldChargeTax(): bool
    {
        // Selva siempre exonerada de IGV
        if (in_array(strtolower($this->tax_region ?? ''), ['selva'])) {
            return false;
        }

        return (bool) $this->charges_tax;
    }

    /**
     * Obtiene la tasa de impuesto aplicable
     * Retorna 0 si la tienda no cobra impuestos
     */
    public function getTaxRate(): float
    {
        if (!$this->shouldChargeTax()) {
            return 0.0;
        }

        return (float) ($this->tax_rate ?? 18.00);
    }

    /**
     * Calcula el impuesto para un monto dado
     */
    public function calculateTax(float $amount): float
    {
        if (!$this->shouldChargeTax()) {
            return 0.0;
        }

        return round($amount * ($this->getTaxRate() / 100), 2);
    }
}
