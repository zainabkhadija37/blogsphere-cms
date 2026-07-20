<?php

if (!function_exists('getYoutubeVideoId')) {
    function getYoutubeVideoId($url)
    {
        $videoId = '';
        parse_str(parse_url($url, PHP_URL_QUERY), $queryParams);
        
        if (isset($queryParams['v'])) {
            $videoId = $queryParams['v'];
        }
        
        return $videoId;
    }
}
