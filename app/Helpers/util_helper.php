<?php

if (!function_exists('parse_object')) {
    function parse_object($str) {
        $lines = explode("\n", $str);
        $data = [];
        foreach ($lines as $line) {
            if (strpos($line, ':') !== false) {
                [$key, $value] = explode(":", $line, 2);
                $key = strtolower(trim($key));
                $key = str_replace(" ", "-", $key);
                $data[$key] = trim($value);
            }
        }
        return $data;
    }
}