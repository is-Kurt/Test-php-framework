<?php 

require_once 'bootstrap.php';

$albumId = (int)$_GET['id'];
$album = $db->getAlbum($albumId);
$songs = $db->getSongsByAlbumId($albumId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = array_merge($_POST, $_FILES);

    if (isset($_POST['update_album'])) {
        $rules = [
            'album_title' => ['required'],
            'album_cover' => ['is_image']
        ];

        $messages = [
            'album_title.required' => 'Please provide a title for the album.',
            'album_cover.is_image' => 'Only JPG, PNG, and WEBP images are allowed for the cover.',
        ];

        $validator = Validator::validate($data, $rules, $messages);
        if (!$validator->isValid()) {
            view('edit', [
                'errors' => $validator->errors(),
                'user' => $user,
                'album' => $album,
                'songs' => $songs
            ]);
            exit;
        }

        $db->updateAlbum($albumId, $_POST['album_title'], $_FILES['album_cover'], $_POST['existing_album_cover']);

        header("Location: profile.php");
        exit;
    }

    if (isset($_FILES['new_songs'])) {
        $rules = [
            'new_songs' => ['required', 'is_audio'],
        ];

        $messages = [
            'new_songs.is_audio' => 'Only MP3, WAV, and OGG audio files are allowed.',
            'new_songs.required' => 'Please upload at least one song file.',
        ];

        $validator = Validator::validate($data, $rules, $messages);
        if (!$validator->isValid()) {
            view('edit', [
                'errors' => $validator->errors(),
                'user' => $user,
                'album' => $album,
                'songs' => $songs
            ]);
            exit;
        }

        $db->createSongs($albumId, $_FILES['new_songs']);

        header("Location: edit.php?id=$albumId");
        exit;
    }

    if (isset($_POST['delete_song_id'])) {
        $db->deleteSong($_POST['delete_song_id'], $_POST['delete_song_file_path']);
        
        header("Location: edit.php?id=$albumId");
        exit;
    }
}

view('edit', [
    'user' => $user,
    'album' => $album,
    'songs' => $songs
]);