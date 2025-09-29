<?php

namespace App\Facades;

use App\Facades\Services\CheckAuthorizationFacadeService;
use Illuminate\Support\Facades\Facade;

class CheckAuthorization extends Facade
{
    public static function getFacadeAccessor()
    {
        return CheckAuthorizationFacadeService::class;
    }
}