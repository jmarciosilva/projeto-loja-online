<?php

namespace App\Providers;

use App\Contracts\Shipping\ShippingPackagePreparer;
use App\Models\Banner;
use App\Models\Media;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\MailSettingsService;
use App\Services\MediaUsageRegistry;
use App\Services\MenuService;
use App\Services\Shipping\MultiVolumeShippingPackagePreparer;
use App\Services\StorefrontBrandingService;
use App\Services\ThemeService;
use App\Services\VisualIdentityService;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Singleton de propósito: os consumidores se registram no bootstrap, e
        // o `MediaService` precisa consultar exatamente o mesmo estado. Com um
        // bind comum, cada resolução criaria um registro vazio e a proteção
        // contra exclusão de mídia em uso passaria a não bloquear nada.
        $this->app->singleton(MediaUsageRegistry::class);
        $this->app->bind(ShippingPackagePreparer::class, MultiVolumeShippingPackagePreparer::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // A configuração SMTP salva pela loja substitui o `.env` quando existe, e
        // assim vale para todo envio. Se a tabela ainda não existe (antes do
        // migrate), o `.env` continua valendo e a aplicação segue normalmente.
        try {
            $this->app->make(MailSettingsService::class)->applyToConfig();
        } catch (\Throwable) {
            // Sem configuração utilizável no banco: o `.env` é a fonte.
        }

        $this->registerMediaConsumers();

        // As cores do tema e a identidade visual chegam ao layout público por um
        // composer específico, e não por View::share: o painel administrativo
        // usa outro layout e permanece neutro, por decisão arquitetural.
        View::composer('layouts.app', function (ViewInstance $view): void {
            $view->with('themeColors', $this->app->make(ThemeService::class)->colors());
            $branding = $this->app->make(StorefrontBrandingService::class);
            $storefrontBrand = $this->requestScoped('storefront_brand', fn () => $branding->brand());
            $visualIdentity = $this->requestScoped('storefront_identity', function () use ($storefrontBrand): array {
                $identity = $this->app->make(VisualIdentityService::class)->forPublicLayout();
                if ($identity['logo'] !== null) {
                    $identity['logo']['alt'] = $storefrontBrand['name'].' — '.$storefrontBrand['slogan'];
                }

                return $identity;
            });
            $view->with('storefrontBrand', $storefrontBrand);
            $view->with('storefrontContact', $this->requestScoped('storefront_contact', fn () => $branding->contact()));
            $view->with('visualIdentity', $visualIdentity);
            $menuService = $this->app->make(MenuService::class);
            $mainNavigation = $menuService->publicTree('main') ?? [];
            $footerNavigation = $menuService->publicTree('footer') ?? [];
            $publicCategories = $this->requestScoped('storefront_categories', fn () => $this->app->make(CategoryService::class)->publicRootCategories());
            $catalogCategories = $publicCategories->map(function ($category) use ($mainNavigation, $menuService) {
                $navigationCategory = clone $category;
                $navigationCategory->catalog_link_visible = ! $menuService->containsPublicUrl(
                    $mainNavigation,
                    route('categories.show', $category->slug),
                );
                $navigationCategory->setRelation('children', $category->children->reject(fn ($child): bool => $menuService->containsPublicUrl(
                    $mainNavigation,
                    route('categories.show', $child->slug),
                ))->values());

                return $navigationCategory;
            })->filter(fn ($category): bool => $category->catalog_link_visible || $category->children->isNotEmpty())->values();
            $view->with('mainNavigation', $mainNavigation);
            $view->with('footerNavigation', $footerNavigation);
            $view->with('catalogCategories', $catalogCategories);
            $view->with('publicCategories', $publicCategories);
            $view->with('homeNavigationVisible', ! $menuService->containsPublicUrl($mainNavigation, route('home')));
            $view->with('catalogNavigationVisible', ! $menuService->containsPublicUrl($mainNavigation, route('catalog.index')));
        });

        // As seções das views filhas são avaliadas antes do layout pai. Elas
        // recebem os dados que usam em título e metadados sem depender da ordem
        // de renderização do composer do layout.
        View::composer('home', function (ViewInstance $view): void {
            $brand = $this->requestScoped('storefront_brand', fn () => $this->app->make(StorefrontBrandingService::class)->brand());
            $identity = $this->requestScoped('storefront_identity', function () use ($brand): array {
                $identity = $this->app->make(VisualIdentityService::class)->forPublicLayout();
                if ($identity['logo'] !== null) {
                    $identity['logo']['alt'] = $brand['name'].' — '.$brand['slogan'];
                }

                return $identity;
            });
            $view->with('storefrontBrand', $brand);
            $view->with('visualIdentity', $identity);
            $view->with('publicCategories', $this->requestScoped('storefront_categories', fn () => $this->app->make(CategoryService::class)->publicRootCategories()));
        });

        View::composer('catalog.*', function (ViewInstance $view): void {
            $view->with('storefrontBrand', $this->requestScoped('storefront_brand', fn () => $this->app->make(StorefrontBrandingService::class)->brand()));
            $view->with('storefrontContact', $this->requestScoped('storefront_contact', fn () => $this->app->make(StorefrontBrandingService::class)->contact()));
        });
    }

    private function requestScoped(string $key, Closure $resolver): mixed
    {
        $attributes = $this->app['request']->attributes;
        if (! $attributes->has($key)) {
            $attributes->set($key, $resolver());
        }

        return $attributes->get($key);
    }

    /**
     * Declara quem consome a biblioteca de mídia.
     *
     * A direção é sempre consumidor → registro: a F2.7 não conhece logo,
     * favicon nem banner — são a F2.3-C e a F2.5 que se apresentam aqui. Os
     * rótulos são humanos e estáveis porque chegam ao administrador na mensagem
     * que explica por que a exclusão foi bloqueada.
     *
     * O serviço é resolvido dentro do closure, e não no boot: a verificação só
     * acontece quando alguém tenta excluir uma mídia, e ler a configuração a
     * cada requisição seria trabalho jogado fora.
     */
    private function registerMediaConsumers(): void
    {
        $registry = $this->app->make(MediaUsageRegistry::class);

        $registry->register(
            'Logo do site',
            fn (Media $media): bool => $this->app->make(VisualIdentityService::class)->isLogo($media),
        );

        $registry->register(
            'Favicon do site',
            fn (Media $media): bool => $this->app->make(VisualIdentityService::class)->isFavicon($media),
        );

        // Um único checker cobre todos os banners. Registrar um por posição
        // multiplicaria consultas sem acrescentar informação acionável: o
        // rótulo identifica o tipo de consumidor, não onde ele aparece.
        $registry->register(
            'Banner',
            fn (Media $media): bool => Banner::query()->where('media_id', $media->getKey())->exists(),
        );

        $registry->register(
            'Imagem de produto',
            fn (Media $media): bool => Schema::hasTable('products')
                && (Product::query()->where('main_media_id', $media->getKey())->exists()
                    || (Schema::hasTable('product_images') && DB::table('product_images')->where('media_id', $media->getKey())->exists())),
        );
    }
}
