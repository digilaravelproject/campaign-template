<?php

namespace App\Support;

class ThemeContext
{
    protected ?string $theme = null;

    public function activate(string $theme): void
    {
        abort_unless(ThemeRegistry::exists($theme), 404);
        $this->theme = $theme;
    }

    public function current(): ?string
    {
        return $this->theme;
    }

    public function active(): bool
    {
        return $this->theme !== null;
    }

    public function deactivate(): void
    {
        $this->theme = null;
    }
}
