<?php

namespace Go\Ui\Laravel;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Go\Ui\UI;

final class UiComponentsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../resources-laravel/config/ui-components.php', 'ui-components');

        $this->app->booted(function () {
            UI::setDefaultTheme(config('ui-components.theme', 'default'));
            UI::setAllowedThemes(config('ui-components.allowed_themes', ['default','clean','tailwind']));

            $resolver = config('ui-components.resolver');
            if (is_callable($resolver)) {
                UI::setThemeResolver($resolver);
            }
        });
    }

    public function boot(): void
    {
        // Publicar assets por tema
        $this->publishes([
            __DIR__ . '/../public/themes' => public_path('vendor/ui/themes'),
        ], 'ui-components-assets');

        // Publicar config
        $this->publishes([
            __DIR__ . '/../resources-laravel/config/ui-components.php' => config_path('ui-components.php'),
        ], 'ui-components-config');

        // Blade views do pacote (para <x-ui::...>)
        $this->loadViewsFrom(__DIR__ . '/../resources-laravel/views', 'ui');

        // Diretiva @ui('button', [...])
        Blade::directive('ui', function ($expression) {
            return "<?php echo \\Go\\Ui\\Laravel\\Blade\\UiBladeDirectives::render{$expression}; ?>";
        });

        // Namespace de components: <x-ui::button>
        Blade::componentNamespace('Go\\Ui\\Laravel\\View\\Components', 'ui');
    }
}