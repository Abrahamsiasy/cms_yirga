<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('pk'))
{
    /**
     * Safe array/object key fetch.
     * Returns $arr[$key] when it exists, otherwise $default.
     * Avoids "Trying to access array offset on value of type null"
     * and "Undefined array key" warnings on PHP 8+.
     *
     * @param  mixed  $arr
     * @param  string $key
     * @param  string $default
     * @return mixed
     */
    function pk($arr, $key, $default = '')
    {
        if (is_array($arr) && array_key_exists($key, $arr) && $arr[$key] !== null) {
            return $arr[$key];
        }
        if (is_object($arr) && isset($arr->{$key})) {
            return $arr->{$key};
        }
        return $default;
    }
}
