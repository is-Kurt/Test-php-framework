<?php

require_once 'bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = array_merge($_POST, $_FILES);

    $rules =  [
        'songs'       => ['required', 'is_audio'],
        'album_cover' => ['required', 'is_image'],
        'album_title' => ['required'] 
    ];

    $messages = [
        'songs.required' => 'Please upload at least one song file.',
        'songs.is_audio' => 'Only MP3, WAV, and OGG audio files are allowed.',
        'album_cover.required' => 'Please upload a cover image for the album.',
        'album_cover.is_image' => 'Only JPG, PNG, and WEBP images are allowed for the cover.',
        'album_title.required' => 'Please provide a title for the album.'
    ];

    $validator = Validator::validate($data, $rules, $messages);
    if (! $validator->isValid()) {
        view('create', [
            'errors' => $validator->errors(),
            'user' => $user
        ]);
        exit;
    }

    $db->createAlbum( $userId, $_POST['album_title'], $_FILES['album_cover'], $_FILES['songs']);

    header('Location: profile.php');
    exit;
}

view('create', [
    'user' => $user
]);