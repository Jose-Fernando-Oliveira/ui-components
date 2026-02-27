<?php

namespace SeuNome\Ui;

use SeuNome\Ui\Components\Button;
use SeuNome\Ui\Components\RadioButton;
use SeuNome\Ui\Theme\ThemeManager;

final class UI
{
    private static ?ThemeManager $themes = null;

    private static function themes(): ThemeManager
    {
        if (!self::$themes) self::$themes = new ThemeManager();
        return self::$themes;
    }

    // ===== Theme API =====
    public static function setDefaultTheme(string $theme): void
    {
        self::themes()->setDefaultTheme($theme);
    }

    /** @param string[] $themes */
    public static function setAllowedThemes(array $themes): void
    {
        self::themes()->setAllowedThemes($themes);
    }

    public static function setThemeResolver(?callable $resolver): void
    {
        self::themes()->setResolver($resolver);
    }

    /** Fixa tema (ex.: por request/página). Retorna a própria UI pra encadear. */
    public static function theme(?string $theme): self
    {
        self::themes()->forceTheme($theme);
        return new self();
    }

    public static function currentTheme(): string
    {
        return self::themes()->current();
    }

    // ===== Components =====
    public static function button(string $label): Button
    {
        return (new Button($label))->theme(self::currentTheme());
    }

    public static function radiobutton(string $name, string $value, string $label): RadioButton
    {
        return (new RadioButton($name, $value, $label))->theme(self::currentTheme());
    }

    // helpers de paths
    public static function themeComponentPath(string $theme, string $componentFile): string
    {
        // /src/UI.php -> /resources/themes/<theme>/components/<file>
        return dirname(__DIR__) . "/resources/themes/{$theme}/components/{$componentFile}";
    }
}