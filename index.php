<?php

require_once 'bootstrap.php';

$searchTerm = isset($_GET['search']) ? $_GET['search'] : "";

$albums = $db->getSearchedAlbums($searchTerm);

view('index', [
    'albums' => $albums,
    'user' => $user
]);