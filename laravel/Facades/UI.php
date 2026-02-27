<?php

namespace SeuNome\Ui\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

final class UI extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \SeuNome\Ui\UI::class;
    }
}