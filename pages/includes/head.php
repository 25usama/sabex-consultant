<?php
session_start();

$currentDir = basename(__DIR__);
$prefix = ($currentDir === "Sabex Consultant" || $currentDir === "") ? "" : "../../";


// Check if `lang` parameter is in the URL (from .htaccess rewrite)
$urlLang = isset($_GET['lang']) ? $_GET['lang'] : null;

if ($urlLang && in_array($urlLang, ['fr', 'en'])) {
  // Set language from URL if it's either 'fr' or 'en'
  $_SESSION['lang'] = $urlLang;
} elseif (!isset($_SESSION['lang'])) {
  // Fallback to browser-based language detection only if no session language is set
  $browserLanguages = $_SERVER['HTTP_ACCEPT_LANGUAGE'];
  $languages = explode(',', $browserLanguages);
  $preferredLanguage = substr($languages[0], 0, 2); // Get the first language code

  // Define supported languages, with a default if the preferred is unsupported
  $supportedLanguages = ['en', 'fr'];
  $_SESSION['lang'] = in_array($preferredLanguage, $supportedLanguages) ? $preferredLanguage : 'en';

  // Optional: Display the browser's preferred language for testing
  // echo "Your browser's preferred language is: " . htmlspecialchars($preferredLanguage);
}

// Set language to be used on the page
$defaultLang = $_SESSION['lang'] ?? 'en'; // Default to 'en' if session is unset
// Include the header file after defining $defaultLang
// include '../../includes/header.php';
?>

<?php
// Default language: French
$defaultLang = 'fr';

if (isset($_GET['lang']) && $_GET['lang'] == 'en') {
  $defaultLang = 'en';
}
?>

<!DOCTYPE html>
<html lang="<?php echo $defaultLang; ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Hreflang tags -->
  <link rel="alternate" hreflang="fr" href="https://sabexedu.com/fr">
  <link rel="alternate" hreflang="en" href="https://sabexedu.com/en">
  <link rel="alternate" hreflang="x-default" href="https://sabexedu.com<?php echo ($defaultLang == 'fr') ? '/fr' : '/en'; ?>">

  <?php if ($defaultLang == 'fr') { ?>
    <meta name="title" content="SABEX | Study Abroad, Language Training & Student Support Experts" lang="fr">
    <meta name="description" content="SABEX provides expert consultancy for studying abroad, IELTS/TOEFL language training, accommodation, and international student support. Explore top destinations like the UK, Canada, Australia, Cyprus, and more." lang="fr">
    <meta name="keywords" content="study abroad, education consultant, IELTS, TOEFL, PTE, language courses, student accommodation, university admission, global education, SABEX" lang="fr">
  <?php } ?>

  <?php if ($defaultLang == 'en') { ?>
    <meta name="title" content="SABEX | Study Abroad, Language Training & Student Support Experts" lang="en">
    <meta name="description" content="SABEX provides expert consultancy for studying abroad, IELTS/TOEFL language training, accommodation, and international student support. Explore top destinations like the UK, Canada, Australia, Cyprus, and more." lang="en">
    <meta name="keywords" content="study abroad, education consultant, IELTS, TOEFL, PTE, language courses, student accommodation, university admission, global education, SABEX" lang="en">
  <?php } ?>

  <title>
    <?php
    echo ($defaultLang == 'fr') ?
      "SABEX | Study Abroad, Language Training & Student Support Experts" :
      "SABEX | Study Abroad, Language Training & Student Support Experts";
    ?>
  </title>


  <!-- Favicon -->
  <link rel="icon" type="image/png" href="../../assets/images/favicon/favicon.png" sizes="48x48" />
  <link rel="icon" type="image/svg+xml" href="../../assets/images/favicon/favicon.svg" />
  <link rel="shortcut icon" href="../../assets/images/favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="../../assets/images/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="../../assets/images/favicon/site.webmanifest" />

  <!-- Fonts -->
  <link rel="stylesheet" href="../../assets/fonts/roboto-fonts.css">
  <link rel="stylesheet" href="../../assets/fonts/monserrat-fonts.css">
  <link rel="stylesheet" href="../../assets/fonts/poppins-fonts.css">
  <link rel="stylesheet" href="../../assets/fonts/ninito-fonts.css">

  <!-- Styles -->
  <link rel="stylesheet" type="text/css" href="../../assets/css/main-css.css">
  <link rel="stylesheet" type="text/css" href="../../assets/css/css.css">

  <!-- Icons -->

  <link href="../../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" type="text/css" rel="stylesheet">
  <!-- <link href="./assets/css/bootstrap-icons.css" type="text/css" rel="stylesheet"> -->
</head>

<style>
  :root {
    --accent: #0b69ff;
    /* blue */
    --accent-2: #7c3aed;
    /* purple */
    --muted: #556172;
    --bg: #f7f9fc;
    --card-shadow: 0 12px 36px rgba(12, 18, 30, 0.07);
    --radius: 14px;
    font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
  }



  .ss-container {
    max-width: 1200px;
    margin: 5rem auto 0 auto;
    padding: 36px 20px
  }

  h1,
  h2,
  h3 {
    color: #0b1220
  }

  p {
    color: var(--muted);
    line-height: 1.6
  }

  /* HERO */
  .hero {
    display: grid;
    grid-template-columns: 1fr 420px;
    gap: 28px;
    align-items: center;
    padding: 42px;
    border-radius: 18px;
    background: linear-gradient(180deg, #ffffff, #fbfdff);
    box-shadow: var(--card-shadow)
  }

  .kicker {
    display: inline-block;
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    color: white;
    padding: 6px 12px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 13px
  }

  .hero h1 {
    font-size: 2.4rem;
    margin: 10px 0
  }

  .lead {
    font-size: 1.02rem;
    color: #111827;
    margin-bottom: 10px
  }

  .hero .search {
    background: linear-gradient(180deg, #e9e0e0ff, #f8fbff);
    padding: 16px;
    border-radius: 12px;
    border: 1px solid rgba(11, 105, 255, 0.06)
  }

  .hero .search .form-control,
  .hero .search .form-select {
    border-radius: 10px
  }

  /* BENEFITS */
  .benefits {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    /* margin-top: 22px */
  }

  section {
    padding: 2rem 7% 1rem 7% !important;
  }

  .benefit {
    background: white;
    padding: 16px;
    border-radius: 12px;
    box-shadow: var(--card-shadow);
    transition: transform .22s ease
  }

  .benefit:hover {
    transform: translateY(-6px)
  }

  .benefit .icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    margin-bottom: 10px
  }

  .icon.research {
    background: linear-gradient(90deg, var(--accent), var(--accent-2))
  }

  .icon.career {
    background: linear-gradient(90deg, #06b6d4, #0ea5a2)
  }

  .icon.global {
    background: linear-gradient(90deg, #f59e0b, #fb923c)
  }

  .icon.community {
    background: linear-gradient(90deg, #34d399, #10b981)
  }

  /* SUBJECTS */
  .subjects {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-top: 18px
  }

  .subject {
    background: linear-gradient(180deg, #fff, #fcfdff);
    padding: 10px;
    border-radius: 12px;
    border: 1px solid #eef6ff;
    text-align: center
  }

  .subject img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 8px
  }

  /* MEDIA + RESOURCES */
  .media {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 18px;
    margin-top: 18px
  }

  .video {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    min-height: 220px
  }

  .resources a {
    display: block;
    margin-bottom: 8px;
    color: var(--accent);
    text-decoration: none
  }

  /* STEPS */
  .steps {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 18px
  }

  .step {
    background: white;
    padding: 14px;
    border-radius: 12px;
    border-left: 4px solid var(--accent);
    box-shadow: var(--card-shadow)
  }

  /* TESTIMONIALS */
  .testimonials {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 18px
  }

  .testi {
    background: linear-gradient(180deg, #fff, #ffffff);
    padding: 12px;
    border-radius: 12px;
    box-shadow: var(--card-shadow);
    display: flex;
    gap: 12px;
    align-items: flex-start
  }

  .testi img {
    width: 56px;
    height: 56px;
    border-radius: 999px;
    object-fit: cover
  }

  /* INFO ROW */
  .info-row {
    display: flex;
    gap: 12px;
    align-items: center;
    margin-top: 18px
  }

  .stat {
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    color: white;
    padding: 18px;
    border-radius: 12px;
    text-align: center;
    min-width: 120px
  }

  /* FAQ & 8 things */
  .faq {
    margin-top: 18px
  }

  .faq details {
    background: white;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 10px;
    box-shadow: var(--card-shadow)
  }

  /* NEWSLETTER */
  .newsletter {
    display: flex;
    gap: 12px;
    align-items: center;
    background: linear-gradient(180deg, #fff, #fbfdff);
    padding: 14px;
    border-radius: 12px;
    border: 1px solid #eef7ff;
    margin-top: 18px
  }

  @media(max-width:1000px) {
    .hero {
      grid-template-columns: 1fr
    }

    .benefits,
    .subjects,
    .testimonials {
      grid-template-columns: repeat(2, 1fr)
    }

    .steps {
      grid-template-columns: repeat(2, 1fr)
    }

    .media {
      grid-template-columns: 1fr
    }
  }
</style>

<?php
// Load JSON data
$headerData = json_decode(file_get_contents('../../data/fr/header-menu.json'), true);
?>


<!-- ====== Header Section ====== -->
<header>
  <div class="logo">
    <a href="../../index.php">
      <img id="logoImage" src="<?php echo $headerData['logo1'] ?? 'default-logo.png'; ?>" alt="Logo" />
    </a>
  </div>

  <ul class="navlist" id="navLinks">
    <?php if (isset($headerData['navLinks']) && is_array($headerData['navLinks']) && count($headerData['navLinks']) > 0): ?>
      <?php foreach ($headerData['navLinks'] as $index => $link): ?>
        <li class="nav-item <?php echo (isset($link['submenuPage']) || isset($link['submenuPageAnother'])) ? 'has-submenu' : ''; ?>">
          <a href="<?php echo $prefix . $link['href']; ?>" class="<?php echo isset($link['active']) ? 'active' : ''; ?>" style="--i:<?php echo $index + 1; ?>;">
            <?php echo $link['name']; ?>
            <?php if (isset($link['submenuPage']) || isset($link['submenuPageAnother'])): ?>
              <i class="bx bx-chevron-down submenu-icon"></i>
            <?php endif; ?>
          </a>

          <!-- submenuPage -->
          <?php if (isset($link['submenuPage'])): ?>
            <ul class="submenu">
              <?php foreach ($link['submenuPage'] as $sub): ?>
                <li><a href="<?php echo $sub['href']; ?>"><?php echo $sub['name']; ?></a></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

          <!-- submenuPageAnother -->
          <?php if (isset($link['submenuPageAnother'])): ?>
            <ul class="submenu submenu-another">
              <?php foreach ($link['submenuPageAnother'] as $sub): ?>
                <li><a href="<?php echo $sub['href']; ?>"><?php echo $sub['name']; ?></a></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

        </li>
      <?php endforeach; ?>

      <!-- Apply Button -->
      <li class="apply-btn-item">
        <div class="btn-box formBtn">
          <a href="#apply" class="btn btn-apply">How to Apply?</a>
        </div>
      </li>
    <?php else: ?>
      <li><a href="#">No menu items available</a></li>
    <?php endif; ?>
  </ul>


  <div id="menu-icon" class="bx bx-menu"></div>

  <div class="header-bar">
    <div class="progress-container">
      <div class="progress-bar" id="myBar"></div>
    </div>
  </div>
</header>

<style>
  header {
    background-color: #35393d;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    /* background: var(--bg-color); */
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    /* box-shadow: inset 1px #12f7ff; */
    border-bottom: 1px solid transparent;
    padding: 15px 7%;
    transition: all 0.3s ease;
  }

  /* ===== Submenu Styling ===== */
  .navlist li {
    position: relative;
  }

  .navlist .has-submenu>a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 5px;
  }

  .navlist .submenu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 180px;
    background: #35393d;
    border-radius: 6px;
    padding: 10px 0;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    z-index: 100;
  }

  .navlist .submenu li {
    width: 100%;
  }

  .navlist .submenu a {
    display: block;
    padding: 8px 15px;
    color: #ddd;
    font-size: 15px;
    text-decoration: none;
    transition: all 0.3s;
  }

  .navlist .submenu a:hover {
    background: #f0b82c;
    color: #fff;
  }

  .navlist .has-submenu:hover .submenu {
    display: block;
  }

  .submenu-icon {
    font-size: 16px;
    transition: transform 0.3s ease;
  }

  .has-submenu:hover .submenu-icon {
    transform: rotate(180deg);
  }

  /* ===== Responsive Fixes ===== */
  @media (max-width: 768px) {
    .navlist .submenu {
      position: static;
      display: none;
      box-shadow: none;
      background: #35393d;
      padding-left: 10px;
    }

    .navlist .has-submenu.active .submenu {
      display: block;
    }
  }
</style>
<script>
  document.querySelectorAll(".has-submenu > a").forEach(link => {
    link.addEventListener("click", e => {
      if (window.innerWidth <= 768) {
        e.preventDefault();
        link.parentElement.classList.toggle("active");
      }
    });
  });
</script>

<!-- script for progress bar -->
<script>
  // When the user scrolls the page, execute myFunction 
  window.onscroll = function() {
    myFunction()
  };

  function myFunction() {
    var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    var scrolled = (winScroll / height) * 100;
    document.getElementById("myBar").style.width = scrolled + "%";
  }
</script>


<!-- services pages styles -->
<!-- Page styles (self-contained) -->
<style>
  :root {
    --accent: #1d4ed8;
    --accent-2: #06b6d4;
    --muted: #6b7280;
    --card-shadow: 0 8px 24px rgba(16, 24, 40, 0.06);
    --radius: 12px;
    font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  }

  .sa-container {
    max-width: 1200px;
    margin: 5rem auto 2rem auto;
    padding: 18px;
  }

  .hero-wrap {
    display: flex;
    gap: 24px;
    margin-top: 2rem;
    align-items: stretch;
    flex-wrap: wrap;
  }

  .hero-card {
    flex: 1 1 560px;
    background: linear-gradient(180deg, #fff, #f8fbff);
    padding: 28px;
    border-radius: var(--radius);
    box-shadow: var(--card-shadow)
  }

  .hero-visual {
    flex: 0 0 380px;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--card-shadow)
  }

  .hero-visual img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block
  }

  .kicker {
    display: inline-block;
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    color: #fff;
    padding: 6px 10px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 13px
  }

  h1 {
    font-size: 28px;
    margin: 14px 0 10px;
    color: #0f172a
  }

  .lead {
    color: var(--muted);
    margin-bottom: 10px
  }

  .hero-cta {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 12px
  }

  .btn {
    display: inline-block;
    padding: 10px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 700
  }

  .btn-primary {
    background: var(--accent);
    color: #fff
  }

  .btn-ghost {
    background: #fff;
    border: 1px solid #e6edf6;
    color: var(--accent)
  }

  .search-bar {
    margin-top: 18px;
    background: #f3f9ff;
    padding: 12px;
    border-radius: 10px;
    display: flex;
    gap: 8px;
    align-items: center
  }

  .search-bar input,
  .search-bar select {
    padding: 10px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    flex: 1
  }

  .section {
    margin-top: 34px
  }

  .grid {
    display: grid;
    gap: 18px;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr))
  }

  .card {
    background: #fff;
    padding: 18px;
    border-radius: 12px;
    box-shadow: var(--card-shadow);
    border: 1px solid #eef1f6
  }

  .country-hero {
    display: flex;
    gap: 18px;
    align-items: center;
    flex-wrap: wrap
  }

  .country-hero img {
    width: 320px;
    max-width: 45%;
    border-radius: 12px;
    object-fit: cover
  }

  .muted {
    color: var(--muted)
  }

  .benefit-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px
  }

  .benefit-item {
    flex: 1 1 220px;
    background: linear-gradient(180deg, #fff, #fbfdff);
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #eef4ff
  }

  .media-iframe {
    width: 100%;
    height: 420px;
    border-radius: 10px;
    border: 0;
    box-shadow: var(--card-shadow)
  }

  .steps .step {
    margin-bottom: 12px
  }

  .list-links a {
    display: block;
    color: var(--accent);
    text-decoration: none;
    margin-bottom: 6px
  }

  .eight-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 12px
  }

  .eight-card {
    background: #fff;
    padding: 14px;
    border-radius: 10px;
    border: 1px solid #eef1f6;
    display: flex;
    gap: 10px;
    align-items: flex-start
  }


  .newsletter {
    max-width: 680px;
    margin: 28px auto;
    padding: 22px;
    border-radius: 12px;
    box-shadow: var(--card-shadow);
    background: linear-gradient(135deg, #f7fbff, #ffffff)
  }

  @media (max-width:880px) {
    .hero-visual img {
      height: 220px
    }

    h1 {
      font-size: 22px
    }

    .country-hero img {
      max-width: 100%;
      width: 100%
    }
  }
</style>