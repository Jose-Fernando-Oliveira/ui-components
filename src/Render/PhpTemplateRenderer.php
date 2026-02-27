<?php

namespace SeuNome\Ui\Render;

final class PhpTemplateRenderer
{
    public function render(string $templatePath, array $data = []): string
    {
        if (!is_file($templatePath)) {
            throw new \RuntimeException("Template não encontrado: {$templatePath}");
        }

        ob_start();
        extract($data, EXTR_SKIP);
        include $templatePath;
        return (string) ob_get_clean();
    }
}