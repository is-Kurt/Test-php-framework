<?php

function dd($value) {
    echo "<pre>";
    var_dump($value);
    echo "</pre>";

    die();
}

function src($value, $data) {
    return "storage/$value/$data";
}

function getAlbumStats($songs) {
    $totalSeconds = 0;
    $count = count($songs);

    foreach ($songs as $song) {
        $parts = explode(':', $song['duration']);
        if(count($parts) == 2) {
            $totalSeconds += ($parts[0] * 60) + $parts[1];
        }
    }

    $minutes = floor($totalSeconds / 60);
    return [
        'count' => $count,
        'duration' => $minutes . " min"
    ];
}

function view($path, $attributes = []) {
    extract($attributes);
    require BASE_DIR . "resources/views/" . $path . ".php";
}