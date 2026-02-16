<?php

require_once 'bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['album_id'])) {
    $db->deleteAlbum($_POST['album_id']);
}

$albums = $db->getUserAlbums($userId);

$totalSongs = 0;
foreach ($albums as $album) {
    $songs = $db->getSongsByAlbumId($album['id']);
    $total = count($songs);

    $totalSongs += $total;
}

view('profile', [
    'user' => $user,
    'albums' => $albums,
    'totalSongs' => $totalSongs
]);