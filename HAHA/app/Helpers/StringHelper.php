<?php

namespace App\Helpers;

class StringHelper
{
    /**
     * Limit the number of characters in a string without mbstring extension
     * This is a fallback for when mbstring is not available
     * 
     * @param string $value
     * @param int $limit
     * @param string $end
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
    
    /**
     * Limit the number of words in a string
     * 
     * @param string $value
     * @param int $words
     * @param string $end
     * @return string
     */
    public static function words($value, $words = 100, $end = '...')
    {
        $wordArray = explode(' ', $value);
        
        if (count($wordArray) <= $words) {
            return $value;
        }
        
        return implode(' ', array_slice($wordArray, 0, $words)) . $end;
    }
}
