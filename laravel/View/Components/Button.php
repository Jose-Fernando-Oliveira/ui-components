<?php

namespace Go\Ui\Laravel\View\Components;

use Illuminate\View\Component;
use Go\Ui\UI;

final class Button extends Component
{
    public function __construct(
        public string $variant = 'default',
        public string $size = 'md',
        public ?string $theme = null
    ) {}

    public function render()
    {
        return view('ui::components.button');
    }

    public function html(string $slot, array $attrs = []): string
    {
        if ($this->theme) UI::theme($this->theme);

        $btn = UI::button($slot);

        if (method_exists($btn, $this->variant)) $btn->{$this->variant}();
        if (method_exists($btn, $this->size)) $btn->{$this->size}();

        $btn->attrs($attrs);

        return $btn->render();
    }
}