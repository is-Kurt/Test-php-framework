<?php
require_once BASE_DIR . "resources/views/components/header.php"; 
require_once BASE_DIR . "resources/views/components/nav.php";
require_once BASE_DIR . "resources/views/components/aside.php" 
?>

<main class="main-content">
    
    <div class="premium-hero">
        <h1 class="premium-title">Get Premium free for 1 month</h1>
        <p class="premium-subtitle">Just P119/month after. Cancel anytime.</p>
        <div class="premium-actions">
            <button class="btn-black-rounded">Get Started</button>
            <button class="btn-outline-rounded">View Plans</button>
        </div>
        <p class="premium-terms">Terms and conditions apply. 1 month free not available for users who have already tried Premium.</p>
    </div>

    <div class="content-padding">
        <h2 class="section-title">Pick your Premium</h2>
        
        <div class="plans-grid">
            
            <div class="plan-card">
                <div class="plan-header">
                    <span class="plan-tag">Prepaid</span>
                    <h3 class="plan-name">Mini</h3>
                    <div class="plan-price">P7 / day</div>
                    <div class="plan-accounts">1 account on mobile only</div>
                </div>
                <div class="plan-divider"></div>
                <ul class="plan-features">
                    <li><span class="check-icon">✓</span> Ad-free music on mobile</li>
                    <li><span class="check-icon">✓</span> Group Session</li>
                    <li><span class="check-icon">✓</span> Download 30 songs on 1 mobile device</li>
                </ul>
                <div style="flex:1"></div> <button class="plan-btn">Get Mini</button>
                <div class="plan-terms"><a href="#">Terms apply</a></div>
            </div>

            <div class="plan-card plan-card-highlight">
                <div class="plan-header">
                    <span class="plan-tag-highlight">Free for 1 Month</span>
                    <h3 class="plan-name">Individual</h3>
                    <div class="plan-price">P119 / month</div>
                    <div class="plan-accounts">1 account</div>
                </div>
                <div class="plan-divider"></div>
                <ul class="plan-features">
                    <li><span class="check-icon">✓</span> Ad-free music listening</li>
                    <li><span class="check-icon">✓</span> Group Session</li>
                    <li><span class="check-icon">✓</span> Download 10k songs/device on 5 devices</li>
                    <li><span class="check-icon">✓</span> 15 hours/month of listening time from our audiobook subs</li>
                </ul>
                <div style="flex:1"></div>
                <button class="plan-btn">Try free for 1 month</button>
                <div class="plan-terms"><a href="#">Terms apply</a></div>
            </div>

            <div class="plan-card">
                <div class="plan-header">
                    <span class="plan-tag">Premium</span>
                    <h3 class="plan-name">Family</h3>
                    <div class="plan-price">P179 / month</div>
                    <div class="plan-accounts">Up to 6 accounts</div>
                </div>
                <div class="plan-divider"></div>
                <ul class="plan-features">
                    <li><span class="check-icon">✓</span> For family who live together</li>
                    <li><span class="check-icon">✓</span> Block explicit music</li>
                    <li><span class="check-icon">✓</span> Ad-free music listening</li>
                    <li><span class="check-icon">✓</span> Group Session</li>
                    <li><span class="check-icon">✓</span> Download 10k songs/device on 5 devices</li>
                </ul>
                <div style="flex:1"></div>
                <button class="plan-btn">Get Family</button>
                <div class="plan-terms"><a href="#">Terms apply</a></div>
            </div>

            <div class="plan-card">
                <div class="plan-header">
                    <span class="plan-tag">Discount</span>
                    <h3 class="plan-name">Student</h3>
                    <div class="plan-price">P59 / month</div>
                    <div class="plan-accounts">1 account</div>
                </div>
                <div class="plan-divider"></div>
                <ul class="plan-features">
                    <li><span class="check-icon">✓</span> Discount for eligible students</li>
                    <li><span class="check-icon">✓</span> Ad-free music listening</li>
                    <li><span class="check-icon">✓</span> Group Session</li>
                    <li><span class="check-icon">✓</span> Download 10k songs/device on 5 devices</li>
                </ul>
                <div style="flex:1"></div>
                <button class="plan-btn">Get Student</button>
                <div class="plan-terms"><a href="#">Terms apply</a></div>
            </div>

        </div>
    </div>

<?php require_once BASE_DIR . "resources/views/components/footer.php" ?>