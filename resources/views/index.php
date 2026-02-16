<?php
require_once BASE_DIR . "resources/views/components/header.php"; 
require_once BASE_DIR . "resources/views/components/nav.php";
require_once BASE_DIR . "resources/views/components/aside.php";
?>

<main class="main-content">
    <nav class="sticky-nav">
        <a href="index.php" class="tab-btn active">All</a>
        <a href="index.php" class="tab-btn inactive">Songs</a>
        <a href="index.php" class="tab-btn inactive">Albums</a>
    </nav>

    <div class="content-padding">

        <h2 class="section-title">All</h2>

        <div class="cards-grid">

        <?php if (count($albums) > 0) : ?>
            <?php foreach ($albums as $album) : ?>

                <a href="album.php?id=<?= $album['id'] ?>" class="album-card group">
                    <div class="card-image-wrapper">
                        
                        <img src="<?= src('thumbnails', $album['image']) ?>" alt="Album Art" class="card-image">
                    </div>
                    <h3 class="card-title truncate"><?= $album['title'] ?></h3>
                </a>
            <?php endforeach; ?>
        <?php else : ?>
            <p>No albums found.</p>
        <?php endif; ?>

    </div>

<?php require_once BASE_DIR . "resources/views/components/footer.php" ?>