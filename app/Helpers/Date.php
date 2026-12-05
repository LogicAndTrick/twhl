<?php namespace App\Helpers;

class Date
{
    public static function Now(): string
    {
        return gmdate('Y-m-d H:i:s');
    }

    public static function AddSeconds(string $date, int $seconds): string
    {
        return gmdate('Y-m-d H:i:s', strtotime($date) + $seconds);
    }

    public static function Format(string $date, string $format): string
    {
        return gmdate($format, strtotime($date) ?: 0);
    }

    public static function Timezone(string $date, int $timezone = 0): string
    {
        $time = strtotime($date);
        $time += $timezone * 3600;
        return gmdate('Y-m-d H:i:s', $time);
    }

    public static function DiffDays(string $date1, string $date2): int
    {
        return intval(abs(floor((strtotime($date1) - strtotime($date2)) / (60 * 60 * 24))));
    }

    public static function DiffMinutes(string $date1, string $date2): int
    {
        return intval(abs(floor((strtotime($date1) - strtotime($date2)) / (60))));
    }

    public static function NowBetween(string $start, string $end): bool
    {
        return Date::Between(Date::Now(), $start, $end);
    }

    public static function Between(string $date, string $start, string $end): bool
    {
        $d = strtotime($date);
        return strtotime($start) < $d && strtotime($end) > $d;
    }

    public static function TimeAgo(string $date): string
    {
        $time = strtotime($date);
        $now = strtotime(Date::Now());

        // http://css-tricks.com/snippets/php/time-ago-function/
        $periods = array("second", "minute", "hour", "day", "week", "month", "year", "decade");
        $lengths = array(60, 60, 24, 7, 4.35, 12, 10);

        $difference     = $now - $time;
        for($j = 0; $difference >= $lengths[$j] && $j < count($lengths)-1; $j++) {
            $difference /= $lengths[$j];
        }
        $difference = round($difference);
        $period = $periods[$j] . ($difference != 1 ? 's' : '');

        return "$difference $period ago";
    }
}