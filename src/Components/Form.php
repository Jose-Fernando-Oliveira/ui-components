<?php

namespace Go\Ui\Components;

use Go\Ui\Components\Concerns\HasAttributes;
use Go\Ui\Render\PhpTemplateRenderer;
use Go\Ui\UI;

final class Form
{
    use HasAttributes;

    private string $theme = 'default';
    private string $action = '';
    private string $method = 'POST';
    private string $layout = 'stack'; // stack | inline | horizontal | card

    public function theme(string $theme): self { $this->theme = $theme; return $this; }

    public function action(string $url): self { $this->action = $url; return $this; }

    public function method(string $method): self
    {
        $this->method = strtoupper($method);
        return $this;
    }

    public function post(): self { return $this->method('POST'); }
    public function get(): self { return $this->method('GET'); }
    public function put(): self { return $this->method('PUT'); }
    public function patch(): self { return $this->method('PATCH'); }
    public function delete(): self { return $this->method('DELETE'); }

    public function layout(string $layout): self
    {
        $this->layout = $layout;
        return $this;
    }

    public function open(): string
    {
        $renderer = new PhpTemplateRenderer();
        $path = UI::themeComponentPath($this->theme, 'form_open.php');

        return $renderer->render($path, [
            'action' => $this->action,
            'method' => $this->method,
            'layout' => $this->layout,
            'attrs' => $this->attrs,
            'theme' => $this->theme,
        ]);
    }

    public function close(): string
    {
        $renderer = new PhpTemplateRenderer();
        $path = UI::themeComponentPath($this->theme, 'form_close.php');

        return $renderer->render($path, [
            'theme' => $this->theme,
        ]);
    }
}