<?php

use App\Models\SiteContent;

if (! function_exists('site_content')) {
    /**
     * Retrieve a published site content value by key.
     * Returns the fallback if the key doesn't exist or is empty.
     */
    function site_content(string $key, ?string $fallback = null): ?string
    {
        $value = SiteContent::get($key, $fallback);
        return ($value !== null && $value !== '') ? $value : $fallback;
    }
}
