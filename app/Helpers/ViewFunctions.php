<?php

use Illuminate\Support\Str;
use LogicAndTrick\WikiCodeParser\ParseResult;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;

if (!function_exists('tag')) {
    /**
     * @param string $type
     * @param list<array<string, mixed>> $arguments
     * @param string|null $content
     * @return string
     */
    function tag(string $type, array $arguments, string|null $content): string
    {
        $str = '<' . $type;
        foreach ($arguments as $a) {
            // @phpstan-ignore function.alreadyNarrowedType
            if (is_array($a)) {
                foreach ($a as $key => $val) {
                    $str .= ' ' . $key . '="' . $val . '"';
                }
            }
        }
        if ($content) $str .= '>' . $content . '</' . $type . '>';
        else $str .= ' />';
        return $str;
    }
}

if (!function_exists('act')) {
    /**
     * @param string $controller
     * @param string $action
     * @param int|string|array<int|string, mixed> ...$args
     * @return string
     */
    function act(string $controller, string $action, int|string|array ...$args): string
    {
        $arr = [];
        foreach ($args as $arg) {
            if (!is_array($arg)) $arr[] = $arg;
            else foreach ($arg as $k => $v) $arr[$k] = $v;
        }
        return url($controller . '/' . $action, $arr);
    }
}

if (!function_exists('actlink')) {
    /**
     * @param int|string|array<int|string, mixed> ...$args
     */
    function actlink(string $text, string $controller, string $action, int|string|array ...$args): string
    {
        $args[] = ['href' => act($controller, $action, ...$args)];
        return tag('a', $args, $text);
    }
}

if (!function_exists('permission')) {
    function permission(string|bool $permission = true): bool
    {
        $user = Auth::user();
        if ($permission === true && !$user) return false;
        if (is_string($permission) && (!$user || !$user->hasPermission($permission))) return false;
        return true;
    }
}

if (!function_exists('format_filesize')) {
    function format_filesize(string|int $bytes): string
    {
        $bytes = (int)$bytes;
        if ($bytes < 1024) return $bytes . 'b';
        $kbytes = $bytes / 1024;
        if ($kbytes < 1024) return round($kbytes, 2) . 'kb';
        $mbytes = $kbytes / 1024;
        if ($mbytes < 1024) return round($mbytes, 2) . 'mb';
        $gbytes = $mbytes / 1024;
        if ($gbytes < 1024) return round($gbytes, 2) . 'gb';
        $tbytes = $gbytes / 1024;
        if ($tbytes < 1024) return round($tbytes, 2) . 'tb';
        $pbytes = $tbytes / 1024;
        return round($pbytes, 2) . 'pb';
    }
}

if (!function_exists('egg')) {
    function egg(): string
    {
        return \App\Helpers\Egg::GetEggClass();
    }
}

if (!function_exists('render_time')) {
    function render_time(): string
    {
        return \App\Helpers\Egg::GetRenderTime();
    }
}

if (!function_exists('ordinal')) {
    function ordinal(int $number, bool $include_number = true): string
    {
        $ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
        $n = $include_number ? $number : '';
        if (($number % 100) >= 11 && ($number % 100) <= 13) return $n . 'th';
        else return $n . $ends[$number % 10];
    }
}

if (!function_exists('header_data')) {
    /**
     * @return array<string, mixed>
     */
    function header_data(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('header_data', now()->addHour(), function () {

            $user = \App\Models\Accounts\User::orderBy('created_at', 'desc')->first();
            $comp = \App\Models\Competitions\Competition::orderBy('created_at', 'desc')->where('status_id', '!=', \App\Models\Competitions\CompetitionStatus::DRAFT)->first();

            return [
                'user' => $user,
                'competition' => $comp
            ];
        });
    }
}

if (!function_exists('html_sanitise')) {
    function html_sanitise(string $string): string
    {
        $sanitiser = app(HtmlSanitizer::class);
        return $sanitiser->sanitize($string);
    }
}

if (!function_exists('bbcode')) {
    function bbcode(string $text, string $scope = ''): string
    {
        /** @var LogicAndTrick\WikiCodeParser\Parser $parser */
        $parser = app('bbcode');
        $result = $parser->ParseResult($text, $scope);
        return $result->ToHtml(html_sanitise(...));
    }
}

if (!function_exists('bbcode_result')) {
    function bbcode_result(string $text, string $scope = ''): ParseResult
    {
        /** @var LogicAndTrick\WikiCodeParser\Parser $parser */
        $parser = app('bbcode');
        $result = $parser->ParseResult($text, $scope);
        return $result;
    }
}
if (!function_exists('to_html')) {
    /** Convert a ParseResult to sanitized HTML */
    function to_html(ParseResult $result): string
    {
        return $result->ToHtml(html_sanitise(...));
    }
}

if (!function_exists('bbcode_excerpt')) {
    function bbcode_excerpt(string $text, int $length = 200, string $scope = 'excerpt'): string
    {
        /** @var LogicAndTrick\WikiCodeParser\Parser $parser */
        $parser = app('bbcode');
        $len = Str::length($text);
        if ($len > $length) $text = Str::substr($text, 0, $length);
        $parsed = $parser->ParseResult($text, $scope)->ToHtml(html_sanitise(...));
        if ($len > $length) $parsed .= '...';
        return $parsed;
    }
}

if (!function_exists('all_reaction_types')) {
    /**
     * @return array<int, mixed>
     */
    function all_reaction_types(): array
    {
        return Cache::remember('all_reaction_types', 60 * 60, function () {
            return App\Models\Reactions\ReactionType::query()->orderBy('orderindex')->get()->toArray();
        });
    }
}
