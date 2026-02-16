<?php
require_once BASE_DIR . "resources/views/components/header.php"; 
require_once BASE_DIR . "resources/views/components/nav.php";
require_once BASE_DIR . "resources/views/components/aside.php";
?>

<main class="main-content">
    <div class="album-hero">
        <img src="<?= src('thumbnails', $album['image']) ?>" alt="Album Art" class="album-hero-img">
        <div class="album-details">
            <span class="album-type">Album</span>
            <h1 class="album-title"><?= htmlspecialchars($album['title']) ?></h1>
            <div class="album-meta">
                <img src="<?= src('avatars', $albumUser['avatar']) ?>" class="artist-avatar-mini" alt="albumUser">
                <span style="font-weight: 700;"><?= htmlspecialchars($albumUser['username']) ?></span>
                <span>• <?= $stats['count'] ?> songs, <?= $stats['duration'] ?></span>
            </div>
        </div>
    </div>

    <div class="content-padding">
        <?php foreach ($songs as $index => $song) : ?>
            <div class="track-row">
                <div class="col-num"><?= $index + 1 ?></div>
                <div class="col-title-flex">
                    <img src="<?= src('thumbnails', $album['image']) ?>" class="track-img" alt="Track Art">
                    <div>
                        <div class="track-name"><?= htmlspecialchars($song['title']) ?></div>
                        <div class="track-artist"><?= htmlspecialchars($albumUser['username']) ?></div>
                    </div>
                </div>
                <div class="col-album text-muted"><?= htmlspecialchars($album['title']) ?></div>
                <div class="col-duration text-muted"><?= $song['duration'] ?></div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($songs)) : ?>
            <p class="text-muted" style="padding: 20px 0;">This album has no tracks.</p>
        <?php endif; ?>
    </div>
               
<?php require_once BASE_DIR . "resources/views/components/footer.php" ?>