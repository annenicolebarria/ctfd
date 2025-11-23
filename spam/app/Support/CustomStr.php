<?php

namespace App\Support;

use Illuminate\Support\Str as BaseStr;

class CustomStr extends BaseStr
{
    /**
     * Limit the number of characters in a string.
     * This is a safe implementation that works without mbstring extension
     *
     * @param  string  $value
     * @param  int  $limit
     * @param  string  $end
     * @return string
     */
    public static function limit($value, $limit = 100, $end = '...')
    {
        if (function_exists('mb_strimwidth')) {
            return mb_strimwidth($value, 0, $limit, $end);
        }
        
        // Fallback implementation without mbstring
        if (strlen($value) <= $limit) {
            return $value;
        }
        
        return rtrim(substr($value, 0, $limit - strlen($end))) . $end;
    }
}
