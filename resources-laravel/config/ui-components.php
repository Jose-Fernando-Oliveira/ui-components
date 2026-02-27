<?php

return [
    'theme' => env('UI_THEME', 'default'),

    'allowed_themes' => ['default', 'clean', 'tailwind'],

    // Se quiser tema por usuário, você pode setar isso no AppServiceProvider:
    // config(['ui-components.resolver' => fn() => auth()->user()?->theme ?? config('ui-components.theme')]);
    'resolver' => null,
];