<?php

namespace SeuNome\Ui\Components;

use SeuNome\Ui\Render\PhpTemplateRenderer;
use SeuNome\Ui\UI;

final class RadioButton
{
    private string $theme = 'default';
    private string $name;
    private string $value;
    private string $label;

    private bool $checked = false;
    private array $attrs = [];

    public function __construct(string $name, string $value, string $label)
    {
        $this->name = $name;
        $this->value = $value;
        $this->label = $label;
    }

    public function theme(string $theme): self { $this->theme = $theme; return $this; }
    public function checked(bool $checked = true): self { $this->checked = $checked; return $this; }

    public function attr(string $key, string $value): self
    {
        $this->attrs[$key] = $value;
        return $this;
    }

    public function render(): string
    {
        $renderer = new PhpTemplateRenderer();
        $path = UI::themeComponentPath($this->theme, 'radiobutton.php');

        return $renderer->render($path, [
            'name' => $this->name,
            'value' => $this->value,
            'label' => $this->label,
            'checked' => $this->checked,
            'attrs' => $this->attrs,
            'theme' => $this->theme,
        ]);
    }

    public function __toString(): string
    {
        try { return $this->render(); } catch (\Throwable $e) { return ''; }
    }
}