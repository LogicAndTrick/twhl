<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use LogicAndTrick\WikiCodeParser\Parser;
use LogicAndTrick\WikiCodeParser\ParserConfiguration;

class BBCodeServiceProvider extends ServiceProvider
{
    protected bool $defer = true;

    public function register(): void
    {
        $this->app->singleton('bbcode', function ($app) {
            return new Parser($this->getConfig());
        });
    }

    /**
     * @return list<string>
     */
    public function provides(): array
    {
        return [
            'bbcode'
        ];
    }

    private function getConfig(): ParserConfiguration
    {
        $url = config('app.url');
        return ParserConfiguration::Twhl($url);
    }
}
