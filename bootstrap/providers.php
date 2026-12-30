<?php

use App\Providers\AppServiceProvider;
use App\Providers\BBCodeServiceProvider;
use App\Providers\BladeServiceProvider;
use App\Providers\HelpersServiceProvider;
use App\Providers\StartupServiceProvider;
use Biscolab\ReCaptcha\ReCaptchaServiceProvider;

return [
    // packages
    ReCaptchaServiceProvider::class,

    // application
    AppServiceProvider::class,
    BladeServiceProvider::class,
    HelpersServiceProvider::class,
    BBCodeServiceProvider::class,
    StartupServiceProvider::class,
];
