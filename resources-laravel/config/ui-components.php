<?php

return [
    'theme' => env('UI_THEME', 'default'),

    'allowed_themes' => ['default', 'clean', 'tailwind'],

    // Se quiser tema dinâmico por usuário:
    // coloque em AppServiceProvider:
    // config(['ui-components.resolver' => fn() => auth()->user()?->theme ?? config('ui-components.theme')]);
    'resolver' => null,
];