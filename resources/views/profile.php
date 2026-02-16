<?php
require_once BASE_DIR . "resources/views/components/header.php"; 
require_once BASE_DIR . "resources/views/components/nav.php";
require_once BASE_DIR . "resources/views/components/aside.php" 
?>

<main class="main-content">
    <div class="profile-header">
        <img src="<?= src("avatars", $user['avatar']) ?>" alt="<?= htmlspecialchars($user['username']) ?>" class="profile-avatar-large">
        <div class="profile-info">
            <span class="profile-type">Profile</span>
            <h1 class="profile-name"><?= htmlspecialchars($user['username']) ?></h1>
            <p class="profile-stats">
                <?= count($albums) ?> Public Albums • 
                <?= $totalSongs ?> Songs • 
                20 Followers
            </p>
        </div>
    </div>

    <div class="content-padding">
        <h2 class="section-title">Your Albums</h2>

        <div class="cards-grid">
            <?php foreach ($albums as $album) : ?>
                <div class="album-card group" style="position: relative;">
                    <div class="card-image-wrapper">
                        <div class="album-actions">
                            <!-- edit button -->
                            <a href="edit.php?id=<?= $album['id'] ?>" class="action-btn btn-edit" title="Edit Album">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <!-- delete button -->
                            <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this album?');" style="display:inline;">
                                <input type="hidden" name="album_id" value="<?= $album['id'] ?>">
                                <button type="submit" class="action-btn btn-delete" title="Delete Album">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>

                        <a href="album.php?id=<?= $album['id'] ?>">
                            <img src="<?= src('thumbnails', $album['image']) ?>" alt="Album Art" class="card-image">
                        </a>
                    </div>
                    
                    <a href="album.php?id=<?= $album['id'] ?>">
                        <h3 class="card-title truncate"><?= htmlspecialchars($album['title']) ?></h3>
                        <p class="card-desc">Album • <?= htmlspecialchars($user['username']) ?></p>
                    </a>
                </div>
            <?php endforeach; ?>

            <?php if (empty($albums)) : ?>
                <p class="text-muted" style="padding: 20px 0;">You have no albums.</p>
            <?php endif; ?>
        </div>
    </div>

<?php require_once BASE_DIR . "resources/views/components/footer.php" ?>