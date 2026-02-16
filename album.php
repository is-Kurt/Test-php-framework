<?php

require_once 'bootstrap.php';

$albumId = (int)$_GET['id'];

$album = $db->getAlbum($albumId);
$albumUser = $db->getUser($album['user_id']);
$songs = $db->getSongsByAlbumId($albumId);
$stats = getAlbumStats($songs);

view('album', [
    'user' => $user,
    'album' => $album,
    'albumUser' => $albumUser,
    'songs' => $songs,
    'stats' => $stats
]);