<?php
require_once __DIR__ . '/init.php';
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/views/dashboard.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metropolitan College - Home</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>


<nav class="navbar">
    <div class="container">
        <div class="nav-brand">
            <h1 class="logo-icon">
                 <img src="./pictures/graduation-cap.svg" alt="Graduation Cap Icon"> 
                 Metropolitan College</h1>
        </div>


        <div class="nav-links" id="navLinks">
            <a href="#home" class="nav-link active">Home</a>
            <a href="#about" class="nav-link">About</a>
            <a href="#campus" class="nav-link">Campus</a>
            <a href="views/login.php" class="btn btn-primary">Login</a>
            <a href="views/register.php" class="btn btn-secondary">Register</a>
        </div>
  <button class="theme-toggle-navbar" id="themeToggle" aria-label="Toggle theme">
            <img src="./pictures/sun.svg" alt="Light mode" class="sun-icon">
            <img src="./pictures/moon.svg" alt="Dark mode" class="moon-icon">
        </button>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>




<section id="home" class="hero">
    <div class="container">
        <div class="hero-content fade-in">
            <h1 class="hero-title">Welcome to Metropolitan College</h1>
            <p class="hero-subtitle">Leading Education in Greece Since 1982</p>
            <div class="hero-buttons">
                <a href="views/register.php" class="btn btn-large btn-primary">Join Us Today</a>
                <a href="#about" class="btn btn-large btn-secondary">Learn More</a>
            </div>
        </div>
    </div>
</section>


<section id="about" class="section">
    <div class="container">
        <h2 class="section-title fade-in">About Metropolitan College</h2>
        <div class="grid">
            <div class="card card-3d fade-in">
                <div class="card-icon">
                <img src="./pictures/graduation-cap.svg" alt="Academic Excellence Icon">
                </div>
                <h3>Academic Excellence</h3>
                <p>The largest UK Transnational Education provider in Greece, collaborating with distinguished British universities to offer over 70 programs at bachelor, master, and doctorate levels.</p>
            </div>
            <div class="card card-3d fade-in">
                <div class="card-icon">
                      <img src="./pictures/globe.svg" alt="International Recognition Icon">
                </div>
                <h3>International Recognition</h3>
                <p>The only college in Greece that is a member of the Compostela Group of Universities, with partnerships spanning over 60 universities worldwide.</p>
            </div>
            <div class="card card-3d fade-in">
                <div class="card-icon">
                     <img src="./pictures/bulb.svg" alt="Innovation Hub Icon">
                </div>
                <h3>Innovation Hub</h3>
                <p>State-of-the-art facilities with purpose-built laboratories, modern libraries, and cutting-edge computer labs across 8 campuses throughout Greece.</p>
            </div>
        </div>
    </div>
</section>


<section class="section section-alt">
    <div class="container">
        <h2 class="section-title fade-in">Metropolitan College by Numbers</h2>
        <div class="campus-stats" style="max-width: 900px; margin: 0 auto;">
            <div class="stat fade-in">
                <div class="stat-number">40+</div>
                <div class="stat-label">Years of Excellence</div>
            </div>
            <div class="stat fade-in">
                <div class="stat-number">8</div>
                <div class="stat-label">Campuses in Greece</div>
            </div>
            <div class="stat fade-in">
                <div class="stat-number">70+</div>
                <div class="stat-label">Academic Programs</div>
            </div>
            <div class="stat fade-in">
                <div class="stat-number">10+</div>
                <div class="stat-label">Faculties</div>
            </div>
            <div class="stat fade-in">
                <div class="stat-number">6</div>
                <div class="stat-label">UK University Partners</div>
            </div>

        </div>
    </div>
</section>


<section id="campus" class="section">
    <div class="container">
        <h2 class="section-title fade-in">Our Campuses</h2>
        <div class="campus-info">
            <div class="campus-description fade-in">
                <div class="card card-3d">
                    <h3>Campus Locations</h3>
                    <p>Metropolitan College operates 8 modern campuses across Greece, providing students with world-class educational facilities and resources. Our main campus is located in Maroussi, Athens, with additional locations in:</p>
                    <ul class="campus-list" >
                        <li><img src="./pictures/round-pushpin.svg" alt="Location Icon"> Athens (Maroussi - Main Campus)</li>
                        <li><img src="./pictures/round-pushpin.svg" alt="Location Icon"> Piraeus</li>
                        <li><img src="./pictures/round-pushpin.svg" alt="Location Icon"> Thessaloniki</li>
                        <li><img src="./pictures/round-pushpin.svg" alt="Location Icon"> Larissa</li>
                        <li><img src="./pictures/round-pushpin.svg" alt="Location Icon"> Heraklion (Crete)</li>
                        <li><img src="./pictures/round-pushpin.svg" alt="Location Icon"> Rhodes</li>
                        <li><img src="./pictures/round-pushpin.svg" alt="Location Icon"> Patra</li>
                    </ul>
                    <p class="main-campus-info" style="margin-top: 1rem; padding-top: 1rem; border-top: 2px solid var(--border-color);">
                        <strong>Main Campus:</strong><br>
                        74 Sorou Street, 15125 Maroussi, Athens, Greece<br>
                        <img src="./pictures/phone.svg" alt="Phone Icon"> +30 21 3333 0300
                    </p>
                </div>
            </div>
            <div class="campus-map fade-in">
                <div id="map" class="map-container"></div>
            </div>
        </div>
    </div>
</section>


<section class="section section-alt">
    <div class="container">
        <h2 class="section-title fade-in">Our Faculties</h2>
        <div class="features-grid">
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <img src="./pictures/briefcase.svg" alt="Faculty of Business & Economics Icon">
                </div>
                <h4>Faculty of Business & Economics</h4>
                <p>Business Management, Marketing Management, and Accounting and Finance</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <img src="./pictures/laptop.svg" alt="Computer science, IT and cybersecurity Icon">
                </div>
                <h4>Computing</h4>
                <p>Computer science, IT and cybersecurity.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <img src="./pictures/airplane.svg" alt="Hospitality & Tourism Management Icon">
                </div>
                <h4>Hospitality & Tourism Management</h4>
                <p>Hospitality, tourism, and culinary education delivered in partnership with EHL.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <img src="./pictures/hospital.svg" alt="Health Sciences Icon">
                </div>
                <h4>Health Sciences</h4>
                <p>Programs in therapy, nursing, biomedical sciences, and healthcare.</p>
            </div>

            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <img src="./pictures/brain.svg" alt="Comprehensive psychology and counseling programs Icon">
                </div>
                <h4>Psychology</h4>
                <p>Comprehensive psychology and counseling programs</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <img src="./pictures/books.svg" alt="Teacher training and educational leadership Icon">
                </div>
                <h4>Education</h4>
                <p>Teacher training and educational leadership</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">
                <img src="./pictures/law.png" alt="Legal studies and professional law programs Icon">
                </div>
                <h4>Law</h4>
                <p>Legal studies and professional law programs</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">
                <img src="./pictures/communication.svg" alt="Programs in journalism, film directing, and music production Icon">
                </div>
                <h4>Culture & Communication</h4>
                <p>Programs in journalism, film directing, and music production.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">
                <img src="./pictures/ball.svg" alt="Physical education and sports management Icon">
                </div>
                <h4>Sports Sciences</h4>
                <p>Physical education and sports management</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">
                <img src="./pictures/ship.svg" alt="Maritime studies and shipping management Icon">
                </div>
                <h4>Shipping</h4>
                <p>Maritime studies and shipping management</p>
            </div>
        </div>
    </div>
</section>




<section class="section section-alt">
    <div class="container">
        <h2 class="section-title fade-in">Our University Partners</h2>
        <div class="card card-3d" style="max-width: 800px; margin: 0 auto; text-align: center;">
            <div class="card-icon">
                 <img src="./pictures/handshake.svg" alt="Handshake Icon">
            </div>
            <h3>Collaboration with Distinguished Universities</h3>
            <p style="margin-bottom: 2rem;">Metropolitan College partners with several prestigious universities to offer internationally recognized degrees:</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; text-align: left;">
                <div style="padding: 1rem; border: 2px solid var(--border-color); background: var(--bg-secondary);">
                    <strong>🇬🇧 University of East London</strong>
                </div>
                <div style="padding: 1rem; border: 2px solid var(--border-color); background: var(--bg-secondary);">
                    <strong>🇬🇧 Oxford Brookes University</strong>
                </div>
                <div style="padding: 1rem; border: 2px solid var(--border-color); background: var(--bg-secondary);">
                    <strong>🇬🇧 Solent University</strong>
                </div>
                <div style="padding: 1rem; border: 2px solid var(--border-color); background: var(--bg-secondary);">
                    <strong>🇬🇧 Queen Margaret University</strong>
                </div>
                <div style="padding: 1rem; border: 2px solid var(--border-color); background: var(--bg-secondary);">
                    <strong>🇨🇭 Ecole Hôtelière de Lausanne</strong>
                </div>
                <div style="padding: 1rem; border: 2px solid var(--border-color); background: var(--bg-secondary);">
                    <strong>🇺🇸 University of North Alabama</strong>
                </div>
            </div>
        </div>
    </div>
</section>


<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Metropolitan College</h3>
                <p>Leading Education in Greece Since 1982</p>
                <p style="margin-top: 1rem;">Accredited by the British Accreditation Council</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#campus">Campus</a></li>
                    <li><a href="views/login.php">Login</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact</h4>
                <p><img src="./pictures/round-pushpin.svg" alt="Location Icon"> 74 Sorou Street, 15125 Maroussi, Athens</p>
                <p><img src="./pictures/phone.svg" alt="phone Icon"> +30 21 3333 0300</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Metropolitan College. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="js/main.js"></script>
</body>
</html>
