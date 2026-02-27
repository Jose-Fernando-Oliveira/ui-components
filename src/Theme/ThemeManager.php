<?php

namespace Go\Ui\Theme;

final class ThemeManager
{
    private string $defaultTheme = 'default';

    /** @var string[] */
    private array $allowedThemes = ['default', 'clean', 'tailwind'];

    /** @var callable|null */
    private $resolver = null;

    private ?string $forcedTheme = null;

    public function setDefaultTheme(string $theme): void
    {
        $this->defaultTheme = $theme;
    }

    /** @param string[] $themes */
    public function setAllowedThemes(array $themes): void
    {
        $this->allowedThemes = array_values(array_unique(array_filter($themes)));
        if (!$this->allowedThemes) {
            $this->allowedThemes = ['default'];
        }
    }

    public function setResolver(?callable $resolver): void
    {
        $this->resolver = $resolver;
    }

    public function forceTheme(?string $theme): void
    {
        $this->forcedTheme = $theme;
    }

    public function current(): string
    {
        $candidate = $this->forcedTheme;

        if (!$candidate && $this->resolver) {
            $candidate = (string) call_user_func($this->resolver);
        }

        if (!$candidate) {
            $candidate = $this->defaultTheme;
        }

        return $this->sanitize($candidate);
    }

    public function sanitize(string $theme): string
    {
        $theme = trim($theme);
        if ($theme === '') return 'default';

        // allowlist
        if (!in_array($theme, $this->allowedThemes, true)) {
            return 'default';
        }

        return $theme;
    }
}