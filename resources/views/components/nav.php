<nav class="top-header">     
    <a href="index.php"><div class="brand-logo">Streamify</div></a>

    <div class="search-container">
        <div class="search-box">
            <div class="search-icon">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            
            <form action="index.php" method="GET">
                <input type="text" name="search" class="search-input" placeholder="What do you want to play?" id="search">
            </form>
        </div>
    </div>

            <div class="header-actions">
                <div class="nav-links">
                    <a href="premium.php">Premium</a>
                    <a href="create.php">Create Album</a>
                </div>

                <div class="separator"></div>

                <button class="notification-btn">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span class="notif-dot"></span>
                </button>

                <a href="profile.php">
                    <img src="<?= src("avatars", $user['avatar']) ?>" alt="User Profile" class="profile-pic">
                </a>
            </div>
</nav>
        
<div class="main-wrapper">