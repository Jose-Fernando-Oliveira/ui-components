<?php

namespace SeuNome\Ui\Laravel\View\Components;

use Illuminate\View\Component;
use SeuNome\Ui\UI;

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

        foreach ($attrs as $k => $v) $btn->attr((string)$k, (string)$v);

        return $btn->render();
    }
}