<?php

namespace App\Providers;

use Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Arr;

class BladeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    /*
     Blade::directive('datetime', function($expression) {
         return "<?php echo with{$expression}->format('m/d/Y H:i'); ?>";
     });
    */

    public function boot(): void
    {
        // block directive to capture output and remove all whitespace between tags
        Blade::directive('collapsewhitespace', fn() => '<?php ob_start(); ?>');
        Blade::directive('endcollapsewhitespace', fn() => "<?php echo preg_replace('/>\\s+</', '><', trim(ob_get_clean())); ?>");

        // @title(page_title)
        Blade::directive('title', function ($expression) {
            return "<?php \$page_title = ($expression); ?>";
        });

        // @submit = Label
        Blade::extend(function ($view, $compiler) {
            $pattern = $this->createBladeTemplatePattern('submit');
            return preg_replace_callback($pattern, function ($matches) {
                $parameters = $this->parseBladeTemplatePattern($matches, [], [], 'label');

                $label = BladeServiceProvider::esc(Arr::get($parameters, 'label', 'Submit'));

                return "{$matches[1]}<button type='submit' class='btn btn-primary'>$label</button>";
            }, $view);
        });
    }

    private function createBladeTemplatePattern(string $name): string
    {
        return '/(?<!\w)(\s*)@' . $name . '\s*?(?:\(([^)]*)\))?(?: ?= ?([^\r\n]*))?(?!\w)/';
    }

    /**
     * @param array<int|string, mixed> $matches
     * @param list<string> $required
     * @param array<string, mixed> $named
     * @param string|false $eq
     * @return array<string, mixed>
     */
    private function parseBladeTemplatePattern(array $matches, array $required = [], array $named = [], string|false $eq = false): array
    {
        $ret = [];
        $i = 0;
        $parameters = isset($matches[2]) ? explode(' ', $matches[2]) : [];
        $creq = count($required);
        for (; $i < $creq; $i++) {
            $ret[$required[$i]] = $parameters[$i];
        }
        $ret['_'] = [];
        $n = [];
        for (; $i < count($parameters); $i++) {
            if (!$parameters[$i]) continue;
            $spl = explode('=', $parameters[$i]);
            if (count($spl) == 2) $n[$spl[0]] = $spl[1];
            else if ($parameters[$i][0] == '$') $ret['$'] = $parameters[$i];
            else $ret['_'][] = $parameters[$i];
        }
        foreach ($named as $k => $v) {
            if (array_key_exists($k, $n)) $ret[$k] = $n[$k];
            else $ret[$k] = $v;
        }
        if ($eq && isset($matches[3]) && $matches[3]) $ret[$eq] = $matches[3];
        return $ret;
    }

    private static function esc(mixed $value): mixed
    {
        if (!$value) return $value;
        if (is_array($value)) {
            $esc = [];
            foreach ($value as $v) $esc[] = BladeServiceProvider::esc($v);
            return $esc;
        }
        if (!is_string($value)) return $value;
        return str_replace("'", '&#39;', htmlspecialchars($value));
    }
}
