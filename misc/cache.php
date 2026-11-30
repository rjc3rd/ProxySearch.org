<?php
    // Result cache. It uses APCu (PHP's memory cache) when the server has it
    // and does nothing otherwise.

    function has_cached_results($url) {
        if (function_exists("apcu_exists"))
            return apcu_exists("cached:$url");

        return false;
    }

    function store_cached_results($url, $results, $ttl = 0) {
        if (function_exists("apcu_store") && !empty($results) && $ttl >= 0)
            return apcu_store("cached:$url", $results, $ttl);
    }

    function fetch_cached_results($url) {
        if (function_exists("apcu_fetch"))
            return apcu_fetch("cached:$url");

        return array();
    }
?>
