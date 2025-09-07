<?php

namespace App\Helpers;

class UrlHelper
{
    public static function normalize(string $url): ?string
    {
        $url = trim($url);
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'http://' . $url;
        }
        return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }
}
