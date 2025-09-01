<style>
    header {
        transition: all 0.3s ease-in-out;
    }

    .header-hidden {
        transform: translateY(-100%);
        opacity: 0;
    }

    .header-white {
        background-color: white !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .header-white a,
    .header-white .header__logo a,
    .header-white .header__menu ul li a,
    .header-white .price {
        color: black !important;
        fill: black !important;
        stroke: black !important;
    }


    .header-white svg {
        color: transparent !important;
        fill: transparent !important;
        stroke: black !important;
    }


    .header-transparent {
        background-color: transparent !important;
        box-shadow: none;
    }

    .header-transparent a,
    .header-transparent .header__logo a,
    .header-transparent .header__menu ul li a,
    .header-transparent .price {
        color: white !important;
        fill: white !important;
        stroke: white !important;
    }


    .header-transparent svg {
        color: transparent !important;
        fill: transparent !important;
        stroke: white !important;
    }
</style>
<!-- Offcanvas Menu Begin -->
<div class="offcanvas-menu-overlay" style="z-index: 1000;"></div>
<div class="offcanvas-menu-wrapper" style="z-index: 1000;">
    <div class="offcanvas__option">
        <div class="offcanvas__links">
            <a href="#">Sign in</a>
            <a href="#">FAQs</a>
        </div>
        <div class="offcanvas__top__hover">
            <span>Usd <i class="arrow_carrot-down"></i></span>
            <ul>
                <li>USD</li>
                <li>EUR</li>
                <li>USD</li>
            </ul>
        </div>
    </div>
    <div class="offcanvas__nav__option">
        <a href="#" class="search-switch"><img src="img/icon/search.png" alt=""></a>
        <a href="#"><img src="img/icon/heart.png" alt=""></a>
        <a href="#"><img src="img/icon/cart.png" alt=""> <span>0</span></a>
        <div class="price">$0.00</div>
    </div>
    <div id="mobile-menu-wrap"></div>
    <div class="offcanvas__text">
        <p>Free shipping, 30-day return or refund guarantee.</p>
    </div>
</div>
<!-- Offcanvas Menu End -->




<!-- Header Section Begin -->
<header class="header position-fixed left-0 top-0 right-0 w-100 bg-transparent" style="z-index: 500;">
    <div class="header__top">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-7">
                    <div class="header__top__left">
                        <p>Free shipping, 30-day return or refund guarantee.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-5">
                    <div class="header__top__right">
                        <div class="header__top__links">
                            <a href="#">Sign in</a>
                            <a href="#">FAQs</a>
                        </div>
                        <div class="header__top__hover">
                            <span>Usd <i class="arrow_carrot-down"></i></span>
                            <ul>
                                <li>USD</li>
                                <li>EUR</li>
                                <li>USD</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-2">
                <div class="header__logo ">
                    <a href="./index.php" class="text-white" style="margin-top: -15px; font-size: 30px;">AZUZA</a>
                </div>
            </div>
            <div class="col-lg-7 col-md-7">
                <nav class="header__menu mobile-menu">
                    <ul>
                        <li><a href="./shop.html">SHOP</a>
                            <ul class="dropdown">
                                <li><a href="./about.html">AZUZA USA</a></li>
                                <li><a href="./shop-details.html">AZUZA USA | Open Box</a></li>
                            </ul>
                        </li>
                        <li><a href="#">ACCESSORIES</a></li>
                        <li><a href="./blog.html"> HERBAL MOLASSES</a></li>
                        <li><a href="./contact.html">SUPPORT</a></li>
                        <li><a href="./contact.html">BLOG</a></li>
                    </ul>
                </nav>
            </div>
            <div class="col-lg-3 col-md-3">
                <div class="header__nav__option">
                    <a href="#" class="search-switch">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" style="height: 25px; color: white; width: 25px;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>

                    </a>
                    <a href="favorite.php">
                        <svg xmlns="http://www.w3.org/2000/svg" style="height: 25px; color: white; width: 25px;"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                        </svg>

                    </a>
                    <a href="shopping-cart.php">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" style="height: 25px; color: white; width: 25px;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>

                        <span class="position-absolute"
                            style="top: -10px; left: 15px; width:20px; height: 20px; background: white; border-radius: 50%; color: black; display: flex; align-items: center; justify-content: center;">0</span>
                    </a>
                    <div class="price">$0.00</div>
                </div>
            </div>
        </div>
        <div class="canvas__open">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                style="height: 25px; color: white; width: 25px;" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>

        </div>
    </div>
</header>
<!-- Header Section End -->