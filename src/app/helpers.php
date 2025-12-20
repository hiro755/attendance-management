<?php

use Carbon\Carbon;

if (!function_exists('formatTime')) {
    function formatTime($time)
    {
        return $time ? Carbon::parse($time)->format('H:i') : '';
    }
}