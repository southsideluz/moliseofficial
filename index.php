<?php require_once __DIR__ . '/auth.php'; $loggedInUser = current_user(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.min.css">
    <link rel="stylesheet" href="site-pages.css">
    <link rel="stylesheet" href="brand-theme.css">
    <title>Molise Campgrounds</title>

    <script src="shared-site.js" defer></script>
</head>
<body class="site-page">
<header class="header site-page-header">
    <div class="container">
        <nav class="nav" id="navigation" aria-label="Main navigation">
            <div class="nav-wrapper">
                <a href="index.php" class="app-logo">Molise Campgrounds</a>
                <ul class="menu">
                    <li class="menu__item">
                        <a href="index.php" class="menu__link menu__link--active" aria-current="page">Home</a>
                    </li>
                    <li class="menu__item">
                        <a href="explore.html" class="menu__link">Explore Molise</a>
                    </li>
                    <li class="menu__item">
                        <a href="stay.html" class="menu__link">How to Stay</a>
                    </li>
                    <li class="menu__item">
                        <a href="festival.html" class="menu__link">Festivals</a>
                    </li>
                    <li class="menu__item">
                        <a href="contact.html" class="menu__link">Contact</a>
                    </li>
                    <li class="menu__item">
                        <a href="book.php" class="menu__link">Book Now</a>
                    </li>
                </ul>
            </div>
            <div class="nav__links">
                <?php if ($loggedInUser !== null): ?>
                <a href="#" class="nav__link"><?= escape_html($loggedInUser) ?></a>
                <a href="logout.php" class="nav__link nav__link--border">Log Out</a>
                <?php else: ?>
                <a href="login.php" class="nav__link">Sign up</a>
                <a href="signin.php" class="nav__link nav__link--border">Sign In</a>
                <?php endif; ?>
            </div>
        </nav>
        <div class="header-content">
            <h1 class="header-content__title">
                Welcome to Molise!
            </h1>
            <p class="header-content__caption">
                Discover the landscapes, villages, food, and outdoor adventures of Molise, Italy. Find inspiration for a memorable stay and plan your next escape.
            </p>
            <a href="explore.html" class="header-content__link btn">Discover</a>
        </div>
    </div>
</header>
<main class="main">
        <section class="activity-preview container" aria-labelledby="activities-heading">
            <h2 id="activities-heading">Find Your Molise Adventure</h2>
            <p class="activity-preview__intro">From quiet trails to historic streets, Molise offers room to slow down and find something new around every corner.</p>
            <div class="activity-grid">
                <article class="activity-card">
                    <div class="image-placeholder" role="img" aria-label="Placeholder for a Molise hiking trail photograph"><img src="images/Bartram-Trail-to-Rabun-Bald-Hiking-in-Georgia.jpg"></div>
                    <div class="activity-card__body">
                        <h3>Walk the countryside</h3>
                        <p>Follow peaceful paths through rolling hills, open fields, and mountain scenery, with time to pause and take in the landscape.</p>
                    </div>
                </article>
                <article class="activity-card">
                    <div class="image-placeholder" role="img" aria-label="Placeholder for a historic Molise village photograph"><img src="images/AKJEDrN7rYbLYCKqGzIrG5gaekiTboZ1rOzTKyxY.jpg"></div>
                    <div class="activity-card__body">
                        <h3>Explore local villages</h3>
                        <p>Wander stone lanes, discover local history, and enjoy the welcoming atmosphere of Molise's small towns and villages.</p>
                    </div>
                </article>
                <article class="activity-card">
                    <div class="image-placeholder" role="img" aria-label="Placeholder for a local food experience photograph"><img src="images/1496962738108.jpg" width="300" height="400"></div>
                    <div class="activity-card__body">
                        <h3>Taste the region</h3>
                        <p>Make a meal part of the journey with regional ingredients and traditional flavors, from a relaxed lunch to a village festival.</p>
                    </div>
                </article>
            </div>
            <a href="explore.html" class="page-button">Learn More</a>
        </section>
        <section class="destinations">
            <h2 class="destinations__title">
                Explore Destinations & Activities
            </h2>
            <div class="destinations__places">
                <div class="place">
                    <div class="place__banner">
                        <img src="images/1235272.jpg" alt="" class="place__img">
                        <div class="place__like">
                            
                                <path id="Path_955" data-name="Path 955" d="M15.822,8.979v.029H4V-2.1A5.915,5.915,0,0,1,9.912-7.841a5.913,5.913,0,0,1,5.849,5.049,5.912,5.912,0,0,1,.061,11.772Z" transform="translate(2.716 20.496) rotate(-45)" fill="#fff" stroke="#e76f51"/>
                            </svg>
                        </div>
                        
                    </div>
                    <h3 class="place__title">Woodland Campsite </h3>
                
                    <a href="#" class="btn place__link">Read more</a>
                </div>
                <div class="place">
                    <div class="place__banner">
                        <img src="images/Bacchi-Ranch-Camping-View-1.jpg" alt="" class="place__img">
                        <div class="place__like">

                                <path id="Path_955" data-name="Path 955" d="M15.822,8.979v.029H4V-2.1A5.915,5.915,0,0,1,9.912-7.841a5.913,5.913,0,0,1,5.849,5.049,5.912,5.912,0,0,1,.061,11.772Z" transform="translate(2.716 20.496) rotate(-45)" fill="#fff" stroke="#e76f51"/>
                            </svg>
                        </div>
                       
                    </div>
                    <h3 class="place__title">Riverside Tent Site</h3>
                    <a href="#" class="btn place__link">Read more</a>
                </div>
                <div class="place">
                    <div class="place__banner">
                        <img src="images/615536116.jpg" alt="" class="place__img">
                        <div class="place__like">
                        
                                <path id="Path_955" data-name="Path 955" d="M15.822,8.979v.029H4V-2.1A5.915,5.915,0,0,1,9.912-7.841a5.913,5.913,0,0,1,5.849,5.049,5.912,5.912,0,0,1,.061,11.772Z" transform="translate(2.716 20.496) rotate(-45)" fill="#fff" stroke="#e76f51"/>
                            </svg>
                        </div>
                        <
                    </div>
                    <h3 class="place__title">Tiny Cabin in the Mountain</h3>

                    <a href="#" class="btn place__link">Read more</a>
                </div>
               
            </div>
            <a href="#" class="btn destinations__btn">View all</a>
        </section>
        <section class="newsletter">
            <div class="newsletter__content">
                <h2 class="newsletter__title">Stay in Touch with Molise!</h2>
                <p class="newsletter__caption">Get updates on the latest events, news, and special offers delivered straight to your inbox.</p>
                <form id="newsletterForm" class="newsletter__form">
                    <div class="newsletter__email-box">
                        <svg class="newsletter__email-icon" xmlns="http://www.w3.org/2000/svg" width="24.242" height="17.746" viewBox="0 0 24.242 17.746">
                            <path id="Path_908" data-name="Path 908" d="M26.215,17.058H8.027A3.03,3.03,0,0,0,5,20.085V31.777A3.031,3.031,0,0,0,8.027,34.8H26.215a3.031,3.031,0,0,0,3.027-3.027V20.085A3.03,3.03,0,0,0,26.215,17.058Zm-18.188.857H26.215a2.168,2.168,0,0,1,1.829,1.007l-9.328,8.81a2.354,2.354,0,0,1-3.189,0L6.2,18.923A2.169,2.169,0,0,1,8.027,17.915ZM5.878,32.062a2.207,2.207,0,0,1-.021-.285V20.085a2.163,2.163,0,0,1,.021-.285l6.491,6.131Zm20.337,1.885H8.027A2.168,2.168,0,0,1,6.2,32.94l6.8-6.419,1.944,1.835a3.22,3.22,0,0,0,4.366,0l1.943-1.835,6.8,6.418A2.167,2.167,0,0,1,26.215,33.947Zm2.169-13.862V31.777a2.2,2.2,0,0,1-.021.285l-6.491-6.131L28.364,19.8A2.251,2.251,0,0,1,28.384,20.085Z" transform="translate(-5 -17.058)" fill="#8d8d8d"/>
                        </svg>
                        <input type="email" class="newsletter__input" id="newsletterEmail" placeholder="Email Address" required>
                        <button class="newsletter__submit" type="submit" aria-label="Sign up for newsletter">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24.162" height="18.23" viewBox="0 0 24.162 18.23">
                                <path id="Path_909" data-name="Path 909" d="M9.778,15.82,6.954,17.7a.55.55,0,0,1-.816-.439V13.121l11.546-8.66L3.88,11.8.3,9.356A.748.748,0,0,1,.491,8.039L23.709-.37c.314-.126.565.251.377.565L13.606,17.514a.773.773,0,0,1-1.067.188Z" transform="translate(0.012 0.395)" fill="#fff" fill-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
            <div class="newsletter__banner">
                <img src="images/tent.png" alt="" class="newsletter__img">
            </div>
        </section>
</main>
<footer class="site-footer">
    <div class="container">
        <div class="site-footer__inner">
            <div class="site-footer__about">
                <h2>Molise Campgrounds</h2>
                <p>Find inspiration for an outdoor escape, explore the region, and plan a stay in Molise.</p>
            </div>
            <nav aria-label="Footer navigation">
                <ul class="site-footer__links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="explore.html">Explore Molise</a></li>
                    <li><a href="stay.html">How to Stay</a></li>
                    <li><a href="festival.html">Festivals</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="book.php">Book Now</a></li>
                </ul>
            </nav>
        </div>
        <p class="site-footer__copy">&copy; Molise Campgrounds</p>
    </div>
</footer>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const newsletterForm = document.getElementById('newsletterForm');
        const newsletterPopup = document.getElementById('newsletterPopup');
        const newsletterEmail = document.getElementById('newsletterEmail');
        const closePopupButton = document.querySelector('.newsletter__popup-close');

        if (!newsletterForm || !newsletterPopup || !newsletterEmail || !closePopupButton) {
            return;
        }

        newsletterForm.addEventListener('submit', function (event) {
            event.preventDefault();

            if (!newsletterForm.checkValidity()) {
                newsletterForm.reportValidity();
                return;
            }

            newsletterForm.reset();
            newsletterPopup.classList.add('is-visible');
            newsletterPopup.setAttribute('aria-hidden', 'false');
        });

        closePopupButton.addEventListener('click', function () {
            newsletterPopup.classList.remove('is-visible');
            newsletterPopup.setAttribute('aria-hidden', 'true');
        });

        newsletterPopup.addEventListener('click', function (event) {
            if (event.target === newsletterPopup) {
                newsletterPopup.classList.remove('is-visible');
                newsletterPopup.setAttribute('aria-hidden', 'true');
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && newsletterPopup.classList.contains('is-visible')) {
                newsletterPopup.classList.remove('is-visible');
                newsletterPopup.setAttribute('aria-hidden', 'true');
            }
        });
    });
</script>
</body>
</html>