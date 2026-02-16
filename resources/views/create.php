<?php
require_once BASE_DIR . "resources/views/components/header.php"; 
require_once BASE_DIR . "resources/views/components/nav.php";
require_once BASE_DIR . "resources/views/components/aside.php" 
?>

<main class="main-content">
    <div class="content-padding">
        <h2 class="section-title">Upload New Album</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-box" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 10px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #ef4444;">
                <?php foreach ($errors as $fieldErrors): ?>
                    <?php foreach ($fieldErrors as $error): ?>
                        <p style="padding: 2px;"><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form action="create.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label">Album Title</label>
                <input type="text" name="album_title" class="form-input">
            </div>

            <div class="form-group" style="margin-top:20px;">
                <label class="form-label">Cover Art</label>
                <input type="file" name="album_cover" accept="image/*" class="form-input">
            </div>

            <div class="form-group" style="margin-top:20px;">
                <label class="form-label">Select Song Files (MP3/WAV)</label>
                <input type="file" name="songs[]" accept="audio/*" multiple class="form-input">
            </div>

            <button type="submit" class="btn-send" style="margin-top:30px;">Save Album</button>
        </form>
    </div>

<?php require_once BASE_DIR . "resources/views/components/footer.php" ?>