<?php

namespace Go\Ui\Components;

use Go\Ui\Components\Concerns\HasAttributes;
use Go\Ui\Render\PhpTemplateRenderer;
use Go\Ui\UI;

final class Input
{
    use HasAttributes;

    private string $theme = 'default';
    private string $name;
    private string $type = 'text';
    private ?string $label = null;
    private ?string $value = null;
    private bool $required = false;
    private ?string $hint = null;
    private ?string $error = null;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function theme(string $theme): self { $this->theme = $theme; return $this; }

    public function type(string $type): self { $this->type = $type; return $this; }
    public function label(string $label): self { $this->label = $label; return $this; }
    public function value(?string $value): self { $this->value = $value; return $this; }
    public function required(bool $required = true): self { $this->required = $required; return $this; }
    public function hint(?string $hint): self { $this->hint = $hint; return $this; }
    public function error(?string $error): self { $this->error = $error; return $this; }

    public function render(): string
    {
        if (empty($this->attrs['id'])) {
            $this->attrs['id'] = 'ui_' . preg_replace('/[^a-zA-Z0-9_]+/', '_', $this->name);
        }

        $renderer = new PhpTemplateRenderer();
        $path = UI::themeComponentPath($this->theme, 'input.php');

        return $renderer->render($path, [
            'name' => $this->name,
            'type' => $this->type,
            'label' => $this->label,
            'value' => $this->value,
            'required' => $this->required,
            'hint' => $this->hint,
            'error' => $this->error,
            'attrs' => $this->attrs,
            'theme' => $this->theme,
        ]);
    }

    public function __toString(): string
    {
        try { return $this->render(); } catch (\Throwable) { return ''; }
    }
}