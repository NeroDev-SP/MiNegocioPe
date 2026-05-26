<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Panel\ActivityController;
use App\Http\Controllers\Panel\ErrorCenterController;
use App\Http\Controllers\Panel\OrderController;
use App\Http\Controllers\Panel\PaymentController;
use App\Http\Controllers\Panel\PaymentProofController;
use App\Http\Controllers\Panel\ReceiptController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ==================================================================================
// 1. RUTAS DE PLATAFORMA (Admin, Panel, Landing) - Dominio Principal
// ==================================================================================
// Ruta raíz "/" - Decide dinámicamente entre landing o tienda
Route::get("/", function () {
    $host = request()->getHost();
    $baseDomain = parse_url(config("app.url"), PHP_URL_HOST) ?? "localhost";

    // Si es dominio principal sin subdominio, mostrar landing
    if (
        $host === $baseDomain ||
        $host === "localhost" ||
        $host === "127.0.0.1"
    ) {
        return view("home");
    }

    // Si hay subdominio, es una tienda - resolver y mostrar catálogo
    $slug = str_replace("." . $baseDomain, "", $host);
    $store = \App\Models\Store::where("slug", $slug)
        ->where("is_active", true)
        ->whereNull("deleted_at")
        ->first();

    if (!$store) {
        abort(404, "Tienda no encontrada o inactiva.");
    }

    // Registrar tienda en container
    app()->instance("currentStore", $store);

    // Ejecutar controlador de tienda
    return app(\App\Http\Controllers\StoreFrontController::class)->index(
        request(),
    );
})->name("home");

// Health check (sin autenticación, para monitoreo)
Route::get("/health", [
    \App\Http\Controllers\HealthController::class,
    "index",
])->name("health");



// Rutas de Autenticación (ANTES del alias para que tengan prioridad)
require __DIR__ . "/auth.php";


// ==================================================================================
// 🥈 PASO B — Alias bonito /slug (UX humano)
// ==================================================================================
// Permite que una persona diga: "Entra a minegocio.pe/juanita"
// Panel Admin (Super Admin)
Route::middleware(["auth", "role:admin"])
    ->prefix("admin")
    ->name("admin.")
    ->group(function () {
        Route::get("/dashboard", [
            \App\Http\Controllers\Admin\AdminDashboardController::class,
            "index",
        ])->name("dashboard");

        // Admin dashboard API routes
        Route::get("/dashboard/metrics", [
            \App\Http\Controllers\Admin\AdminDashboardController::class,
            "getMetrics",
        ])->name("dashboard.metrics");
        Route::get("/dashboard/alerts", [
            \App\Http\Controllers\Admin\AdminDashboardController::class,
            "getAlerts",
        ])->name("dashboard.alerts");

        // ==================== STORES MANAGEMENT ====================
        Route::prefix("stores")
            ->name("stores.")
            ->group(function () {
            Route::get("/", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "index",
            ])->name("index");
            Route::get("/create", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "create",
            ])->name("create");
            Route::post("/", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "store",
            ])->name("store");
            Route::get("/{store}", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "show",
            ])->name("show");
            Route::get("/{store}/edit", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "edit",
            ])->name("edit");
            Route::put("/{store}", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "update",
            ])->name("update");
            Route::delete("/{store}", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "destroy",
            ])->name("destroy");
            Route::patch("/{store}/toggle", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "toggle",
            ])->name("toggle");
            Route::put("/{store}/plan", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "updatePlan",
            ])->name("update-plan");
            Route::post("/{store}/attach-user", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "attachUser",
            ])->name("attach-user");
            Route::delete("/{store}/users/{user}", [
                \App\Http\Controllers\Admin\AdminStoreController::class,
                "detachUser",
            ])->name("detach-user");
        });

        // ==================== USERS MANAGEMENT ====================
        Route::prefix("users")
            ->name("users.")
            ->group(function () {
            Route::get("/", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "index",
            ])->name("index");
            Route::get("/create", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "create",
            ])->name("create");
            Route::post("/", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "store",
            ])->name("store");
            Route::get("/{user}", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "show",
            ])->name("show");
            Route::get("/{user}/edit", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "edit",
            ])->name("edit");
            Route::put("/{user}", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "update",
            ])->name("update");
            Route::delete("/{user}", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "destroy",
            ])->name("destroy");
            Route::patch("/{user}/toggle", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "toggle",
            ])->name("toggle");
            Route::post("/{user}/attach-store", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "attachStore",
            ])->name("attach-store");
            Route::delete("/{user}/stores/{store}", [
                \App\Http\Controllers\Admin\AdminUsersController::class,
                "detachStore",
            ])->name("detach-store");
        });

        // Tickets Admin
        Route::prefix("tickets")
            ->name("ticket.")
            ->group(function () {
            Route::post("/{order}/regenerate", [
                \App\Http\Controllers\TicketController::class,
                "regenerate",
            ])->name("regenerate");
            Route::get("/stats", [
                \App\Http\Controllers\TicketController::class,
                "stats",
            ])->name("stats");
        });
    });

// Panel Vendedor (Owner)
Route::middleware(["auth", "store", "role:owner"])
    ->prefix("panel")
    ->name("panel.")
    ->group(function () {
        Route::get("/", [DashboardController::class, "index"])->name(
            "dashboard",
        );
        Route::get("/dashboard", [DashboardController::class, "index"])->name(
            "dashboard",
        );

        // AJAX routes for dashboard
        Route::get("/dashboard/metrics", [
            DashboardController::class,
            "getMetrics",
        ])->name("dashboard.metrics");
        Route::get("/dashboard/orders", [
            DashboardController::class,
            "getRecentOrdersAjax",
        ])->name("dashboard.orders");

        Route::get("/orders", [OrderController::class, "index"])->name(
            "orders.index",
        );
        Route::get("/orders/{order}", [OrderController::class, "show"])->name(
            "orders.show",
        );
        Route::patch("/orders/{order}/status", [
            OrderController::class,
            "updateStatus",
        ])->name("orders.update-status");
        Route::patch("/orders/{order}/payment-status", [
            OrderController::class,
            "updatePaymentStatus",
        ])->name("orders.update-payment-status");
        Route::get("/orders/{order}/whatsapp", [
            OrderController::class,
            "generateWhatsAppLink",
        ])->name("orders.whatsapp-link");

        Route::resource(
            "products",
            \App\Http\Controllers\Panel\ProductController::class,
        );
        Route::resource(
            "categories",
            \App\Http\Controllers\Panel\CategoryController::class,
        );

        Route::get("/settings", [
            \App\Http\Controllers\Panel\StoreController::class,
            "edit",
        ])->name("settings.edit");
        Route::put("/settings", [
            \App\Http\Controllers\Panel\StoreController::class,
            "update",
        ])->name("settings.update");

        // Nueva ruta para Fase 3: Customización de Tienda
        Route::get("/tienda", [
            \App\Http\Controllers\Panel\StoreSettingController::class,
            "edit",
        ])->name("store.settings.edit");
        Route::put("/tienda", [
            \App\Http\Controllers\Panel\StoreSettingController::class,
            "update",
        ])->name("store.settings.update");

        // Sección Nosotros (About)
        Route::get("/tienda/nosotros", [
            \App\Http\Controllers\Panel\StoreAboutController::class,
            "edit",
        ])->name("store.about");
        Route::put("/tienda/nosotros", [
            \App\Http\Controllers\Panel\StoreAboutController::class,
            "update",
        ])->name("store.about.update");

        Route::post("/orders/{order}/emit-receipt", [
            \App\Http\Controllers\Panel\OrderReceiptController::class,
            "store",
        ])->name("orders.emit-receipt");
        Route::post("/orders/{order}/mark-paid", [
            PaymentController::class,
            "markAsPaid",
        ])->name("orders.mark-paid");

        Route::get("/payments", [PaymentController::class, "index"])->name(
            "payments.index",
        );
        Route::get("/payments/{payment}", [
            PaymentController::class,
            "show",
        ])->name("payments.show");

        Route::post("/payment-proofs/{proof}/approve", [
            PaymentProofController::class,
            "approve",
        ])->name("payment-proofs.approve");
        Route::post("/payment-proofs/{proof}/reject", [
            PaymentProofController::class,
            "reject",
        ])->name("payment-proofs.reject");

        Route::get("/receipts", [ReceiptController::class, "index"])->name(
            "receipts.index",
        );
        Route::get("/receipts/{receipt}/download", [
            ReceiptController::class,
            "download",
        ])->name("receipts.download");
        // Rate limiting HTTP complementario: 5 requests por minuto
        Route::post("/receipts/{receipt}/resend", [
            ReceiptController::class,
            "resend",
        ])
            ->middleware("throttle:5,1")
            ->name("receipts.resend");

        Route::get("/activity", [ActivityController::class, "index"])->name(
            "activity.index",
        );

        Route::get("/system", [
            \App\Http\Controllers\Panel\SystemController::class,
            "index",
        ])->name("system.index");

        Route::prefix("billing")
            ->name("billing.")
            ->group(function () {
                Route::get("/", [
                    \App\Http\Controllers\Panel\BillingController::class,
                    "index",
                ])->name("index");
                Route::get("/usage", function () {
                    return view("panel.billing.usage");
                })->name("usage");

                Route::prefix("invoices")
                    ->name("invoices.")
                    ->group(function () {
                        Route::get("/", [
                            \App\Http\Controllers\Panel\BillingInvoiceController::class,
                            "index",
                        ])->name("index");
                        Route::get("/{invoice}", [
                            \App\Http\Controllers\Panel\BillingInvoiceController::class,
                            "show",
                        ])->name("show");
                        Route::post("/{invoice}/pay", [
                            \App\Http\Controllers\Panel\BillingInvoiceController::class,
                            "pay",
                        ])->name("pay");
                    });

                Route::post("/invoices/{invoice}/mark-as-paid", [
                    \App\Http\Controllers\Panel\BillingController::class,
                    "markAsPaid",
                ])->name("invoices.mark-as-paid");
            });

        Route::prefix("users")
            ->name("users.")
            ->group(function () {
                Route::get("/", [
                    \App\Http\Controllers\Panel\UserController::class,
                    "index",
                ])->name("index");
            });

        Route::prefix("notifications")
            ->name("notifications.")
            ->group(function () {
                Route::get("/", [
                    \App\Http\Controllers\Panel\NotificationController::class,
                    "index",
                ])->name("index");
            });

        Route::prefix("errors")
            ->name("errors.")
            ->group(function () {
                Route::get("/", [ErrorCenterController::class, "index"])->name(
                    "index",
                );
                // Rate limiting HTTP complementario: 5 requests por minuto
                Route::post("/receipts/{receipt}/retry-delivery", [
                    ErrorCenterController::class,
                    "retryDelivery",
                ])
                    ->middleware("throttle:5,1")
                    ->name("retry-delivery");
                Route::post("/receipts/{receipt}/retry-sunat", [
                    ErrorCenterController::class,
                    "retrySunat",
                ])
                    ->middleware("throttle:5,1")
                    ->name("retry-sunat");
                Route::post("/{type}/{id}/resolve", [
                    ErrorCenterController::class,
                    "markResolved",
                ])->name("resolve");
            });
    });

Route::middleware("auth")->group(function () {
    Route::get("/profile", [ProfileController::class, "edit"])->name(
        "profile.edit",
    );
    Route::patch("/profile", [ProfileController::class, "update"])->name(
        "profile.update",
    );
    Route::delete("/profile", [ProfileController::class, "destroy"])->name(
        "profile.destroy",
    );
});

// ==================================================================================
// 2. RUTAS DE TENANTS (Tiendas) - Subdominios
// ==================================================================================
// El middleware ResolveStoreByDomain se aplica a todas las rutas de tienda
Route::middleware(\App\Http\Middleware\ResolveStoreByDomain::class)->group(
    function () {
        // Tienda Pública - Catálogo de productos
        Route::get("/catalog", [
            \App\Http\Controllers\StoreFrontController::class,
            "index",
        ])->name("store.home");

        Route::get("/cart", [
            \App\Http\Controllers\StoreCartController::class,
            "index",
        ])->name("store.cart");

        Route::get("/libro-de-reclamaciones", [
            \App\Http\Controllers\StorePageController::class,
            "claims",
        ])->name("store.claims");
        Route::get("/terminos-y-condiciones", [
            \App\Http\Controllers\StorePageController::class,
            "terms",
        ])->name("store.terms");

        Route::get("/checkout", [
            \App\Http\Controllers\StoreCheckoutController::class,
            "create",
        ])->name("store.checkout");
        Route::post("/checkout", [
            \App\Http\Controllers\StoreCheckoutController::class,
            "store",
        ])->name("store.checkout.process");
        Route::get("/checkout/{order}/success", [
            \App\Http\Controllers\StoreCheckoutController::class,
            "success",
        ])->name("store.checkout.success");

        // Sección Nosotros Pública (Antes de /{product})
        Route::get("/about", [
            \App\Http\Controllers\StoreFrontController::class,
            "about",
        ])->name("store.about");

        Route::get("/{product}", [
            \App\Http\Controllers\StoreFrontController::class,
            "show",
        ])->name("store.product");

        // Tickets PDF (Acceso público con hash/id, protegido en controller)
        Route::prefix("tickets")
            ->name("ticket.")
            ->group(function () {
            Route::get("/{order}/download", [
                \App\Http\Controllers\TicketController::class,
                "download",
            ])->name("download");
            Route::get("/{order}/preview", [
                \App\Http\Controllers\TicketController::class,
                "preview",
            ])->name("preview");
            Route::get("/{order}/status", [
                \App\Http\Controllers\TicketController::class,
                "status",
            ])->name("status");
        });
    },
);

// ==================================================================================
// ALIAS ROUTE - MUST BE LAST
// ==================================================================================
// Redirige automáticamente de: minegocio.pe/juanita → juanita.minegocio.pe
// Esta ruta DEBE estar al final para no capturar rutas más específicas como /checkout
Route::get("/{slug}", function ($slug) {
    $host = request()->getHost();
    $baseDomain = parse_url(config("app.url"), PHP_URL_HOST) ?? "localhost";

    // Solo ejecutar en dominio principal (sin subdominios)
    if ($host !== $baseDomain && $host !== "localhost" && $host !== "127.0.0.1") {
        abort(404);
    }

    $appUrl = config("app.url");
    $protocol = parse_url($appUrl, PHP_URL_SCHEME) ?: "https";
    $domain = parse_url($appUrl, PHP_URL_HOST);
    return redirect()->away("{$protocol}://{$slug}.{$domain}");
})->where("slug", "[a-z][a-z0-9-]*");

