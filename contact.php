<?php
//check for thw submit
if (filter_has_var(INPUT_POST, 'submit')) {
    echo 'Sudmitted';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/materialize.min.css">
    <link rel="stylesheet" href="css/material-icons.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel="stylesheet" href="css/style.comp.css">
    <link href="https://fonts.googleapis.com/css?family=Lato:100,300,400,700" rel="stylesheet">
    <link rel="shortcut icon" type="image/png" href="img/favicon.png">
    <title>Digital Wealth &mdash; Contact Us</title>
</head>

<body>
    <!-- Preloader starts -->
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <!-- Preloader ends -->

    <div class="about-header">
        <!-- TradingView Widget BEGIN -->
        <div class="tradingview-widget-container height-60">
            <div class="tradingview-widget-container__widget"></div>
            <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com" rel="noopener" target="_blank"></a></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
                {
                    "symbols": [{
                            "proName": "FOREXCOM:SPXUSD",
                            "title": "S&P 500"
                        },
                        {
                            "proName": "FOREXCOM:NSXUSD",
                            "title": "Nasdaq 100"
                        },
                        {
                            "proName": "FX_IDC:EURUSD",
                            "title": "EUR/USD"
                        },
                        {
                            "proName": "BITSTAMP:BTCUSD",
                            "title": "BTC/USD"
                        },
                        {
                            "proName": "BITSTAMP:ETHUSD",
                            "title": "ETH/USD"
                        }
                    ],
                    "showSymbolLogo": true,
                    "colorTheme": "light",
                    "isTransparent": false,
                    "displayMode": "adaptive",
                    "locale": "en"
                }
            </script>
        </div>
        <!-- TradingView Widget END -->

        <!-- Navigation Starts -->
        <div class="mobile-navigation hide-on-large-only">
            <input type="checkbox" class="mobile-navigation__checkbox" id="mobile-navi-toggle">

            <label for="mobile-navi-toggle" class="mobile-navigation__button">
                <span class="mobile-navigation__icon">&nbsp;</span>
            </label>

            <div class="mobile-navigation__background">&nbsp;</div>

            <div class="mobile-navigation__nav">
                <ul class="mobile-navigation__list">
                    <li class="mobile-navigation__item"><a href="index.html" class="mobile-navigation__link">Home</a></li>
                    <li class="mobile-navigation__item"><a href="about.html" class="mobile-navigation__link">About</a></li>
                    <li class="mobile-navigation__item"><a href="investments.html" class="mobile-navigation__link">Investments</a></li>
                    <li class="mobile-navigation__item"><a href="affiliates.html" class="mobile-navigation__link">Affiliates</a></li>
                    <li class="mobile-navigation__item"><a href="forex.html" class="mobile-navigation__link">Forex</a></li>
                    <li class="mobile-navigation__item"><a href="contact.html" class="mobile-navigation__link">Contact us</a></li>
                </ul>
            </div>
        </div>

        <div class="navi">
            <div class="logo__box">
                <a href="index.html" class="header__logo"><img src="img/logo.png" alt="digitalwealth logo" class="logo"><span class="logo-name hide-on-med-and-down">Digital wealth&trade;</span></a>
            </div>

            <div class="navigation hide-on-med-and-down">
                <ul class="navigation__list">
                    <li class="navigation__item">
                        <a href="index.html" class="navigation__link">Home</a>
                    </li>

                    <li class="navigation__item">
                        <a href="about.html" class="navigation__link">About</a>
                    </li>

                    <li class="navigation__item">
                        <a href="investments.html" class="navigation__link">Investments</a>
                    </li>

                    <li class="navigation__item">
                        <a href="affiliates.html" class="navigation__link">Affiliates</a>
                    </li>

                    <li class="navigation__item">
                        <a href="forex.html" class="navigation__link">Forex</a>
                    </li>

                    <li class="navigation__item">
                        <a href="contact.html" class="navigation__link actived">Contact us</a>
                    </li>

                    <li class="navigation__item">
                        <a href="#" class=" btn-login">login</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="navigator">
            <div class="container">
                <h3>Contact<span>Us</span></h3>
                <a href="index.html">Home</a><i class="ti-angle-right"></i><span>Contact</span><span>Us</span>
            </div>
        </div>
    </div>
    <!-- Navigation Ends -->

    <main>
        <!-- Section Contact Starts -->
        <section class="section-contact">
            <div class="container">
                <div class="u-margin-bottom-big u-center-text">
                    <h2 class="heading__secondary">
                        Get in touch with us
                    </h2>
                    <p class="contact-paragraph">
                        Have any questions? Contact us now and send us a message we will reply as soon as possible </p>
                </div>

                <div class="row">
                    <div class="col s12 l10 onset-l1 offset-l1">
                        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                            <div class="row">
                                <div class="col l5 onset-l1 s12">
                                    <div class="input-field">
                                        <i class="material-icons prefix">person</i>
                                        <input type="text" id="name" name="name" required>
                                        <label for="name">Your Full Name</label>
                                    </div>
                                </div>

                                <div class="col l5 offset-l1 s12">
                                    <div class="input-field">
                                        <i class="material-icons prefix">email</i>
                                        <input type="email" id="email" name="email" required>
                                        <label for="email">Your valid email Address</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col l5 onset-l1">
                                    <div class="input-field">
                                        <i class="material-icons prefix">phone</i>
                                        <input type="text" id="number" name="contact" required>
                                        <label for="number">Your contact number</label>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="input-field">
                                <i class="material-icons prefix">timer</i>
                                <input type="text" id="date" class="datepicker">
                                <label for="date">Schedule a day</label>
                            </div> -->

                            <!-- <div class="input-field">
                                <p>Are you a member of digital wealth?</p>
                                <p>
                                    <label>
                                        <input type="radio" name="member">
                                        <span>Yes</span>
                                    </label>
                                </p>
                                <p>
                                    <label>
                                        <input type="radio" name="member">
                                        <span>No</span>
                                    </label>
                                </p>
                            </div> -->

                            <div class="input-field">
                                <i class="material-icons prefix">comment</i>
                                <input type="text" id="subject" name="subject" required>
                                <label for="subject">Subject</label>
                            </div>

                            <div class="input-field">
                                <i class="material-icons prefix">message</i>
                                <textarea name="message" id="message" class="materialize-textarea"></textarea>
                                <label for="message">Your message</label>
                            </div>

                            <div class="input-field center">
                                <button class="btn-invest">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- Section contact Starts -->
    </main>



    <!-- Footer Starts -->
    <footer class="footer">
        <div class="footer-top">
            <div class="container">
                <div class="row flexxed justify-content-center u-center-text">
                    <div class="col l9 centered">
                        <div class="footer__heading">
                            <span class="footer__heading--subtitle">Subscribe to Digital Wealth</span>
                            <h2 class="footer__heading--title">To Enjoy Exclusive Benefits</h2>
                        </div>
                    </div>
                </div>

                <div class="row flexxed justify-content-center u-center-text">
                    <div class="col l8 m6 centered">
                        <div class="footer-form">
                            <form action="#" class="subscribe-form">
                                <input type="email" name="Subs_email" id="subs_email" placeholder="Enter your Email Address">
                                <button type="submit" class="subs_button">Subscribe</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="row flexxed justify-content-center mb-3">
                    <div class="col l3 m6 s12">
                        <div class="footer__widget">
                            <h3 class="footer__widget--title">About us</h3>
                            <ul class="footer__menu--list">
                                <li class="footer__menu--item">
                                    <a href="about.html" class="footer__menu--link">About</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="contact.html" class="footer__menu--link">Contact us</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="investments.html" class="footer__menu--link">Our Plans</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="affiliates.html" class="footer__menu--link">Affiliate</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col l3 m6 s12">
                        <div class="footer__widget">
                            <h3 class="footer__widget--title">My Account</h3>
                            <ul class="footer__menu--list">
                                <li class="footer__menu--item">
                                    <a href="#" class="footer__menu--link">Manage your Account</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="#" class="footer__menu--link">Deposit</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="#" class="footer__menu--link">Withdrawal</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="#" class="footer__menu--link">Investments</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col l3 m6 s12">
                        <div class="footer__widget">
                            <h3 class="footer__widget--title">Help Center</h3>
                            <ul class="footer__menu--list">
                                <li class="footer__menu--item">
                                    <a href="contact.html" class="footer__menu--link">Direct Contact</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="termsandcondtion.html" class="footer__menu--link">Terms and Conditions</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="whatweoffer.html" class="footer__menu--link">What we offer</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="privacypolicy.html" class="footer__menu--link">Privacy and Policy</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col l3 m6 s12">
                        <div class="footer__widget">
                            <h3 class="footer__widget--title">Contact</h3>
                            <ul class="footer__menu--list">
                                <li class="footer__menu--item">
                                    <a href="#" class="footer__menu--link">76 buglars lane, Manchester, UK</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="#" class="footer__menu--link">96 Ernser Vista Suite 437, liv, UK</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="#" class="footer__menu--link">+442687839709</a>
                                </li>
                                <li class="footer__menu--item">
                                    <a href="#" class="footer__menu--link">hello@digitalwealth.uk</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row flexxed justify-content-center">
                    <div class="col l8 centered">
                        <div class="copyright-text">
                            <p>
                                Copyright &copy; 2021. All rights reserved by <a href="index.html" class="copyright-link">Digital wealth</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Ends -->

    <!-- Back To Top Starts  -->
    <a href="#" id="back-to-top" class="back-to-top"><i class="ti-arrow-up"></i></a>
    <!-- Back To Top Ends  -->

    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/materialize.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        $('.datepicker').datepicker({

        });
    </script>
</body>

</html>