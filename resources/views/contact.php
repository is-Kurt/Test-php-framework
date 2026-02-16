<?php
require_once BASE_DIR . "resources/views/components/header.php"; 
require_once BASE_DIR . "resources/views/components/nav.php";
require_once BASE_DIR . "resources/views/components/aside.php" 
?>

<main class="main-content">
    
    <div class="contact-hero">
        <h1 class="contact-title">Get in touch</h1>
        <p class="contact-subtitle">
            Have a question about your account? Want to report a bug? Or just want to say hi? We'd love to hear from you.
        </p>
    </div>

    <div class="content-padding">
        <div class="contact-layout">
            
            <div class="contact-form-container">
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" class="form-input" placeholder="Your name">
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" class="form-input" placeholder="name@example.com">
                    </div>

                    <div class="form-group">
                        <label for="category" class="form-label">What can we help you with?</label>
                        <select id="category" class="form-select">
                            <option value="account">Account & Login</option>
                            <option value="billing">Billing & Premium</option>
                            <option value="artist">Artist & Creator Tools</option>
                            <option value="other">Something else</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">Message</label>
                        <textarea id="message" class="form-textarea" placeholder="Tell us more..."></textarea>
                    </div>

                    <button type="submit" class="btn-send">Send Message</button>
                </form>
            </div>

            <div class="contact-info">
                <div class="info-card">
                    <div class="info-item">
                        <div class="info-label">Customer Support</div>
                        <div class="info-content">
                            <a href="#" class="info-link">Visit Help Center</a>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Email Us</div>
                        <div class="info-content">support@streamify.com</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">HQ Address</div>
                        <div class="info-content">
                            Mäster Samuelsgatan 56<br>
                            111 21 Stockholm<br>
                            Sweden
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">For Press</div>
                        <div class="info-content">
                            <a href="#" class="info-link">press@streamify.com</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
               
<?php require_once BASE_DIR . "resources/views/components/footer.php" ?>