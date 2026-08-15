<?php

$currentPage = basename($_SERVER['PHP_SELF']);

?>

<style>

.vr-navbar {
    position: sticky;
    top: 0;
    z-index: 9999;

    width: 100%;

    background: rgba(255,255,255,.96);

    backdrop-filter: blur(12px);

    border-bottom: 1px solid #e8ebef;

    font-family: 'Inter', Arial, sans-serif;
}

.vr-navbar-inner {
    width: min(1200px, 92%);

    min-height: 72px;

    margin: auto;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 25px;
}


/* LOGO */

.vr-logo {
    display: flex;

    align-items: center;

    flex-shrink: 0;

    text-decoration: none;
}

.vr-logo img {
    width: 105px;

    height: auto;

    display: block;
}


/* NAV LINKS */

.vr-nav-links {
    display: flex;

    align-items: center;

    gap: 7px;

    list-style: none;

    margin: 0;
    padding: 0;
}

.vr-nav-links a {
    position: relative;

    display: flex;

    align-items: center;

    gap: 7px;

    padding: 10px 13px;

    border-radius: 7px;

    color: #4f5b6b;

    text-decoration: none;

    font-size: 12px;

    font-weight: 600;

    transition: .25s;
}

.vr-nav-links a:hover {
    color: #071525;

    background: #f4f6f8;
}

.vr-nav-links a.active {
    color: #062b63;

    background: #eef4fb;
}

.vr-nav-links a.active::after {
    content: "";

    position: absolute;

    bottom: -1px;

    left: 13px;
    right: 13px;

    height: 2px;

    background: #d6a928;

    border-radius: 5px;
}


/* BOOK NOW */

.vr-book-btn {
    display: inline-flex !important;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 11px 17px !important;

    background: #062b63 !important;

    color: white !important;

    border-radius: 7px !important;

    margin-left: 5px;
}

.vr-book-btn:hover {
    background: #d6a928 !important;

    color: #071525 !important;
}

.vr-book-btn.active::after {
    display: none;
}


/* MOBILE BUTTON */

.vr-menu-toggle {
    display: none;

    border: none;

    background: transparent;

    color: #071525;

    font-size: 21px;

    cursor: pointer;

    padding: 8px;
}


/* MOBILE */

@media(max-width: 800px) {

    .vr-navbar-inner {
        min-height: 65px;
    }

    .vr-logo img {
        width: 90px;
    }

    .vr-menu-toggle {
        display: block;
    }

    .vr-nav-links {
        position: absolute;

        top: 65px;

        left: 0;
        right: 0;

        display: none;

        flex-direction: column;

        align-items: stretch;

        gap: 3px;

        padding: 12px;

        background: white;

        border-bottom: 1px solid #e8ebef;

        box-shadow:
            0 12px 25px rgba(0,0,0,.08);
    }

    .vr-nav-links.show {
        display: flex;
    }

    .vr-nav-links a {
        padding: 13px 15px;
    }

    .vr-book-btn {
        margin-left: 0;
    }

}

</style>


<nav class="vr-navbar">

    <div class="vr-navbar-inner">


        <!-- LOGO -->

        <a
            href="index.php"
            class="vr-logo"
        >

            <img
                src="assets/images/vr-hotels-logo.png"
                alt="VR HOTELS"
            >

        </a>


        <!-- NAVIGATION -->

        <ul
            class="vr-nav-links"
            id="vrNavLinks"
        >


            <li>

                <a
                    href="index.php"
                    class="<?php
                        echo $currentPage === 'index.php'
                            ? 'active'
                            : '';
                    ?>"
                >

                    <i class="fa-solid fa-house"></i>

                    Home

                </a>

            </li>


            <li>

                <a
                    href="hotels.php"
                    class="<?php
                        echo $currentPage === 'hotels.php'
                            ? 'active'
                            : '';
                    ?>"
                >

                    <i class="fa-solid fa-hotel"></i>

                    Hotels

                </a>

            </li>


            <li>

                <a
                    href="about.php"
                    class="<?php
                        echo $currentPage === 'about.php'
                            ? 'active'
                            : '';
                    ?>"
                >

                    <i class="fa-solid fa-circle-info"></i>

                    About

                </a>

            </li>


            <li>

                <a
                    href="contact.php"
                    class="<?php
                        echo $currentPage === 'contact.php'
                            ? 'active'
                            : '';
                    ?>"
                >

                    <i class="fa-solid fa-envelope"></i>

                    Contact

                </a>

            </li>


            <li>

                <a
                    href="hotels.php"
                    class="vr-book-btn"
                >

                    <i class="fa-solid fa-calendar-check"></i>

                    Book Now

                </a>

            </li>


        </ul>


        <!-- MOBILE MENU -->

        <button
            type="button"
            class="vr-menu-toggle"
            id="vrMenuToggle"
            aria-label="Open Menu"
        >

            <i class="fa-solid fa-bars"></i>

        </button>


    </div>

</nav>


<script>

const vrMenuToggle =
    document.getElementById("vrMenuToggle");

const vrNavLinks =
    document.getElementById("vrNavLinks");

if (vrMenuToggle && vrNavLinks) {

    vrMenuToggle.addEventListener(
        "click",
        function () {

            vrNavLinks.classList.toggle("show");

            const icon =
                vrMenuToggle.querySelector("i");

            if (
                vrNavLinks.classList.contains("show")
            ) {

                icon.classList.remove(
                    "fa-bars"
                );

                icon.classList.add(
                    "fa-xmark"
                );

            } else {

                icon.classList.remove(
                    "fa-xmark"
                );

                icon.classList.add(
                    "fa-bars"
                );

            }

        }
    );

}

</script>