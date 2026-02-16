<aside class="sidebar">
    <div class="library-panel">
        
        <div class="library-header">
            <div class="library-title">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M3 22a1 1 0 0 1-1-1V3a1 1 0 0 1 2 0v18a1 1 0 0 1-1 1ZM15.5 2.134A1 1 0 0 0 14 3v18a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V6.464a1 1 0 0 0-.5-.866l-6-3.464ZM9 2a1 1 0 0 0-1 1v18a1 1 0 1 0 2 0V3a1 1 0 0 0-1-1Z"/></svg>
                    Your Library
                </div>
                <button class="pill-btn" style="padding: 4px;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </button>
            </div>
            
            <div class="library-tags">
                <a href="index.php" class="pill-btn" style="background-color: var(--text-main); color: var(--bg-black); display: inline-block; text-align: center;">All</a>
                <a href="index.php" class="pill-btn" style="display: inline-block; text-align: center;">Playlists</a>
                <a href="index.php" class="pill-btn" style="display: inline-block; text-align: center;">Artists</a>
            </div>
        </div>

        <div class="library-list-container">
            
            <div class="list-filters">
                <button><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></button>
                <button style="display: flex; align-items: center; gap: 4px;">Recents <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 15l-5-5h10l-5 5z"/></svg></button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                
                <div class="list-item group">
                    <img src="<?= src('thumbnails', 'img_placeholder.webp') ?>" class="item-thumb" alt="Liked Songs">
                    
                    <div class="item-info">
                        <h4 class="item-title truncate">Liked Songs</h4>
                        <div class="item-subtitle">
                            <span style="color: #22c55e; font-size: 12px;">📌</span>
                            <span class="truncate">Playlist • 432 songs</span>
                        </div>
                    </div>
                </div>

                <?php for ($i = 0; $i < 5; $i++) : ?>
                    <div class="list-item group">
                        <img src=<?= src('thumbnails', 'img_placeholder.webp') ?> class="item-thumb" alt="Thumbnail">
                        <div class="item-info">
                            <h4 class="item-title truncate">Late Night Code</h4>
                            <p class="item-subtitle truncate">Playlist • Kurt</p>
                        </div>
                    </div>
                <?php endfor ?>

            </div>
        </div>
    </div>
</aside>