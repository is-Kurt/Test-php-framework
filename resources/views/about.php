<?php
require_once BASE_DIR . "resources/views/components/header.php"; 
require_once BASE_DIR . "resources/views/components/nav.php";
require_once BASE_DIR . "resources/views/components/aside.php" 
?>

<main class="main-content">
    
    <div class="about-hero">
        <h1 class="about-title">Music for Everyone.</h1>
        <p class="about-description">
            Streamify is unlocking the potential of human creativity—by giving a million creative artists the opportunity to live off their art and billions of fans the opportunity to enjoy and be inspired by it.
        </p>
    </div>

    <div class="content-padding">

        <div class="cards-grid" style="margin-bottom: 64px;">
            <div class="stat-item">
                <div class="stat-number">80M+</div>
                <div class="stat-label">Tracks</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">180+</div>
                <div class="stat-label">Markets</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">456M</div>
                <div class="stat-label">Listeners</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">4.0B</div>
                <div class="stat-label">Playlists</div>
            </div>
        </div>

        <h2 class="section-title">Our Culture</h2>
        <div class="cards-grid" style="margin-bottom: 64px;">
            
            <div class="album-card group">
                <div class="card-image-wrapper">
                    <img src="<?= src('thumbnails', 'img_placeholder.webp') ?>" alt="Innovation" class="card-image">
                </div>
                <h3 class="card-title">Innovation</h3>
                <p class="card-desc">We move fast and take risks to bring the best audio experience.</p>
            </div>

            <div class="album-card group">
                <div class="card-image-wrapper">
                    <img src="<?= src('thumbnails', 'img_placeholder.webp') ?>" alt="Collaboration" class="card-image">
                </div>
                <h3 class="card-title">Collaboration</h3>
                <p class="card-desc">We work better when we work together, across borders and teams.</p>
            </div>

            <div class="album-card group">
                <div class="card-image-wrapper">
                    <img src="<?= src('thumbnails', 'img_placeholder.webp') ?>" alt="Passion" class="card-image">
                </div>
                <h3 class="card-title">Passion</h3>
                <p class="card-desc">We truly love music and the creators who make it.</p>
            </div>
            
            <div class="album-card group">
                <div class="card-image-wrapper">
                    <img src="<?= src('thumbnails', 'img_placeholder.webp') ?>" alt="Sincerity" class="card-image">
                </div>
                <h3 class="card-title">Sincerity</h3>
                <p class="card-desc">We are transparent, honest, and dedicated to our users.</p>
            </div>

        </div>

        <h2 class="section-title">Where we are</h2>
        <div class="cards-grid">
            <div class="album-card group">
                <h3 class="card-title" style="font-size: 1.5rem;">Stockholm</h3>
                <p class="card-desc">Global Headquarters</p>
            </div>
            <div class="album-card group">
                <h3 class="card-title" style="font-size: 1.5rem;">Baguio City</h3>
                <p class="card-desc">Philippines Hub</p>
            </div>
            <div class="album-card group">
                <h3 class="card-title" style="font-size: 1.5rem;">Benguet</h3>
                <p class="card-desc">R&D Center</p>
            </div>
            <div class="album-card group">
                <h3 class="card-title" style="font-size: 1.5rem;">Philippines</h3>
                <p class="card-desc">APAC Hub</p>
            </div>
        </div>

    </div>

<?php require_once BASE_DIR . "resources/views/components/footer.php" ?>