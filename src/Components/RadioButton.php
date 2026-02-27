<?php

namespace Go\Ui\Components;

use Go\Ui\Components\Concerns\HasAttributes;
use Go\Ui\Render\PhpTemplateRenderer;
use Go\Ui\UI;

final class RadioButton
{
    use HasAttributes;

    private string $theme = 'default';
    private string $name;
    private string $value;
    private string $label;
    private bool $checked = false;

    public function __construct(string $name, string $value, string $label)
    {
        $this->name = $name;
        $this->value = $value;
        $this->label = $label;
    }

    public function theme(string $theme): self { $this->theme = $theme; return $this; }
    public function checked(bool $checked = true): self { $this->checked = $checked; return $this; }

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
        try { return $this->render(); } catch (\Throwable) { return ''; }
    }
}