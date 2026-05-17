<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('env_or'))
{
	/**
	 * getenv with empty-string ignored; falls back to $default.
	 * Configure real values in server env or .env loaded by your runtime.
	 */
	function env_or($key, $default = '')
	{
		$v = getenv($key);
		if ($v !== false && $v !== '') {
			return $v;
		}
		return $default;
	}
}
