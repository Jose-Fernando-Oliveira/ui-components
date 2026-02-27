<?php

namespace SeuNome\Ui\Laravel\Blade;

use SeuNome\Ui\UI;

final class UiBladeDirectives
{
    public static function render(string $component, array $props = []): string
    {
        $theme = $props['theme'] ?? null;

        if ($theme) {
            UI::theme($theme);
        }

        return match ($component) {
            'button' => self::button($props),
            'radiobutton' => self::radiobutton($props),
            default => '',
        };
    }

    private static function button(array $p): string
    {
        $label = (string)($p['label'] ?? 'Button');
        $btn = UI::button($label);

        if (!empty($p['variant'])) {
            $v = (string)$p['variant'];
            if (method_exists($btn, $v)) $btn->{$v}();
        }

        if (!empty($p['size'])) {
            $s = (string)$p['size'];
            if (method_exists($btn, $s)) $btn->{$s}();
        }

        if (!empty($p['attrs']) && is_array($p['attrs'])) {
            foreach ($p['attrs'] as $k => $v) $btn->attr((string)$k, (string)$v);
        }

        return $btn->render();
    }

    private static function radiobutton(array $p): string
    {
        $name = (string)($p['name'] ?? 'radio');
        $value = (string)($p['value'] ?? '1');
        $label = (string)($p['label'] ?? 'Option');

        $rb = UI::radiobutton($name, $value, $label);

        if (!empty($p['checked'])) $rb->checked(true);

        if (!empty($p['attrs']) && is_array($p['attrs'])) {
            foreach ($p['attrs'] as $k => $v) $rb->attr((string)$k, (string)$v);
        }

        return $rb->render();
    }
}