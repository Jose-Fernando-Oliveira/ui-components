<?php

namespace Go\Ui\Laravel\Blade;

use Go\Ui\UI;

final class UiBladeDirectives
{
    public static function render(string $component, array $props = []): string
    {
        $theme = $props['theme'] ?? null;
        if ($theme) UI::theme((string)$theme);

        return match ($component) {
            'button' => self::button($props),
            'radiobutton' => self::radiobutton($props),
            'input' => self::input($props),
            'form_open' => self::formOpen($props),
            'form_close' => self::formClose(),
            default => '',
        };
    }

    private static function button(array $p): string
    {
        $label = (string)($p['label'] ?? 'Button');
        $btn = UI::button($label);

        if (!empty($p['variant']) && method_exists($btn, (string)$p['variant'])) {
            $btn->{(string)$p['variant']}();
        }
        if (!empty($p['size']) && method_exists($btn, (string)$p['size'])) {
            $btn->{(string)$p['size']}();
        }
        if (!empty($p['attrs']) && is_array($p['attrs'])) {
            $btn->attrs($p['attrs']);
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
            $rb->attrs($p['attrs']);
        }

        return $rb->render();
    }

    private static function input(array $p): string
    {
        $name = (string)($p['name'] ?? 'field');
        $in = UI::input($name);

        if (!empty($p['type'])) $in->type((string)$p['type']);
        if (!empty($p['label'])) $in->label((string)$p['label']);
        if (array_key_exists('value', $p)) $in->value($p['value'] !== null ? (string)$p['value'] : null);
        if (!empty($p['required'])) $in->required(true);
        if (!empty($p['hint'])) $in->hint((string)$p['hint']);
        if (!empty($p['error'])) $in->error((string)$p['error']);

        if (!empty($p['attrs']) && is_array($p['attrs'])) $in->attrs($p['attrs']);

        return $in->render();
    }

    private static function formOpen(array $p): string
    {
        $f = UI::form();
        if (!empty($p['action'])) $f->action((string)$p['action']);
        if (!empty($p['method'])) $f->method((string)$p['method']);
        if (!empty($p['layout'])) $f->layout((string)$p['layout']);
        if (!empty($p['attrs']) && is_array($p['attrs'])) $f->attrs($p['attrs']);

        return $f->open();
    }

    private static function formClose(): string
    {
        return UI::form()->close();
    }
}