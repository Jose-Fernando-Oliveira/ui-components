<?php

namespace Go\Ui\Components\Concerns;

trait HasAttributes
{
    protected array $attrs = [];

    public function id(string $id): static
    {
        $this->attrs['id'] = $id;
        return $this;
    }

    public function class(string $class): static
    {
        $current = trim((string)($this->attrs['class'] ?? ''));
        $this->attrs['class'] = trim($current . ' ' . $class);
        return $this;
    }

    public function attr(string $key, string $value): static
    {
        $this->attrs[$key] = $value;
        return $this;
    }

    public function attrs(array $attrs): static
    {
        foreach ($attrs as $k => $v) {
            if ($k === 'class') $this->class((string)$v);
            else $this->attr((string)$k, (string)$v);
        }
        return $this;
    }

    public function data(string $key, string $value): static
    {
        $this->attrs['data-' . $key] = $value;
        return $this;
    }

    public function getAttrs(): array
    {
        return $this->attrs;
    }
}