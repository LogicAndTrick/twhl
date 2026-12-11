<?php

namespace App\Providers;

use Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // block directive to capture output and remove all whitespace between tags
        Blade::directive('collapsewhitespace', fn() => '<?php ob_start(); ?>');
        Blade::directive('endcollapsewhitespace', fn() => "<?php echo preg_replace('/>\\s+</', '><', trim(ob_get_clean())); ?>");

        // @title(page_title)
        Blade::directive('title', function ($expression) {
            return "<?php \$page_title = ($expression); ?>";
        });
    }
}
