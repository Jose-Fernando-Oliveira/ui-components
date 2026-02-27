<?php

namespace Go\Ui\Components;

use Go\Ui\Components\Concerns\HasAttributes;
use Go\Ui\Render\PhpTemplateRenderer;
use Go\Ui\UI;

final class Button
{
    use HasAttributes;

    private string $theme = 'default';
    private string $label;
    private string $variant = 'default';
    private string $size = 'md';

    public function __construct(string $label)
    {
        $this->label = $label;
    }

    public function theme(string $theme): self { $this->theme = $theme; return $this; }

    public function primary(): self { $this->variant = 'primary'; return $this; }
    public function secondary(): self { $this->variant = 'secondary'; return $this; }
    public function danger(): self { $this->variant = 'danger'; return $this; }

    public function sm(): self { $this->size = 'sm'; return $this; }
    public function md(): self { $this->size = 'md'; return $this; }
    public function lg(): self { $this->size = 'lg'; return $this; }

    public function render(): string
    {
        $renderer = new PhpTemplateRenderer();
        $path = UI::themeComponentPath($this->theme, 'button.php');

        return $renderer->render($path, [
            'label' => $this->label,
            'variant' => $this->variant,
            'size' => $this->size,
            'attrs' => $this->attrs,
            'theme' => $this->theme,
        ]);
    }

    public function __toString(): string
    {
        try { return $this->render(); } catch (\Throwable) { return ''; }
    }
}