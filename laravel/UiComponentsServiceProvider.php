<?php

namespace SeuNome\Ui\Laravel;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use SeuNome\Ui\UI;

final class UiComponentsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../resources-laravel/config/ui-components.php', 'ui-components');

        // Configurar temas no core
        $this->app->booted(function () {
            UI::setDefaultTheme(config('ui-components.theme', 'default'));
            UI::setAllowedThemes(config('ui-components.allowed_themes', ['default','clean','tailwind']));

            // Resolver dinâmico (ex.: por usuário)
            $resolver = config('ui-components.resolver');
            if (is_callable($resolver)) {
                UI::setThemeResolver($resolver);
            }
        });
    }

    public function boot(): void
    {
        // Publicar assets (themes) para public/vendor/ui/themes/<theme>/
        $this->publishes([
            __DIR__ . '/../public/themes' => public_path('vendor/ui/themes'),
        ], 'ui-components-assets');

        // Publicar config
        $this->publishes([
            __DIR__ . '/../resources-laravel/config/ui-components.php' => config_path('ui-components.php'),
        ], 'ui-components-config');

        // Carregar Blade views do pacote (para x-ui::...)
        $this->loadViewsFrom(__DIR__ . '/../resources-laravel/views', 'ui');

        // Blade directive @ui(...)
        Blade::directive('ui', function ($expression) {
            // Uso: @ui('button', ['label'=>'Comprar','variant'=>'primary','theme'=>'clean'])
            return "<?php echo \\SeuNome\\Ui\\Laravel\\Blade\\UiBladeDirectives::render{$expression}; ?>";
        });

        // Registrar Blade Component simples: <x-ui::button />
        Blade::componentNamespace('SeuNome\\Ui\\Laravel\\View\\Components', 'ui');
    }
}