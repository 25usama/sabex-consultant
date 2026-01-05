<?php
session_start();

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
include 'includes/header.php';
?>
<style>
    .technology-image {
        width: 100%;
        /* Fill the box width */
        height: 400px;
        /* Fixed height so all boxes are equal */
        object-fit: cover;
        /* Crops to fill the box without stretching */
        display: block;
        border-radius: 8px;
        /* Optional: rounded corners */
    }
</style>

<body>
    <!-- Loader Spinner -->
    <div id="loader" class="loader">
        <div class="spinner"></div>
    </div>

    <?php
    // Load JSON data
    $headerData = json_decode(file_get_contents('data/fr/header-menu.json'), true);
    $slidesData = json_decode(file_get_contents('data/fr/1slider-data.json'), true);
    $whyUsData = json_decode(file_get_contents('data/fr/6why-us.json'), true);

    $proData = json_decode(file_get_contents('data/fr/3destinations.json'), true); // Load destination data
    $techData = json_decode(file_get_contents('data/fr/5team.json'), true); // Load team data
    $portfolioData  = json_decode(file_get_contents('data/fr/4services.json'), true); // Load services data
    $aboutContent  = json_decode(file_get_contents('data/fr/2about-us.json'), true); // Load aboutus data
    $offersData = json_decode(file_get_contents("data/fr/7success-stories.json"), true); // Load success stories data



    $contactData   = json_decode(file_get_contents('data/fr/8contact.json'), true); // Load contact data

    $footerContentData = json_decode(file_get_contents('data/fr/9footer.json'), true); // Load footer data

    $slides = $slidesData['slides'];

    // Access main text and technologies
    $mainTextt = $techData['mainTextt'];
    $technologies = $techData['technologies'];

    // Access main text and products
    $mainText = $proData['mainText'];
    $products = $proData['products'];


    // Step 1: Load the JSON file and decode it into a PHP array
    $jsonData = file_get_contents('data/fr/1slider-data.json'); // Adjust the path to your JSON file
    $slides = json_decode($jsonData, true)['slides']; // Assuming your JSON structure has "slides" as the main key

    // Assuming the first slide is always the one you want to customize
    $firstSlide = $slidesData['slides'][0];
    $secondSlide = $slidesData['slides'][1];
    $thirdSlide = $slidesData['slides'][2];
    $fourthSlide = $slidesData['slides'][3];
    $fifthSlide = $slidesData['slides'][4];
    $sixthSlide = $slidesData['slides'][5];
    // $seventhSlide = $slidesData['slides'][6];
    // $eighthSlide = $slidesData['slides'][7];
    // $ninthSlide = $slidesData['slides'][8];
    // $tenthSlide = $slidesData['slides'][9];
    ?>




    <!-- ====== Header Section ====== -->
    <header>
        <div class="logo">
            <a href="#home">
                <img id="logoImage" src="<?php echo $headerData['logo'] ?? 'default-logo.png'; ?>" alt="Logo" />
            </a>
        </div>

        <ul class="navlist" id="navLinks">
            <?php if (isset($headerData['navLinks']) && is_array($headerData['navLinks']) && count($headerData['navLinks']) > 0): ?>
                <?php foreach ($headerData['navLinks'] as $index => $link): ?>
                    <li class="nav-item <?php echo isset($link['submenu']) ? 'has-submenu' : ''; ?>">
                        <a href="<?php echo $link['href']; ?>" class="<?php echo isset($link['active']) ? 'active' : ''; ?>" style="--i:<?php echo $index + 1; ?>;">
                            <?php echo $link['name']; ?>
                            <?php if (isset($link['submenu'])): ?>
                                <i class="bx bx-chevron-down submenu-icon"></i>
                            <?php endif; ?>
                        </a>

                        <?php if (isset($link['submenu'])): ?>
                            <ul class="submenu">
                                <?php foreach ($link['submenu'] as $sub): ?>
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


    <!-- main slider section -->
    <div id="home" class="demo-cont">
        <!-- slider start -->
        <div class="fnc-slider example-slider">
            <div class="fnc-slider__slides">


                <!-- slide start -->
                <div class="fnc-slide m--active-slide m--fade-in">
                    <div class="fnc-slide__inner">
                        <img src="<?php echo $firstSlide['image']; ?>" alt="" id="welcome-image" class="fnc-slide__log">
                        <div class="fnc-slide__content" id="welcome-title">
                            <h2 class="fnc-slide__heading heading-animate">
                                <div class="fnc-slide__heading-line">
                                    <span><?php echo $firstSlide['title']; ?></span>
                                </div>
                            </h2>
                            <h3 class="fnc-slide__subheading animated-text" data-text="Slide 0" id="welcome-subtitle">
                                <span data-text="Credits"><?php echo $firstSlide['subtitle']; ?></span>
                            </h3>
                        </div>
                        <!-- New Section for Image Boxes -->
                    </div>
                </div>
                <!-- slide end -->
                <!-- Loop for Other Slides -->
                <?php
                $slides = [$secondSlide, $thirdSlide, $fourthSlide, $fifthSlide, $sixthSlide];
                $slideClasses = [
                    'm--blend m--scale-up',
                    'm--blend m--slide-right-to-left',
                    'm--blend m--slide-up',
                    'm--blend m--slide-down',
                    'm--blend m--slide-right-to-left',
                    // 'm--blend m--slide-left-to-right',
                    // 'm--blend m--fade-in',
                    // 'm--blend m--slide-down',
                    'm--blend m--fade-in'
                ];

                foreach ($slides as $index => $slide):
                ?>
                    <div class="fnc-slide <?php echo $slideClasses[$index]; ?>">
                        <div class="fnc-slide__inner">
                            <img src="<?php echo $slide['image']; ?>" alt="" class="fnc-slide__logo">
                            <div class="fnc-slide__content">
                                <h2 class="fnc-slide__heading heading-animate">
                                    <div class="fnc-slide__heading-line">
                                        <span><?php echo $slide['title']; ?></span>
                                    </div>
                                </h2>
                                <h3 class="fnc-slide__subheading animated-text" data-text="Slide <?php echo $index + 1; ?>">
                                    <span data-text="Credits"><?php echo $slide['subtitle']; ?></span>
                                </h3>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <!-- End of Slide Loop -->

            </div>
            <!-- Slider End -->

            <!-- Slider Navigation -->
            <nav class="fnc-nav">
                <div class="fnc-nav__bgs">
                    <div class="fnc-nav__bg m--navbg-gradient-1 m--active-nav-bg"></div>
                    <div class="fnc-nav__bg m--navbg-gradient-2"></div>
                    <div class="fnc-nav__bg m--navbg-gradient-3"></div>
                    <div class="fnc-nav__bg m--navbg-gradient-4"></div>
                    <div class="fnc-nav__bg m--navbg-gradient-5"></div>
                    <!-- <div class="fnc-nav__bg m--navbg-gradient-6"></div> -->
                    <!-- <div class="fnc-nav__bg m--navbg-gradient-7"></div> -->
                    <!-- <div class="fnc-nav__bg m--navbg-gradient-8"></div> -->
                    <!-- <div class="fnc-nav__bg m--navbg-gradient-9"></div> -->
                    <!-- <div class="fnc-nav__bg m--navbg-gradient-10"></div> -->
                </div>

                <div class="fnc-nav__controls">
                    <!-- Button for the First Slide -->
                    <button class="fnc-nav__control m--active-control" data-index="0">
                        <?php echo $firstSlide['navButtonText']; ?>
                        <span class="fnc-nav__control-progress"></span>
                    </button>

                    <!-- Loop for the Other Slides -->
                    <?php foreach ($slides as $index => $slide): ?>
                        <button class="fnc-nav__control" data-index="<?php echo $index + 1; ?>">
                            <?php echo $slide['navButtonText']; ?>
                            <span class="fnc-nav__control-progress"></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </nav>

        </div>
        <!-- slider end -->
    </div>


    <!-- About Us Section -->
    <section id="about-us" class="about-us">
        <div class="main-text scroll-scale">
            <h2 id="aboutTitle"><?php echo $aboutContent['mainText']['title']; ?></h2>
            <span id="aboutSubtitle"><?php echo $aboutContent['mainText']['subtitle']; ?></span>
        </div>

        <div class="about-content scroll-scale">
            <div class="left-column">
                <h2 class="big-heading" id="aboutBigHeading"><?php echo $aboutContent['aboutContent']['bigHeading']; ?></h2>

                <?php foreach ($aboutContent['aboutContent']['description'] as $para): ?>
                    <p><?php echo $para; ?></p>
                <?php endforeach; ?>
            </div>

            <div class="right-column">
                <div class="row">
                    <div class="column">
                        <div class="icon">
                            <i class="bx bx-history"></i>
                        </div>
                        <h3 id="aboutHistoryTitle"><?php echo $aboutContent['aboutContent']['history']['title']; ?></h3>
                        <p id="aboutHistoryText"><?php echo $aboutContent['aboutContent']['history']['text']; ?></p>
                    </div>
                    <div class="column">
                        <div class="icon">
                            <i class="bx bx-target-lock"></i>
                        </div>
                        <h3 id="aboutWorkTitle"><?php echo $aboutContent['aboutContent']['work']['title']; ?></h3>
                        <p id="aboutWorkText"><?php echo $aboutContent['aboutContent']['work']['text']; ?></p>
                    </div>
                </div>
                <div class="row">
                    <div class="column">
                        <div class="icon">
                            <i class="bx bx-show"></i>

                        </div>
                        <h3 id="aboutDevelopmentTitle"><?php echo $aboutContent['aboutContent']['development']['title']; ?></h3>
                        <p id="aboutDevelopmentText"><?php echo $aboutContent['aboutContent']['development']['text']; ?></p>
                    </div>
                    <div class="column">
                        <div class="icon">
                            <i class="bx bx-badge-check"></i>

                        </div>
                        <h3 id="aboutSabexTitle"><?php echo $aboutContent['aboutContent']['Sabex']['title']; ?></h3>
                        <p id="aboutSabexText"><?php echo $aboutContent['aboutContent']['Sabex']['text']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <a href="#home"><i class="bx bx-up-arrow-alt"></i></a>

    </section>


    <!-- Distination section  ------------------------------------------------->
    <section id="destination" class="technologies">
        <div class="main-text-black scroll-scale">
            <h2><?php echo $mainText['title']; ?></h2>
            <span><?php echo $mainText['subtitle']; ?></span>
        </div>

        <div class="section-technologies scroll-bottom">
            <?php foreach ($products as $pro): ?>
                <div class="technology-box" data-link="<?php echo $pro['link']; ?>">
                    <img src="<?php echo $pro['image']; ?>" alt="<?php echo $pro['alt']; ?>" class="technology-image">
                    <div class="content">
                        <h3 class="technology-heading"><?php echo $pro['heading']; ?></h3>
                        <p><?php echo $pro['description']; ?></p>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
        <a href="#home"><i class="bx bx-up-arrow-alt"></i></a>
    </section>
    <script>
        document.querySelectorAll('.technology-box').forEach(box => {
            box.addEventListener('click', () => {
                const link = box.getAttribute('data-link');
                if (link) {
                    window.location.href = link;
                }
            });
        });
    </script>
    <style>
        .technology-box {
            cursor: pointer;
            /* Show pointer on hover */
            transition: transform 0.2s;
            /* optional: subtle hover effect */
        }

        .technology-box:hover {
            transform: translateY(-5px);
            /* optional: subtle lift effect */
        }
    </style>



    <!-- Services section -->
    <section id="services" class="portfolio">
        <div class="main-text scroll-scale">
            <h2><?php echo $portfolioData['portfolio']['mainText']['heading']; ?></h2>
            <span><?php echo $portfolioData['portfolio']['mainText']['span']; ?></span>
        </div>

        <!-- Flexbox container for the left (paragraphs) and right (gallery) sides -->
        <div class="services-content">
            <!-- Left side: Paragraphs -->
            <div class="services-paragraphs">
                <?php foreach ($portfolioData['portfolio']['introduction'] as $paragraph) { ?>
                    <p><?php echo $paragraph; ?></p>
                <?php } ?>
            </div>

            <!-- Right side: Image gallery -->
            <div class="services-gallery">
                <div class="portfolio-gallery scroll-scale">
                    <?php foreach ($portfolioData['portfolio']['portfolioItems'] as $item) { ?>
                        <div class="port-box" data-link="<?php echo $item['link'] ?? '#'; ?>">
                            <div class="port-image">
                                <img src="<?php echo $item['image']; ?>" alt="Error to load the Pic">
                            </div>
                            <div class="port-content">
                                <h3 class="services-heading"><?php echo $item['title']; ?></h3>
                                <p><?php echo $item['description']; ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div>
        </div>

        <a href="#home"><i class="bx bx-up-arrow-alt"></i></a>
    </section>
    <!-- script for portfolio gallery section -->
    <script>
        document.querySelectorAll('.port-box').forEach(box => {
            box.addEventListener('click', () => {
                const link = box.getAttribute('data-link');
                if (link && link !== '#') {
                    window.location.href = link;
                }
            });
        });
    </script>

    <!-- css for it -->
    <style>
        .port-box {
            cursor: pointer;
            /* Show pointer on hover */
            transition: transform 0.2s;
            /* optional: subtle hover effect */
        }

        .port-box:hover {
            transform: translateY(-5px);
            /* subtle lift effect */
        }
    </style>
    <!-- technologies section  ------------------------------------------------->
    <section id="team" class="technologies">
        <div class="main-text-black scroll-scale">
            <h2><?php echo $mainTextt['title']; ?></h2>
            <span><?php echo $mainTextt['subtitle']; ?></span>
        </div>

        <div class="section-technologies scroll-bottom">
            <?php foreach ($technologies as $tech): ?>
                <div class="technology-box">
                    <img src="<?php echo $tech['image']; ?>" alt="<?php echo $tech['alt']; ?>" class="technology-image">
                    <div class="content"> <!-- This is the content class -->
                        <h3 class="technology-heading"><?php echo $tech['heading']; ?></h3>
                        <p class="desc"><?php echo $tech['description']; ?></p>
                        <p class="intro"><?php echo $tech['intro']; ?></p>


                    </div>
                    <!-- Removed the overlay div -->
                </div>
            <?php endforeach; ?>
        </div>
        <a href="#home"><i class="bx bx-up-arrow-alt"></i></a>
    </section>





    <!-- Why-us section -->
    <section id="why-us" class="why-us">
        <div class="main-text scroll-scale">
            <h2><?php echo $whyUsData['whyUs']['mainText']['heading']; ?></h2>
        </div>

        <div class="why-us-content scroll-scale">
            <?php foreach ($whyUsData['whyUs']['content']['sections'] as $section) { ?>
                <h2><?php echo $section['title']; ?></h2>
                <p><?php echo $section['paragraph']; ?></p>
            <?php } ?>


        </div>
        <a href="#home"><i class="bx bx-up-arrow-alt"></i></a>
    </section>

    <!-- Offers Section -->
    <section id="success" class="offers-section">
        <div class="main-text-black scroll-scale">
            <h2 id="offersTitle"><?php echo $offersData['offers']['title']; ?></h2>
            <span id="offersDescription"><?php echo $offersData['offers']['description']; ?></span>
        </div>

        <div class="main1">
            <div class="half-section first-li">
                <ul class="first-ul-li" id="firstHalfOffers">
                    <?php foreach ($offersData['offers']['items'] as $index => $offer): ?>
                        <?php if ($index < 4): ?>
                            <li class="first-ul-li">
                                <div class="slidetitle">
                                    <span><?php echo $offer['title']; ?></span>
                                </div>
                                <p class="description"><?php echo $offer['description']; ?></p>
                                <a href="<?php echo $offer['link']; ?>">
                                    <img src="<?php echo $offer['image']; ?>" alt="<?php echo $offer['title']; ?>" />
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="half-section second-li">
                <ul id="secondHalfOffers">
                    <?php foreach ($offersData['offers']['items'] as $index => $offer): ?>
                        <?php if ($index >= 4): ?>
                            <li>
                                <div class="slidetitle">
                                    <span><?php echo $offer['title']; ?></span>
                                </div>
                                <p class="description"><?php echo $offer['description']; ?></p>
                                <a href="<?php echo $offer['link']; ?>">
                                    <img src="<?php echo $offer['image']; ?>" alt="<?php echo $offer['title']; ?>" />
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <a href="#home" class="arrow"><i class="bx bx-up-arrow-alt"></i></a>
    </section>


    <!-- for whatsapp icons -->
    <!-- WhatsApp Icon -->
    <div class="whatsapp-icon">
        <a href="https://api.whatsapp.com/send?phone=923367627278" target="_blank">
            <img src="assets/images/logo/whatsapp-removebg-preview.png" alt="WhatsApp Icon">
        </a>
    </div>


    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="main-text-black scroll-scale">
            <h2><?php echo $contactData['contact']['mainText']['heading']; ?></h2>
            <span><?php echo $contactData['contact']['mainText']['span']; ?></span>
        </div>

        <form action="forms/contact.php" method="POST" role="form" class="scroll-bottom php-email-form">

            <input type="text" name="name" placeholder="<?php echo $contactData['contact']['form']['name']; ?>" required>
            <input type="email" name="email" placeholder="<?php echo $contactData['contact']['form']['email']; ?>" required>


            <!-- Radio buttons for selecting telephone or WhatsApp -->
            <div class="select-number-type">
                <?php foreach ($contactData['contact']['form']['contactMethod']['options'] as $option): ?>
                    <input type="radio" id="<?php echo $option['value']; ?>" name="contactMethod" value="<?php echo $option['value']; ?>" required>
                    <label for="<?php echo $option['value']; ?>"><?php echo $option['label']; ?></label>
                <?php endforeach; ?>
            </div>

            <!-- Input for contact number -->
            <input type="tel" name="contactNumber" placeholder="<?php echo $contactData['contact']['form']['contactNumber']; ?>" required>

            <!-- Dropdown for budget selection -->
            <div class="select-container">
                <select name="budget" required class="custom-select">
                    <option value="" disabled selected><?php echo $contactData['contact']['form']['budget']['placeholder']; ?></option>
                    <?php foreach ($contactData['contact']['form']['budget']['options'] as $option): ?>
                        <option value="<?php echo $option; ?>"><?php echo $option; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>


            <!-- New input for Subject -->
            <input type="text" name="subject" placeholder="<?php echo $contactData['contact']['form']['subject']; ?>" required>

            <!-- Textarea for message -->
            <textarea name="message" cols="30" rows="10" placeholder="<?php echo $contactData['contact']['form']['message']; ?>" required></textarea>

            <!-- Loading Spinner -->
            <div id="formLoadingSpinner" class="form-loader" style="display: none;"></div>

            <!-- Submit button -->
            <div class="btn-box formBtn">
                <button type="submit" class="btn"><?php echo $contactData['contact']['form']['submitButton']; ?></button>
            </div>
        </form>


        <!-- Modal for submission messages -->
        <div class="modal" id="messageModal" style="display: none;">
            <div class="modal-content">
                <span class="close-button"></span>
                <div class="modal-message"></div>
                <button id="okButton" class="btn"><?php echo $contactData['contact']['modalMessages']['okButton']; ?></button>
            </div>
        </div>

        <a href="#home"><i class="bx bx-up-arrow-alt"></i></a>


    </section>


    <!-- ====== SABEX Footer Section ====== -->
    <footer class="footer bg-dark text-light pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row gy-5 gx-4 align-items-start justify-content-center">

                <!-- Company Info -->
                <div class="col-lg-4 col-md-6 text-md-start text-center">
                    <div class="footer-logo mb-4">
                        <img src="assets/images/LOGO.png" alt="SABEX Logo" class="img-fluid" style="max-width:170px;">
                    </div>
                    <ul class="list-unstyled footer-contact small">
                        <li class="mb-2 foot-strong">
                            <i class="bi bi-geo-alt-fill me-2 text-primary"></i>
                            <strong class="foot-strong">Address:</strong>
                            <p class="foot-para">JK Shopping Mall, Abdara Road Main Stop, Opp. Azam Tower, University Road, Peshawar.</p>
                        </li>
                        <li class="mb-2 foot-strong">
                            <i class="bi bi-telephone-fill me-2 text-primary"></i>
                            <strong class="foot-strong">Phone: </strong>
                            <p class="para-num">+923331234567</p>
                        </li>
                        <li class="foot-strong">
                            <i class="bi bi-envelope-fill me-2 text-primary"></i>
                            <strong class="foot-strong">Email:</strong>
                            <p class="para-num"> study@sabexedu.com</p>
                        </li>
                    </ul>
                </div>

                <!-- Our Services -->
                <div class="col-lg-4 col-md-6 text-md-start text-center">
                    <h5 class="footer-title mb-4 text-uppercase fw-bold">Our Services</h5>
                    <ul class="list-unstyled foot-list footer-links">
                        <li class="mb-2"><a href="services/study-abroad.php">Study Abroad</a></li>
                        <li class="mb-2"><a href="services/language-courses.php">Language Courses</a></li>
                        <li class="mb-2"><a href="services/Docs-and-visa-filing.php">Docs & Visa Filing</a></li>
                        <li class="mb-2"><a href="services/accomodation-assistance.php">Accommodation Assistance</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div class="col-lg-4 col-md-12 text-md-start text-center">
                    <h5 class="footer-title mb-4 text-uppercase fw-bold">Follow Us</h5>

                    <div class="social-links mt-3 d-flex flex-wrap justify-content-md-start justify-content-center gap-3">
                        <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

            </div>
        </div>
    </footer>

    <!-- ====== Footer Custom CSS ====== -->
    <style>
        .footer a {
            color: #d1d1d1;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer a:hover {
            color: #f0b82c;
            text-decoration: underline;
        }

        .footer .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #2d2d2d;
            color: #fff;
            transition: all 0.3s ease;
        }

        .footer .social-icon:hover {
            background-color: #f0b82c;
            color: #fff;
            transform: translateY(-3px);
        }

        @media (max-width: 767px) {
            .footer-logo {
                justify-content: left;
                text-align: left;
            }

            .footer-logo img {
                justify-content: left;
                text-align: left;
                width: 130px;
            }

            .foot-para {
                font-size: 12px;
                text-align: left;
            }

            .foot-list li a {
                font-size: 11px;
                text-align: left;
            }

            .para-num {
                font-size: 12px;
                text-align: left;
            }

            .foot-strong {
                text-align: left;
                justify-content: left;
            }
        }
    </style>

    <!-- Footer Section -->
    <footer class="footer">
        <p class="scroll-scale" id="footerContent">
            <?php echo $footerContentData['copyright']; ?> <span> Sabex Visa Consultants</span>
            <br style="text-align: center;">
            <?php echo $footerContentData['poweredBy']; ?>
            <a href="https://wa.me/923119282703<?php echo preg_replace('/\D/', '', $footerContentData['span']); ?>"
                target="_blank"
                style="color: #f0b82c ; text-decoration: none; font-weight: bold;">
                <?php echo $footerContentData['span']; ?>
            </a>

        </p>
    </footer>


    <!-- JS for Dynamic Year -->
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>

    <!-- ====== Footer Styling ====== -->
    <style>
        .footer {
            background: linear-gradient(135deg, #0b0b0b, #1a1a1a);
            color: #ccc;
            font-size: 15px;
        }

        /* --- Layout Balance --- */
        .footer .row>div {
            min-height: 260px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .footer-logo img {
            filter: brightness(1.2);
        }

        .footer-about {
            font-size: 14px;
            color: #aaa;
            line-height: 1.6;
        }

        .footer-title {
            color: #fff;
            border-left: 3px solid #f0b82c;
            padding-left: 10px;
            letter-spacing: 0.5px;
        }

        .footer-links {
            padding: 1rem;
            width: 100%;
            margin-top: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: 0.3s ease;
            display: block;
        }

        .footer-links a:hover {
            color: #f0b82c;
            transform: translateX(5px);
        }

        .footer-contact li {
            font-size: 14px;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            background: #222;
            width: 38px;
            height: 38px;
            font-size: 18px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #f0b82c;
            color: #fff;
            transform: translateY(-3px);
        }

        hr {
            border-color: rgba(255, 255, 255, 0.1);
        }

        /* --- Responsive Adjustments --- */
        @media (max-width: 992px) {
            .footer .row>div {
                min-height: auto;
                text-align: center;
            }

            .footer-logo img {
                margin: 0 auto 15px;
            }

            .footer-contact {
                text-align: center;
            }

            .social-links {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .footer {
                text-align: center;
            }

            .footer-links a {
                font-size: 14px;
            }

            .footer-title {
                margin-top: 25px;
            }
        }
    </style>



    <!-- JavaScript for form submission and modal display -->
    <script src="assets/js/jquery-3.6.0.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector(".php-email-form");
            const modal = document.getElementById("messageModal");
            const modalMessage = modal.querySelector(".modal-message");
            const closeButton = modal.querySelector(".close-button");
            const okButton = document.getElementById("okButton");

            let contactData = {};

            const langButton = document.getElementById('langButton');
            let currentLang = '<?php echo $defaultLang; ?>'; // Load default language from PHP session
            const flagImage = langButton.querySelector('img'); // Get the img element

            // Load content based on selected language
            function loadContent(lang) {
                fetch(`data/${lang}/8contact.json?${new Date().getTime()}`)
                    .then(response => response.json())
                    .then(data => {
                        contactData = data.contact;
                        // Update form fields
                        document.querySelector('.contact h2').textContent = contactData.mainText.heading;
                        document.querySelector('.contact span').textContent = contactData.mainText.span;
                        document.querySelector('input[name="name"]').placeholder = contactData.form.name;
                        document.querySelector('input[name="email"]').placeholder = contactData.form.email;
                        document.querySelector('input[name="subject"]').placeholder = contactData.form.subject; // New line for Subject
                        document.querySelector('input[name="contactNumber"]').placeholder = contactData.form.contactNumber;
                        document.querySelector('textarea[name="message"]').placeholder = contactData.form.message;

                        const radioContainer = document.querySelector('.select-number-type');
                        radioContainer.innerHTML = '';
                        contactData.form.contactMethod.options.forEach(option => {
                            radioContainer.innerHTML += `
                            <input type="radio" id="${option.value}" name="contactMethod" value="${option.value}" required>
                            <label for="${option.value}">${option.label}</label>
                        `;
                        });

                        const budgetSelect = document.querySelector('select[name="budget"]');
                        budgetSelect.innerHTML = `<option value="" disabled selected>${contactData.form.budget.placeholder}</option>`;
                        contactData.form.budget.options.forEach(option => {
                            budgetSelect.innerHTML += `<option value="${option}">${option}</option>`;
                        });

                        document.querySelector('.btn-box .btn').textContent = contactData.form.submitButton;
                        okButton.textContent = contactData.modalMessages.okButton;

                        console.log('Content updated for language:', lang);
                    })
                    .catch(error => console.error('Error loading contact data:', error));
            }

            // Load initial content based on detected language
            loadContent(currentLang);

            // Language switcher button click event
            langButton.addEventListener('click', function() {
                currentLang = langButton.getAttribute('data-lang'); // Get the next language to switch to
                loadContent(currentLang); // Load content for the new language
            });

            // Form submission event
            form.addEventListener("submit", function(event) {
                event.preventDefault();
                // Clear previous error styles
                const inputs = form.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    input.classList.remove('error');
                });

                let isValid = true;

                // Validate each input field
                const name = form.querySelector('input[name="name"]');
                if (!name.value) {
                    name.classList.add('error');
                    modalMessage.textContent = contactData.form.errors.name; // Error from JSON
                    isValid = false;
                }

                const email = form.querySelector('input[name="email"]');
                if (!email.value || !validateEmail(email.value)) {
                    email.classList.add('error');
                    modalMessage.textContent = !email.value ? contactData.form.errors.email : contactData.modalMessages.invalidEmail;
                    isValid = false;
                }

                const subject = form.querySelector('input[name="subject"]');
                if (!subject.value) {
                    subject.classList.add('error');
                    modalMessage.textContent = contactData.form.errors.subject; // Error from JSON
                    isValid = false;
                }

                const contactMethod = form.querySelector('input[name="contactMethod"]:checked');
                if (!contactMethod) {
                    modalMessage.textContent = contactData.form.errors.contactMethod; // Error from JSON
                    isValid = false;
                }

                const contactNumber = form.querySelector('input[name="contactNumber"]');
                if (!contactNumber.value) {
                    contactNumber.classList.add('error');
                    modalMessage.textContent = contactData.form.errors.contactNumber; // Error from JSON
                    isValid = false;
                }

                const budget = form.querySelector('select[name="budget"]');
                if (!budget.value) {
                    budget.classList.add('error');
                    modalMessage.textContent = contactData.form.errors.budget; // Error from JSON
                    isValid = false;
                }

                const message = form.querySelector('textarea[name="message"]');
                if (!message.value) {
                    message.classList.add('error');
                    modalMessage.textContent = contactData.form.errors.message; // Error from JSON
                    isValid = false;
                }

                // If not valid, show modal and exit
                if (!isValid) {
                    modal.style.display = "flex";
                    return; // Exit the function to prevent form submission
                }

                // Show loading spinner and disable body
                document.getElementById("formLoadingSpinner").style.display = "flex"; // Show spinner
                document.body.classList.add("loading"); // Add loading class

                const formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: form.action,
                    data: formData,
                    success: function(response) {
                        let jsonResponse;
                        try {
                            jsonResponse = JSON.parse(response);
                        } catch (e) {
                            console.error("Failed to parse JSON response:", e);
                            jsonResponse = {
                                status: "error"
                            };
                        }

                        // Use contactData to display messages dynamically
                        if (jsonResponse.status === "success") {
                            modalMessage.classList.remove("error");
                            modalMessage.classList.add("success");
                            modalMessage.textContent = contactData.modalMessages.success; // Success message
                            form.reset(); // Clear the form
                        } else {
                            modalMessage.classList.remove("success");
                            modalMessage.classList.add("error");
                            modalMessage.textContent = contactData.modalMessages.error; // Error message
                        }
                        modal.style.display = "flex";
                    },
                    error: function() {
                        modalMessage.classList.remove("success");
                        modalMessage.classList.add("error");
                        modalMessage.textContent = contactData.modalMessages.error; // Error message
                        modal.style.display = "flex";
                    },
                    complete: function() {
                        // Hide loading spinner and enable body
                        document.getElementById("formLoadingSpinner").style.display = "none"; // Hide spinner
                        document.body.classList.remove("loading"); // Remove loading class
                    }
                });
            });

            // Helper function to validate email format
            function validateEmail(email) {
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return regex.test(email);
            }

            // Close modal functionality
            closeButton.addEventListener("click", () => modal.style.display = "none");
            okButton.addEventListener("click", () => modal.style.display = "none");

            // Close modal when clicking outside
            window.addEventListener("click", function(event) {
                if (event.target === modal) modal.style.display = "none";
            });
        });
    </script>


    <!-- script for form select value for budget -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const selectElement = document.querySelector("select[name='budget']");

            selectElement.addEventListener("change", function() {
                // Check if a value has been selected
                if (this.value) {
                    this.style.color = "#292e33"; // Change the text color to red
                } else {
                    this.style.color = ""; // Reset to the default color if no selection
                }
            });
        });
    </script>


    <!-- for flags/lang selection from headder -->
    <script>
        // <!-- loader spinner -->
        window.addEventListener("load", function() {
            // Hide loader after page load
            setTimeout(function() {
                document.getElementById("loader").style.display = "none";

                // Start slider animation after loader disappears
                const slider = document.querySelector('.fnc-slider');
                slider.classList.add('start-slider'); // Custom class to trigger slider

            }, 1000); // Loader visible for 1 second after page load
        });
    </script>


    <!-- for landscape/portrait resize in rotate mode n devices -->
    <script>
        window.addEventListener("resize", function() {
            // You can add logic here if needed
            // For example, you can adjust styles based on the window width
            if (window.innerWidth > window.innerHeight) {
                // Landscape orientation
                document.body.classList.add('landscape');
            } else {
                // Portrait orientation
                document.body.classList.remove('landscape');
            }
        });
    </script>


    <!-- script for slider and contents animations effects -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const navBgs = document.querySelectorAll('.fnc-nav__bg');
            const controls = document.querySelectorAll('.fnc-nav__control');
            const progressBars = document.querySelectorAll('.fnc-nav__control-progress'); // Select progress bars
            const slides = document.querySelectorAll('.fnc-slide'); // Select slides for heading/subheading animations
            const logos = document.querySelectorAll(".fnc-slide__logo"); // Select all logos


            let currentIndex = 0; // Track the current set of visible buttons
            let currentSlideIndex = 0; // Track the current slide
            const buttonsPerSlide = 4; // Number of buttons to show at a time
            const slideDuration = 8000; // Slide duration (5 seconds)
            let slideInterval;

            // Helper functions to add/remove classes
            function removeClasses(logo, animations) {
                logo.classList.remove(...animations);
            }

            function addClasses(logo, animations) {
                logo.classList.add(...animations);
            }

            function animateLogos(index) {
                logos.forEach((logo, i) => {
                    const animations = ['zoom-in']; // Define the animations for each logo
                    removeClasses(logo, animations);
                    addClasses(logo, animations); // Apply animations

                    setTimeout(() => {
                        removeClasses(logo, animations); // Remove after a set time
                    }, 2000); // Adjust this timing if needed
                });
            }


            // ---- First Script Functionality ----
            function updateBackgroundButtons() {
                const totalButtons = navBgs.length;
                const totalSlides = Math.ceil(totalButtons / buttonsPerSlide);
                const offset = (currentIndex * 100) / totalSlides; // Calculate offset based on currentIndex
            }

            function resetProgressBars() {
                progressBars.forEach((progressBar) => {
                    progressBar.style.transform = 'scaleX(0)';
                    progressBar.style.transition = 'none'; // Temporarily remove the transition effect
                });
            }

            function startProgressBar(index) {
                const progressBar = controls[index].querySelector('.fnc-nav__control-progress');
                setTimeout(() => {
                    progressBar.style.transition = `transform ${slideDuration}ms linear`; // Correct slide duration
                    progressBar.style.transform = 'scaleX(1)'; // Start the progress bar
                }, 50); // Small delay to ensure the reset is properly applied
            }

            function updateVisibleButtons() {
                const totalButtons = controls.length; // Get the total number of controls
                controls.forEach((control, index) => {
                    if (window.innerWidth > 761) {
                        control.style.display = 'block'; // Show all buttons for large screens
                    } else {
                        // Correct condition for showing buttons
                        if (index >= currentIndex * buttonsPerSlide && index < (currentIndex + 1) * buttonsPerSlide) {
                            control.style.display = 'block'; // Show buttons in the current set
                        } else {
                            control.style.display = 'none'; // Hide the rest
                        }
                    }
                });

                // ** Reset and Start Progress for the First Button in the New Set **
                const firstVisibleButtonIndex = currentIndex * buttonsPerSlide;
                resetProgressBars(); // Ensure all progress bars are reset
                startProgressBar(firstVisibleButtonIndex); // Start the progress bar for the first button in the new set
            }


            function goToNextSet() {
                const totalButtons = navBgs.length;
                const totalSlides = Math.ceil(totalButtons / buttonsPerSlide);

                if (currentIndex < totalSlides - 1) {
                    currentIndex++;
                } else {
                    currentIndex = 0; // Reset to the first set when the last set is reached
                }

                updateVisibleButtons(); // Update visible buttons
                updateBackgroundButtons(); // Update background buttons
            }

            // Activate the first slide when the page loads
            function activateFirstSlide() {
                controls[0].classList.add('m--active-control'); // Mark the first control as active
                setTimeout(() => {
                    activateSlide(0); // Trigger the animations for the first slide with a slight delay
                }, 100); // Add a slight delay to ensure all elements are ready
            }


            // Function to reset and trigger animations on the current slide
            function activateSlide(index) {
                slides.forEach((slide, i) => {
                    // Remove active class and hide slides
                    slide.classList.remove('m--active-slide', 'fade-in');
                    slide.classList.add('fade-out');


                    const heading = slide.querySelector('.fnc-slide__heading');
                    const subheading = slide.querySelector('.fnc-slide__subheading');

                    heading.classList.remove('active');
                    subheading.classList.remove('active');
                    slide.style.opacity = '0'; // Hide slide
                });

                // Force reflow to reset animations
                void slides[index].offsetWidth;


                // Add active class and fade-in effect to the current slide
                slides[index].classList.remove('fade-out');

                // Add a slight delay before showing the slide to ensure the fade-in effect applies properly
                setTimeout(() => {
                    slides[index].classList.add('m--active-slide', 'fade-in');
                    slides[index].style.opacity = '1'; // Show slide

                    const activeHeading = slides[index].querySelector('.fnc-slide__heading');
                    const activeSubheading = slides[index].querySelector('.fnc-slide__subheading');

                    // Reset and reapply animations
                    setTimeout(() => {
                        activeHeading.classList.add('active');
                    }, 700);

                    setTimeout(() => {
                        activeSubheading.classList.add('active');
                    }, 1000);
                }, 100); // Adding a short delay before fade-in to avoid instant flashing

                currentSlideIndex = index; // Update the current index
                // Trigger logo animation immediately after slide is active
                // animateLogos(index);
            }


            function goToNextSlide() {
                resetProgressBars();
                controls.forEach((btn) => btn.classList.remove('m--active-control'));

                currentSlideIndex++;
                if (currentSlideIndex >= navBgs.length) {
                    currentSlideIndex = 0; // Loop back to the first slide
                }

                controls[currentSlideIndex].classList.add('m--active-control');
                startProgressBar(currentSlideIndex);

                activateSlide(currentSlideIndex); // Trigger heading/subheading animations

                // Trigger logo animation after the slide is fully visible
                setTimeout(() => {
                    animateLogos(currentSlideIndex);
                }, 200); // Small delay to sync with slide fade-in

                // Go to next set of buttons if needed
                if (currentSlideIndex >= (currentIndex + 1) * buttonsPerSlide) {
                    goToNextSet();
                }
                // If at the start of the list, loop back to the first set
                if (currentSlideIndex === 0) {
                    currentIndex = 0;
                    updateVisibleButtons();
                }
            }

            function startSlideProgression() {
                slideInterval = setInterval(goToNextSlide, slideDuration);
            }

            controls.forEach((control, index) => {
                control.addEventListener('click', () => {
                    clearInterval(slideInterval); // Stop auto progression

                    controls.forEach((btn) => btn.classList.remove('m--active-control'));
                    control.classList.add('m--active-control');

                    resetProgressBars(); // Reset progress bars before manually selecting

                    currentSlideIndex = index;

                    currentIndex = Math.floor(index / buttonsPerSlide); // Update current index
                    updateVisibleButtons();
                    updateBackgroundButtons();

                    startProgressBar(currentSlideIndex);
                    activateSlide(currentSlideIndex);

                    // Trigger the logo animation immediately after manual selection
                    // animateLogos(currentSlideIndex);

                    startSlideProgression(); // Restart auto progression
                });
            });

            updateVisibleButtons();
            updateBackgroundButtons();
            startSlideProgression();

            const nextButton = document.querySelector('.next-button');
            const prevButton = document.querySelector('.prev-button');

            if (nextButton) {
                nextButton.addEventListener('click', goToNextSet);
            }

            if (prevButton) {
                prevButton.addEventListener('click', () => {
                    currentIndex = currentIndex > 0 ? currentIndex - 1 : Math.ceil(navBgs.length / buttonsPerSlide) - 1;
                    updateVisibleButtons();
                    updateBackgroundButtons();
                });
            }


            activateFirstSlide(); // Ensure the first slide is activated on load
        });
    </script>

    <!-- script for offer's slides -->
    <script>
        // Function to reapply hover functionality
        function applyHoverFunctionality() {
            const main1 = document.querySelector('.main1');
            const firstUl = main1.querySelector('ul:first-of-type'); // Only target the first ul
            const firstListItem = firstUl.querySelector('li:first-child');
            const slideTitle = firstListItem.querySelector('.slidetitle');
            const description = firstListItem.querySelector('.description');

            // Function to show the title and description of the first list item
            function showFirstItemDetails() {
                slideTitle.style.opacity = '1';
                description.style.opacity = '1';
            }

            // Function to hide the title and description of the first list item
            function hideFirstItemDetails() {
                slideTitle.style.opacity = '1';
                description.style.opacity = '0';
            }

            // Mouse enter event for the main container
            main1.addEventListener('mouseenter', () => {
                hideFirstItemDetails();
            });

            // Mouse leave event for the main container
            main1.addEventListener('mouseleave', () => {
                hideFirstItemDetails();
            });

            // Mouse move event for the document
            document.addEventListener('mousemove', (event) => {
                const {
                    target
                } = event;

                // If cursor is not on any of the list items
                if (!target.closest('ul')) {
                    document.body.classList.add('body-no-hover');
                    showFirstItemDetails();
                } else {
                    document.body.classList.remove('body-no-hover');
                    // Hide description only if not on the first list item
                    if (!firstListItem.contains(target)) {
                        hideFirstItemDetails();
                    }
                }
            });

            // Ensure first item shows details on hover
            firstListItem.addEventListener('mouseenter', showFirstItemDetails);
            firstListItem.addEventListener('mouseleave', hideFirstItemDetails);

            // Target all other UL lists for normal behavior
            const allUlLists = document.querySelectorAll('.main1 ul');
            allUlLists.forEach((ul, index) => {
                if (index > 0) { // Skip first UL list
                    const listItems = ul.querySelectorAll('li');
                    listItems.forEach((li) => {
                        li.addEventListener('mouseenter', () => {
                            // Responsive width based on screen size
                            const screenWidth = window.innerWidth;
                            if (screenWidth >= 7680) {
                                li.style.width = '2575px';
                            } else if (screenWidth >= 3840 && screenWidth < 7680) {
                                li.style.width = '1240px';
                            } else if (screenWidth >= 1920 && screenWidth < 3840) {
                                li.style.width = '750px';
                            } else {
                                li.style.width = '610px';
                            }

                            // Set all other elements in the list to responsive width based on screen size
                            listItems.forEach((otherLi) => {
                                if (otherLi !== li) {
                                    if (screenWidth >= 7680) {
                                        otherLi.style.width = '570px';
                                    } else if (screenWidth >= 3840 && screenWidth < 7680) {
                                        otherLi.style.width = '300px';
                                    } else if (screenWidth >= 1920 && screenWidth < 3840) {
                                        otherLi.style.width = '130px';
                                    } else {
                                        otherLi.style.width = '100px';
                                    }
                                }
                            });
                        });

                        li.addEventListener('mouseleave', () => {
                            // Reset all elements to their default width based on screen size
                            const screenWidth = window.innerWidth;
                            listItems.forEach((otherLi) => {
                                if (screenWidth >= 7680) {
                                    otherLi.style.width = '800px';
                                } else if (screenWidth >= 3840 && screenWidth < 7680) {
                                    otherLi.style.width = '350px';
                                } else if (screenWidth >= 1920 && screenWidth < 3840) {
                                    otherLi.style.width = '155px';
                                } else {
                                    otherLi.style.width = '135px';
                                }
                            });
                        });
                    });
                }
            });
        }

        // Initial application of hover functionality on DOMContentLoaded
        document.addEventListener('DOMContentLoaded', applyHoverFunctionality);
    </script>


    <script src="assets/js/slider-script.js"></script>
    <script src="assets/js/script.js"></script>

</body>

</html>