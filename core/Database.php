<?php

class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "music_db";
    public $conn;

    private $albums = "2300073_albums";
    private $songs = "2300073_songs";
    private $users = "2300073_users";

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function getSearchedAlbums($searchTerm) {         
        if ($searchTerm != "") {
            $search = $this->conn->real_escape_string($searchTerm);

            $sql = "SELECT a.*, u.username 
                    FROM {$this->albums} a 
                    JOIN {$this->users} u ON a.user_id = u.id 
                    WHERE a.title LIKE '%$search%' OR u.username LIKE '%$search%'";
        } else {
            $sql = "SELECT a.*, u.username 
                    FROM {$this->albums} a 
                    JOIN {$this->users} u ON a.user_id = u.id";
        }

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAlbum($albumId) {
        $id = (int)$albumId;

        $sql = "SELECT *
                FROM {$this->albums}
                WHERE id = $id";
        
        $albumQuery = $this->conn->query($sql);
        return $albumQuery->fetch_assoc();
    }

    public function getUser($userId) {
        $id = (int)$userId;

        $sql = "SELECT * 
                FROM {$this->users} 
                WHERE id = $id";

        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    public function getUserAlbums($userId) {
        $id = (int)$userId;

        $sql = "SELECT *
                FROM {$this->albums}
                WHERE user_id = $id";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getSongsByAlbumId($albumId) {
        $id = (int)$albumId;
        $sql = "SELECT * FROM {$this->songs} WHERE album_id = $id";
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllAvailableSongs() {
        $sql = "SELECT * FROM {$this->songs} WHERE id IN (SELECT MIN(id) FROM {$this->songs} GROUP BY title)";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function createAlbum($userId, $title, $albumCover, $albumSongs) {
        $imagePath = time() . '_' . $albumCover['name'];
        move_uploaded_file($albumCover['tmp_name'], src('thumbnails', $imagePath));

        $stmt = $this->conn->prepare("INSERT INTO {$this->albums} (title, image, user_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $imagePath, $userId);

        if (! $stmt->execute()) return false;
        $this->createSongs($stmt->insert_id, $albumSongs);

        return true;
    }

    public function createSongs($albumId, $songs) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->songs} (album_id, title, duration, file_path) VALUES (?, ?, ?, ?)");

        for ($i = 0; $i < count($songs['name']); $i++) {
            $songName = pathinfo($songs['name'][$i], PATHINFO_FILENAME);
            $songDuration = '3:30';
            $filePath = time() . '_' . $songs['name'][$i];

            move_uploaded_file($songs['tmp_name'][$i], src('songs', $filePath));
            $stmt->bind_param("isss", $albumId, $songName, $songDuration, $filePath);

            if (! $stmt->execute()) return false;
        }

        return true;
    }

    public function updateAlbum($albumId, $title, $albumCover, $existingAlbumCover) {
        if (empty($albumCover['name'])) {
            $imagePath = $existingAlbumCover;
        }  else {
            $imagePath = time() . '_' . $albumCover['name'];
            move_uploaded_file($albumCover['tmp_name'], src('thumbnails', $imagePath));

            if ($existingAlbumCover !== 'img_placeholder.webp' && file_exists(src('thumbnails', $existingAlbumCover))) {
                unlink(src('thumbnails', $existingAlbumCover));
            }
        }

        $stmt = $this->conn->prepare("UPDATE {$this->albums} SET title = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssi", $title, $imagePath, $albumId);
     
        return $stmt->execute();
    }

    public function deleteAlbum($id) {
        $id = (int)$id;

        $albumImage = $this->conn->query("SELECT image FROM {$this->albums} WHERE id = $id")->fetch_assoc();
        
        $songs = $this->conn->query("SELECT file_path FROM {$this->songs} WHERE album_id = $id")->fetch_all(MYSQLI_ASSOC);

        foreach ($songs as $song) {
            $filePath = src('songs', $song['file_path']);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        if ($albumImage && $albumImage['image'] !== 'img_placeholder.webp') {
            $filePath = src('thumbnails', $albumImage['image']);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $sql = "DELETE FROM {$this->albums} WHERE id = $id";
        return $this->conn->query($sql);
    }

    public function deleteSong($songId, $filePath) {
        $songId = (int)$songId;
        
        if (file_exists(src('songs', $filePath)))
            unlink(src('songs', $filePath));

        return $this->conn->query("DELETE FROM {$this->songs} WHERE id = $songId");
    }
}