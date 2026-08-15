<?php
include("includes/db.php");
include("includes/header.php");
include("includes/navbar.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>About Us | VR HOTELS</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fff;
    color: #172033;
}


/* HERO */

.about-hero {
    min-height: 55vh;

    display: flex;
    align-items: center;
    justify-content: center;

    text-align: center;

    padding: 80px 20px;

    background:
        linear-gradient(
            rgba(4,18,34,.75),
            rgba(4,18,34,.75)
        ),
        url("assets/images/default-hotel.jpg")
        center/cover no-repeat;
}

.about-hero-content {
    max-width: 750px;
    color: white;
}

.about-hero small {
    color: #d6a928;
    font-size: 11px;
    letter-spacing: 4px;
    font-weight: bold;
}

.about-hero h1 {
    font-size: clamp(38px, 6vw, 70px);
    margin: 15px 0;
}

.about-hero p {
    color: #e0e5eb;
    line-height: 1.8;
    font-size: 15px;
}


/* MAIN */

.about-section {
    width: min(1100px, 90%);
    margin: auto;
    padding: 80px 0;
}

.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.about-image img {
    width: 100%;
    height: 430px;
    object-fit: cover;
    border-radius: 18px;
}

.about-content small {
    color: #d6a928;
    font-weight: bold;
    letter-spacing: 3px;
    font-size: 10px;
}

.about-content h2 {
    font-size: 38px;
    margin: 12px 0 20px;
    color: #071525;
}

.about-content p {
    color: #697586;
    line-height: 1.8;
    font-size: 14px;
}


/* CARDS */

.features {
    background: #f7f8fa;
    padding: 80px 0;
}

.features-inner {
    width: min(1100px, 90%);
    margin: auto;
}

.section-title {
    text-align: center;
    margin-bottom: 45px;
}

.section-title small {
    color: #d6a928;
    font-size: 10px;
    letter-spacing: 3px;
    font-weight: bold;
}

.section-title h2 {
    font-size: 35px;
    margin: 12px 0;
}

.cards {
    display: grid;
    grid-template-columns:
        repeat(3, 1fr);
    gap: 22px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 14px;
    border: 1px solid #e7ebef;
    transition: .3s;
}

.card:hover {
    transform: translateY(-7px);
    box-shadow:
        0 15px 40px rgba(0,0,0,.08);
}

.card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #071525;
    color: #d6a928;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 20px;

    margin-bottom: 20px;
}

.card h3 {
    margin-bottom: 10px;
    font-size: 17px;
}

.card p {
    color: #718096;
    font-size: 12px;
    line-height: 1.7;
}


/* CTA */

.cta {
    width: min(1100px, 90%);
    margin: 80px auto;

    padding: 55px 40px;

    border-radius: 20px;

    background: #071525;

    text-align: center;

    color: white;
}

.cta h2 {
    font-size: 32px;
    margin-bottom: 12px;
}

.cta p {
    color: #bfc8d5;
    font-size: 13px;
    margin-bottom: 25px;
}

.cta a {
    display: inline-block;

    background: #d6a928;
    color: #071525;

    padding: 13px 24px;

    border-radius: 7px;

    text-decoration: none;

    font-size: 11px;

    font-weight: bold;
}

.cta a:hover {
    background: white;
}


/* MOBILE */

@media(max-width: 750px) {

    .about-grid {
        grid-template-columns: 1fr;
    }

    .about-image img {
        height: 300px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .about-content h2 {
        font-size: 30px;
    }

}

</style>

</head>


<body>


<section class="about-hero">

    <div class="about-hero-content">

        <small>
            WELCOME TO VR HOTELS
        </small>

        <h1>
            Stay Somewhere
            Worth Remembering.
        </h1>

        <p>
            Discover comfortable stays, trusted hotels
            and memorable experiences with VR HOTELS.
            We make finding and booking your perfect
            stay simple.
        </p>

    </div>

</section>



<section class="about-section">

    <div class="about-grid">


        <div class="about-image">

            <img
                src="assets/images/default-hotel.jpg"
                alt="VR Hotels"
            >

        </div>


        <div class="about-content">

            <small>
                ABOUT VR HOTELS
            </small>

            <h2>
                Your Stay.
                Our Priority.
            </h2>

            <p>
                VR HOTELS is designed to make hotel
                discovery and booking easier for travellers.
                From comfortable budget stays to premium
                properties, we bring different accommodation
                options together in one convenient platform.
            </p>

            <p>
                Our goal is simple — help you find the right
                hotel, understand what it offers and make
                your booking experience smooth and reliable.
            </p>

        </div>


    </div>

</section>



<section class="features">

    <div class="features-inner">


        <div class="section-title">

            <small>
                WHY VR HOTELS
            </small>

            <h2>
                Everything You Need
            </h2>

        </div>


        <div class="cards">


            <div class="card">

                <div class="card-icon">
                    🏨
                </div>

                <h3>
                    Curated Hotels
                </h3>

                <p>
                    Explore a collection of hotels with
                    useful details, images, prices and
                    availability.
                </p>

            </div>


            <div class="card">

                <div class="card-icon">
                    🔎
                </div>

                <h3>
                    Easy Discovery
                </h3>

                <p>
                    Find hotels based on your preferred
                    location, price and stay requirements.
                </p>

            </div>


            <div class="card">

                <div class="card-icon">
                    ✨
                </div>

                <h3>
                    Better Experience
                </h3>

                <p>
                    A simple and clean booking experience
                    designed around travellers.
                </p>

            </div>


        </div>


    </div>

</section>



<section class="cta">

    <h2>
        Ready to Find Your Stay?
    </h2>

    <p>
        Explore our hotels and discover your next
        comfortable stay.
    </p>

    <a href="hotels.php">
        Explore Hotels →
    </a>

</section>


</body>

</html>