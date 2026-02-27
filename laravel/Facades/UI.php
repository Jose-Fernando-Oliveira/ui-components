<?php

namespace Go\Ui\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

final class UI extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \Go\Ui\UI::class;
    }
}