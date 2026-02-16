<?php
require_once BASE_DIR . "resources/views/components/header.php"; 
require_once BASE_DIR . "resources/views/components/nav.php";
require_once BASE_DIR . "resources/views/components/aside.php" 
?>

<main class="main-content">
    <div class="content-padding">
        <h2 class="section-title">Edit Album: <?= htmlspecialchars($album['title']) ?></h2>

        <?php if (!empty($errors)): ?>
            <div class="error-box" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 10px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #ef4444;">
                <?php foreach ($errors as $fieldErrors): ?>
                    <?php foreach ($fieldErrors as $error): ?>
                        <p style="padding: 2px;"><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="info-card">
            <input type="hidden" name="existing_album_cover" value="<?= $album['image'] ?>">
            
            <div class="form-group">
                <label class="form-label">Album Title</label>
                <input type="text" name="album_title" class="form-input" value="<?= htmlspecialchars($album['title']) ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Update Cover (Optional)</label>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <img src="<?= src('thumbnails', $album['image']) ?>" style="width: 80px; height: 80px; border-radius: 4px; object-fit: cover;">
                    <input type="file" name="album_cover" accept="image/*" class="form-input">
                </div>
            </div>

            <button type="submit" name="update_album" class="btn-send">Save Changes</button>
        </form>

        <h3 class="section-title" style="margin-top: 40px;">Add More Songs</h3>
        <form action="" method="POST" enctype="multipart/form-data" class="info-card" style="margin-bottom: 30px;">
            <div class="form-group">
                <label class="form-label">Select Audio Files</label>
                <input type="file" name="new_songs[]" accept="audio/*" multiple class="form-input">
            </div>
            <button type="submit" class="btn-send" style="background: var(--accent-blue); margin-top: 15px;">Upload Tracks</button>
        </form>

        <h3 class="section-title">Manage Existing Songs</h3>
        <div class="track-list-header">
            <div class="col-num">#</div>
            <div class="col-title">Title</div>
            <div class="col-duration">Duration</div>
            <div class="col-num">Action</div>
        </div>

        <?php foreach ($songs as $index => $song) : ?>
            <div class="track-row">
                <div class="col-num"><?= $index + 1 ?></div>
                <div class="col-title"><?= htmlspecialchars($song['title']) ?></div>
                <div class="col-duration"><?= $song['duration'] ?></div>
                <div class="col-num">
                    <form method="POST" onsubmit="return confirm('Delete this song?');">
                        <input type="hidden" name="delete_song_id" value="<?= $song['id'] ?>">
                        <input type="hidden" name="delete_song_file_path" value="<?= $song['file_path'] ?>">
                        <button type="submit" style="color: #ef4444; background: none; border: none; cursor: pointer;">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php require_once BASE_DIR . "resources/views/components/footer.php" ?>