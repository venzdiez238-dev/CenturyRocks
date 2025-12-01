<?php
// Add strict no-cache headers
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

session_start();
require 'dbcon.php';

// Check for logout message in URL
$logout_message = "";
if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $logout_message = isset($_GET['message']) ? urldecode($_GET['message']) : "Account successfully logged out!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Century Rocks Restaurant | Home</title>
<!-- Strict no-cache meta tags -->
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* ======================================================
   GLOBAL STYLES - ICHIBAN RAMEN THEME
====================================================== */
:root {
  --primary-gold: #d4af37;
  --dark-red: #8b0000;
  --deep-brown: #2b1b09;
  --light-cream: #f5f5dc;
  --dark-bg: #0a0a0a;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: var(--dark-bg);
  color: var(--light-cream);
  overflow-x: hidden;
  line-height: 1.6;
}

.fade-page { opacity: 0; transition: opacity 1s ease-in-out; }
.fade-in { opacity: 1; }
.fade-out { opacity: 0; }

/* ======================================================
   NAVBAR SECTION - MODERN DESIGN
====================================================== */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  padding: 1.5rem 5%;   
  display: flex;  
  justify-content: space-between;
  align-items: center;

}

.navbar-logo {
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--primary-gold);
  text-transform: uppercase;
  letter-spacing: 2px;
}

.navbar-links {
  display: flex;
  gap: 2rem;
  align-items: center;
}

.navbar-links a {
  color: var(--light-cream);
  text-decoration: none;
  font-weight: 500;
  font-size: 1rem;
  padding: 0.5rem 1rem;
  border-radius: 25px;
  transition: all 0.3s ease;
  position: relative;
}

.navbar-links a:hover,
.navbar-links a.active {
  color: var(--primary-gold);
  background: rgba(212, 175, 55, 0.1);
}

.navbar-links a::after {
  content: '';
  position: absolute;
  bottom: -5px;
  left: 50%;
  width: 0;
  height: 2px;
  background: var(--primary-gold);
  transition: all 0.3s ease;
  transform: translateX(-50%);
}

.navbar-links a:hover::after,
.navbar-links a.active::after {
  width: 80%;
}

.menu-toggle {
  display: none;
  font-size: 1.5rem;
  color: var(--primary-gold);
  cursor: pointer;
  background: none;
  border: none;
}

/* ======================================================
   HERO SECTION - ICHIBAN STYLE
====================================================== */
.hero {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
              url('../Assets/OIP.jpeg') center/cover no-repeat;
  padding: 0 5%;
  margin-top: 80px;
}

.hero-content {
  text-align: center;
  max-width: 800px;
  padding: 2rem;
}

.hero-tagline {
  font-size: 1.2rem;
  color: var(--primary-gold);
  text-transform: uppercase;
  letter-spacing: 3px;
  margin-bottom: 1rem;
  font-weight: 300;
}

.hero-title {
  font-size: 4rem;
  font-weight: 700;
  color: white;
  margin-bottom: 1.5rem;
  line-height: 1.1;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.hero-subtitle {
  font-size: 1.3rem;
  color: var(--light-cream);
  margin-bottom: 2.5rem;
  font-weight: 300;
  letter-spacing: 1px;
}

.cta-button {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  background: var(--primary-gold);
  color: var(--dark-bg);
  text-decoration: none;
  padding: 1rem 2.5rem;
  border-radius: 50px;
  font-weight: 600;
  font-size: 1.1rem;
  transition: all 0.3s ease;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.cta-button:hover {
  background: #e5c158;
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
}

/* ======================================================
   FEATURES SECTION
====================================================== */
.features {
  padding: 5rem 5%;
  background: var(--deep-brown);
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.feature-card {
  background: rgba(255, 255, 255, 0.05);
  padding: 2.5rem;
  border-radius: 15px;
  text-align: center;
  border: 1px solid rgba(212, 175, 55, 0.2);
  transition: transform 0.3s ease;
}

.feature-card:hover {
  transform: translateY(-10px);
  border-color: var(--primary-gold);
}

.feature-icon {
  font-size: 3rem;
  color: var(--primary-gold);
  margin-bottom: 1rem;
}

.feature-title {
  font-size: 1.5rem;
  color: var(--primary-gold);
  margin-bottom: 1rem;
  font-weight: 600;
}

.feature-description {
  color: var(--light-cream);
  font-size: 1rem;
  line-height: 1.6;
}

/* ======================================================
   TESTIMONIALS SECTION
====================================================== */
.testimonials {
  padding: 5rem 5%;
  background: var(--dark-bg);
  text-align: center;
}

.section-title {
  font-size: 2.5rem;
  color: var(--primary-gold);
  margin-bottom: 3rem;
  font-weight: 600;
}

.testimonial-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.testimonial-card {
  background: rgba(255, 255, 255, 0.05);
  padding: 2rem;
  border-radius: 15px;
  border: 1px solid rgba(212, 175, 55, 0.2);
  text-align: left;
}

.testimonial-header {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1rem;
}

.testimonial-avatar {
  width: 50px;
  height: 50px;
  background: var(--primary-gold);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  color: var(--dark-bg);
}

.testimonial-author {
  font-weight: 600;
  color: var(--primary-gold);
}

.testimonial-rating {
  color: var(--primary-gold);
  font-size: 1.2rem;
  margin: 0.5rem 0;
}

.testimonial-text {
  color: var(--light-cream);
  font-style: italic;
  line-height: 1.6;
}

/* ======================================================
   CTA SECTION
====================================================== */
.cta-section {
  padding: 5rem 5%;
  background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), 
              url('../Assets/index.jpg') center/cover no-repeat;
  text-align: center;
}

.cta-content {
  max-width: 600px;
  margin: 0 auto;
}

.cta-title {
  font-size: 2.5rem;
  color: var(--primary-gold);
  margin-bottom: 1rem;
  font-weight: 600;
}

.cta-description {
  font-size: 1.2rem;
  color: var(--light-cream);
  margin-bottom: 2rem;
}

/* ======================================================
   FOOTER
====================================================== */
.footer {
  background: var(--deep-brown);
  padding: 3rem 5%;
  text-align: center;
  border-top: 2px solid var(--primary-gold);
}

.footer-content {
  max-width: 1200px;
  margin: 0 auto;
}

.footer-logo {
  font-size: 2rem;
  color: var(--primary-gold);
  font-weight: 700;
  margin-bottom: 1rem;
}

.footer-tagline {
  color: var(--light-cream);
  margin-bottom: 2rem;
  font-size: 1.1rem;
}

.footer-links {
  display: flex;
  justify-content: center;
  gap: 2rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.footer-links a {
  color: var(--light-cream);
  text-decoration: none;
  transition: color 0.3s ease;
}

.footer-links a:hover {
  color: var(--primary-gold);
}

.copyright {
  color: var(--light-cream);
  opacity: 0.7;
  font-size: 0.9rem;
}

/* ======================================================
   POPUP NOTIFICATION
====================================================== */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    z-index: 10000;
    display: flex;
    justify-content: center;
    align-items: center;
}

.popup-content {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    padding: 40px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    border: 4px solid #1e7e34;
    min-width: 350px;
    animation: popIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.popup-content.fade-out {
    animation: popOut 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes popIn {
    from {
        transform: scale(0.7) translate(-50%, -50%);
        opacity: 0;
    }
    to {
        transform: scale(1) translate(-50%, -50%);
        opacity: 1;
    }
}

@keyframes popOut {
    from {
        transform: scale(1) translate(-50%, -50%);
        opacity: 1;
    }
    to {
        transform: scale(0.7) translate(-50%, -50%);
        opacity: 0;
    }
}

.popup-icon {
    font-size: 60px;
    margin-bottom: 20px;
}

.popup-title {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 10px;
}

.popup-message {
    font-size: 18px;
    margin-bottom: 25px;
}

.popup-button {
    background: white;
    color: #28a745;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 16px;
}

.popup-button:hover {
    background: #f8f9fa;
    transform: translateY(-2px);
}

/* ======================================================
   RESPONSIVE STYLES
====================================================== */
@media (max-width: 768px) {
  .navbar-links {
    position: fixed;
    top: 80px;
    left: -100%;
    flex-direction: column;
    background: rgba(10, 10, 10, 0.98);
    width: 100%;
    padding: 2rem;
    gap: 1rem;
    transition: left 0.3s ease;
    backdrop-filter: blur(10px);
  }

  .navbar-links.active {
    left: 0;
  }

  .menu-toggle {
    display: block;
  }

  .hero-title {
    font-size: 2.5rem;
  }

  .hero-subtitle {
    font-size: 1.1rem;
  }

  .section-title {
    font-size: 2rem;
  }

  .features-grid,
  .testimonial-grid {
    grid-template-columns: 1fr;
  }

  .popup-content {
    min-width: 280px;
    padding: 30px 20px;
    margin: 20px;
  }
}

@media (max-width: 480px) {
  .hero-title {
    font-size: 2rem;
  }

  .cta-button {
    padding: 0.8rem 2rem;
    font-size: 1rem;
  }

  .feature-card,
  .testimonial-card {
    padding: 1.5rem;
  }
}
</style>
</head>
<body class="fade-page">

<!-- Popup Notification -->
<?php if (!empty($logout_message)): ?>
<div class="popup-overlay" id="popupOverlay">
    <div class="popup-content" id="popupContent">
        <div class="popup-icon">✅</div>
        <div class="popup-title">Success!</div>
        <div class="popup-message"><?php echo htmlspecialchars($logout_message); ?></div>
        <button class="popup-button" onclick="closePopupAndClearURL()">OK</button>
    </div>
</div>

<script>
function closePopupAndClearURL() {
    const popup = document.getElementById('popupContent');
    const overlay = document.getElementById('popupOverlay');
    
    if (popup) {
        popup.classList.add('fade-out');
    }
    
    setTimeout(() => {
        if (overlay && overlay.parentNode) {
            overlay.parentNode.removeChild(overlay);
        }
        // Clear the URL parameters
        if (window.history.replaceState) {
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    }, 500);
}

// Auto close after 4 seconds
setTimeout(() => {
    closePopupAndClearURL();
}, 4000);

// Close when clicking outside popup
document.getElementById('popupOverlay').addEventListener('click', function(e) {
    if (e.target === this) {
        closePopupAndClearURL();
    }
});
</script>
<?php endif; ?>

<!-- ======================================================
     NAVBAR
====================================================== -->
<header class="navbar">
  <div class="navbar-logo">Century Rocks</div>
  <nav class="navbar-links" id="navbarLinks">
    <a href="home.php" class="active">Home</a>
    <a href="#features">Features</a>
    <a href="#testimonials">Testimonials</a>
    <a href="index.php">Login</a>
  </nav>
  <button class="menu-toggle" id="menuToggle">
    <i class="fas fa-bars"></i>
  </button>
</header>

<!-- ======================================================
     HERO SECTION
====================================================== -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-tagline">Tip, Slurp & Savor our Food!</div>
    <h1 class="hero-title">A Heritage of Flavor</h1>
    <p class="hero-subtitle">
      From our humble beginnings in Sibonga Cebu City to your table today — Century Rocks Restaurant celebrates tradition, family, and unforgettable taste.
    </p>
    <a href="#features" class="cta-button">
      Explore Us! <i class="fas fa-arrow-right"></i>
    </a>
  </div>
</section>

<!-- ======================================================
     FEATURES SECTION
====================================================== -->
<section id="features" class="features">
  <div class="features-grid">
    <div class="feature-card">
      <div class="feature-icon">
        <i class="fas fa-utensils"></i>
      </div>
      <h3 class="feature-title">Authentic Recipes</h3>
      <p class="feature-description">
        Generations-old recipes passed down through time, preserving the authentic 
        flavors that made us famous.
      </p>
    </div>
    
    <div class="feature-card">
      <div class="feature-icon">
        <i class="fas fa-seedling"></i>
      </div>
      <h3 class="feature-title">Fresh Ingredients</h3>
      <p class="feature-description">
        Locally sourced, farm-fresh ingredients ensuring every bite is bursting 
        with flavor and nutrition.
      </p>
    </div>
    
    <div class="feature-card">
      <div class="feature-icon">
        <i class="fas fa-heart"></i>
      </div>
      <h3 class="feature-title">Made with Love</h3>
      <p class="feature-description">
        Every dish is prepared with the same care and passion that started our 
        journey decades ago.
      </p>
    </div>
  </div>
</section>

<!-- ======================================================
     TESTIMONIALS SECTION
====================================================== -->
<section id="testimonials" class="testimonials">
  <h2 class="section-title">Happy Eating !</h2>
  <div class="testimonial-grid">
    <div class="testimonial-card">
      <div class="testimonial-header">
        <div class="testimonial-avatar">TS</div>
        <div>
          <div class="testimonial-author">Local Customers!</div>
          <div class="testimonial-meta"> Take-Out! </div>
        </div>
      </div>
      <div class="testimonial-rating">★★★★★</div>
      <p class="testimonial-text">
        "An unforgettable dining experience that takes you on a journey through 
        authentic flavors and culinary excellence."
      </p>
    </div>
    
    <div class="testimonial-card">
      <div class="testimonial-header">
        <div class="testimonial-avatar">TK</div>
        <div>
          <div class="testimonial-author">Tourist Visitor </div>
          <div class="testimonial-meta">Dine-in   </div>
        </div>
      </div>
      <div class="testimonial-rating">★★★★★</div>
      <p class="testimonial-text">
         The perfect blend of 
        tradition and innovation in every bite."
      </p>
    </div>
  </div>
</section>

<!-- ======================================================
     CTA SECTION
====================================================== -->
<section class="cta-section">
  <div class="cta-content">
    <h2 class="cta-title">Ready to Experience Authenticity?</h2>
    <p class="cta-description">
      Join us at Century Rocks Restaurant and discover why generations of 
      customers keep coming back for more.
    </p>
    <a href="index.php" class="cta-button">
      Dine in to Sibonga Century Rocks Restaurant! <i class=""></i>
    </a>
  </div>
</section>

<!-- ======================================================
     FOOTER
====================================================== -->
<footer class="footer">
  <div class="footer-content">
    <div class="footer-logo">Century Rocks</div>
    <p class="footer-tagline">
      Preserving tradition, one delicious meal at a time.
      <br>
       <br> Owned by Gina Patalinghug
    </p>
    <div class="footer-links">
      <a href="home.php">Home</a>
      <a href="#features">Our Story</a>
      <a href="#testimonials">Reviews</a>
      <a href="index.php">Login</a>
    </div>
    <div class="copyright">
      &copy; 2025 Century Rocks Restaurant. All rights reserved.
      
    </div>
  </div>
</footer>

<!-- ======================================================
     PAGE TRANSITION SCRIPT
====================================================== -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.add("fade-in");
});

const menuToggle = document.getElementById('menuToggle');
const navbarLinks = document.getElementById('navbarLinks');
menuToggle.addEventListener('click', () => navbarLinks.classList.toggle('active'));

document.querySelectorAll("a[href]").forEach(link => {
  const sameHost = link.hostname === window.location.hostname;
  if (sameHost && !link.href.includes('#')) {
    link.addEventListener("click", e => {
      e.preventDefault();
      const target = link.href;
      document.body.classList.remove("fade-in");
      document.body.classList.add("fade-out");
      setTimeout(() => { window.location.href = target; }, 800);
    });
  }
});

// PREVENT BACK BUTTON COMPLETELY
window.history.pushState(null, null, window.location.href);
window.onpopstate = function() {
    window.history.go(1);
};

// Force reload if page was cached
window.onpageshow = function(event) {
    if (event.persisted) {
        window.location.reload();
    }
};

// Clear URL after page loads (remove logout parameters)
if (window.history.replaceState && window.location.search.includes('logout')) {
    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>

</body>
</html>