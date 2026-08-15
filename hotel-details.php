<?php

include("includes/db.php");


/* =====================================================
   GET HOTEL ID
===================================================== */

$hotelId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($hotelId <= 0) {
    header("Location: hotels.php");
    exit;
}


/* =====================================================
   FETCH HOTEL
===================================================== */

$sql = "SELECT * FROM hotels WHERE id = ? LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database query error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $hotelId);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("Location: hotels.php");
    exit;
}

$hotel = mysqli_fetch_assoc($result);


/* =====================================================
   HOTEL DATA
===================================================== */

$name = $hotel['name'] ?? 'VR Hotel';

$location = $hotel['location'] ?? 'Tiruchendur';

$price = isset($hotel['price'])
    ? (float)$hotel['price']
    : 0;

$rating = isset($hotel['rating'])
    ? (float)$hotel['rating']
    : 0;

$description = !empty($hotel['description'])
    ? $hotel['description']
    : 'Enjoy a comfortable and memorable stay with VR HOTELS.';


/* =====================================================
   HOTEL IMAGE
===================================================== */

if (
    isset($hotel['image']) &&
    trim($hotel['image']) !== ''
) {

    $imageName = basename($hotel['image']);

    $hotelImage = "uploads/hotels/" . $imageName;

} else {

    $hotelImage = "assets/images/default-hotel.jpg";
}


/* =====================================================
   CHECK IMAGE EXISTS
===================================================== */

$imageFilePath = __DIR__ . "/" . $hotelImage;

if (!file_exists($imageFilePath)) {
    $hotelImage = "assets/images/default-hotel.jpg";
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?php echo htmlspecialchars($name); ?> | VR HOTELS
    </title>


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blue: #062b63;
            --blue-light: #0b4b9c;
            --gold: #d6a928;
            --dark: #071525;
            --text: #182234;
            --muted: #707b8c;
            --border: #e1e6ed;
            --bg: #f5f7fa;
            --white: #ffffff;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }


        /* =========================================
           NAVBAR
        ========================================= */

        .navbar {
            height: 78px;
            background: var(--dark);
        }

        .nav-container {
            width: min(1380px, 92%);
            height: 100%;
            margin: auto;

            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            width: 165px;
        }

        .logo img {
            width: 100%;
            display: block;
        }

        .nav-links {
            display: flex;
            gap: 35px;
        }

        .nav-links a {
            color: rgba(255,255,255,.8);
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .nav-links a:hover {
            color: #f2cf67;
        }

        .login-btn {
            color: white;

            border: 1px solid rgba(255,255,255,.3);

            padding: 10px 17px;

            border-radius: 7px;

            font-size: 12px;

            font-weight: 600;
        }


        /* =========================================
           PAGE
        ========================================= */

        .details-page {
            width: min(1250px, 92%);

            margin: 35px auto 80px;
        }


        /* =========================================
           BACK
        ========================================= */

        .back-btn {
            display: inline-flex;

            align-items: center;

            gap: 8px;

            color: var(--blue);

            font-size: 12px;

            font-weight: 700;

            margin-bottom: 22px;
        }

        .back-btn:hover {
            color: var(--gold);
        }


        /* =========================================
           HOTEL TITLE
        ========================================= */

        .hotel-heading {
            display: flex;

            justify-content: space-between;

            align-items: flex-start;

            gap: 20px;

            margin-bottom: 25px;
        }

        .hotel-heading h1 {
            font-size: 32px;

            color: var(--dark);

            margin-bottom: 10px;
        }

        .hotel-location {
            color: var(--muted);

            font-size: 13px;
        }

        .hotel-location i {
            color: var(--gold);

            margin-right: 5px;
        }

        .rating {
            background: #e9f5e9;

            color: #277734;

            border-radius: 8px;

            padding: 10px 14px;

            white-space: nowrap;
        }

        .rating strong {
            font-size: 16px;
        }

        .rating i {
            color: var(--gold);

            font-size: 11px;
        }


        /* =========================================
           IMAGE
        ========================================= */

        .main-image {
            width: 100%;

            height: 480px;

            border-radius: 16px;

            overflow: hidden;

            background: #ddd;

            position: relative;
        }

        .main-image img {
            width: 100%;

            height: 100%;

            object-fit: cover;

            display: block;
        }

        .image-badge {
            position: absolute;

            left: 20px;

            bottom: 20px;

            background: rgba(0,0,0,.65);

            color: white;

            padding: 9px 14px;

            border-radius: 7px;

            font-size: 11px;
        }


        /* =========================================
           CONTENT GRID
        ========================================= */

        .details-grid {
            display: grid;

            grid-template-columns: 1fr 350px;

            gap: 25px;

            margin-top: 25px;
        }


        /* =========================================
           LEFT CONTENT
        ========================================= */

        .content-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 13px;

            padding: 25px;

            margin-bottom: 20px;
        }

        .content-card h2 {
            font-size: 19px;

            color: var(--dark);

            margin-bottom: 15px;
        }

        .description {
            color: #626d7d;

            font-size: 13px;

            line-height: 1.8;
        }


        /* =========================================
           AMENITIES
        ========================================= */

        .amenities {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 15px;
        }

        .amenity {
            border: 1px solid var(--border);

            border-radius: 8px;

            padding: 13px;

            display: flex;

            align-items: center;

            gap: 10px;

            font-size: 12px;

            color: #4e596a;
        }

        .amenity i {
            color: var(--blue);

            width: 18px;
        }


        /* =========================================
           ROOM
        ========================================= */

        .room-box {
            border: 1px solid var(--border);

            border-radius: 10px;

            padding: 18px;

            display: flex;

            justify-content: space-between;

            align-items: center;
        }

        .room-info h3 {
            font-size: 15px;

            margin-bottom: 7px;
        }

        .room-info p {
            color: var(--muted);

            font-size: 11px;

            line-height: 1.7;
        }

        .room-price {
            text-align: right;

            color: var(--blue);

            font-size: 20px;

            font-weight: 800;
        }

        .room-price span {
            color: var(--muted);

            font-size: 9px;

            font-weight: 400;
        }


        /* =========================================
           BOOKING CARD
        ========================================= */

        .booking-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 13px;

            padding: 23px;

            position: sticky;

            top: 20px;

            box-shadow:
                0 12px 35px rgba(0,0,0,.06);
        }

        .booking-card h3 {
            font-size: 17px;

            margin-bottom: 18px;
        }

        .booking-field {
            border: 1px solid var(--border);

            border-radius: 8px;

            padding: 11px 12px;

            margin-bottom: 10px;
        }

        .booking-field label {
            display: block;

            color: var(--muted);

            font-size: 9px;

            font-weight: 700;

            margin-bottom: 5px;

            text-transform: uppercase;
        }

        .booking-field input,
        .booking-field select {
            width: 100%;

            border: none;

            outline: none;

            font-size: 12px;

            font-family: inherit;

            background: transparent;
        }


        /* =========================================
           PRICE
        ========================================= */

        .booking-price {
            border-top: 1px solid var(--border);

            margin-top: 17px;

            padding-top: 17px;

            display: flex;

            justify-content: space-between;

            align-items: flex-end;
        }

        .booking-price small {
            color: var(--muted);

            font-size: 9px;
        }

        .booking-price strong {
            color: var(--blue);

            font-size: 24px;
        }

        .booking-price span {
            color: var(--muted);

            font-size: 9px;

            font-weight: normal;
        }


        /* =========================================
           BOOK BUTTON
        ========================================= */

        .book-btn {
            width: 100%;

            border: none;

            background: var(--blue);

            color: white;

            padding: 14px;

            border-radius: 8px;

            margin-top: 18px;

            font-size: 12px;

            font-weight: 800;

            cursor: pointer;

            transition: .3s;
        }

        .book-btn:hover {
            background: var(--gold);

            color: var(--dark);
        }


        /* =========================================
           NOTICE
        ========================================= */

        .secure-note {
            text-align: center;

            color: var(--muted);

            font-size: 9px;

            margin-top: 12px;
        }

        .secure-note i {
            color: #2d8a43;

            margin-right: 4px;
        }


        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 850px) {

            .nav-links,
            .login-btn {
                display: none;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .booking-card {
                position: static;
            }

            .main-image {
                height: 350px;
            }

        }


        @media (max-width: 600px) {

            .hotel-heading {
                flex-direction: column;
            }

            .hotel-heading h1 {
                font-size: 25px;
            }

            .main-image {
                height: 250px;
            }

            .amenities {
                grid-template-columns: 1fr;
            }

            .room-box {
                flex-direction: column;

                align-items: flex-start;

                gap: 15px;
            }

            .room-price {
                text-align: left;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<header class="navbar">

    <div class="nav-container">


        <a
            href="index.php"
            class="logo"
        >

            <img
                src="assets/images/vr-hotels-logo.png"
                alt="VR HOTELS"
            >

        </a>


        <nav class="nav-links">

            <a href="index.php">
                Home
            </a>

            <a href="hotels.php">
                Hotels
            </a>

            <a href="about.php">
                About
            </a>

            <a href="contact.php">
                Contact
            </a>

        </nav>


        <a
            href="login.php"
            class="login-btn"
        >

            <i class="fa-regular fa-user"></i>

            Login

        </a>

    </div>

</header>



<!-- =====================================================
     PAGE
===================================================== -->

<main class="details-page">


    <!-- BACK -->

    <a
        href="javascript:history.back()"
        class="back-btn"
    >

        <i class="fa-solid fa-arrow-left"></i>

        Back to results

    </a>



    <!-- =================================================
         HOTEL HEADING
    ================================================= -->

    <div class="hotel-heading">


        <div>

            <h1>

                <?php

                echo htmlspecialchars($name);

                ?>

            </h1>


            <p class="hotel-location">

                <i class="fa-solid fa-location-dot"></i>

                <?php

                echo htmlspecialchars($location);

                ?>

            </p>

        </div>


        <div class="rating">

            <strong>

                <?php

                echo number_format(
                    $rating,
                    1
                );

                ?>

            </strong>

            <i class="fa-solid fa-star"></i>

            <span>
                Guest Rating
            </span>

        </div>

    </div>



    <!-- =================================================
         MAIN IMAGE
    ================================================= -->

    <div class="main-image">

        <img
            src="<?php echo htmlspecialchars($hotelImage); ?>"
            alt="<?php echo htmlspecialchars($name); ?>"
            onerror="this.onerror=null; this.src='assets/images/default-hotel.jpg';"
        >

        <div class="image-badge">

            <i class="fa-solid fa-camera"></i>

            VR HOTELS

        </div>

    </div>



    <!-- =================================================
         DETAILS GRID
    ================================================= -->

    <div class="details-grid">


        <!-- =================================================
             LEFT
        ================================================= -->

        <section>


            <!-- ABOUT -->

            <div class="content-card">

                <h2>
                    About this property
                </h2>

                <p class="description">

                    <?php

                    echo nl2br(
                        htmlspecialchars($description)
                    );

                    ?>

                </p>

            </div>



            <!-- AMENITIES -->

            <div class="content-card">

                <h2>
                    Popular facilities
                </h2>


                <div class="amenities">


                    <div class="amenity">

                        <i class="fa-solid fa-wifi"></i>

                        Free Wi-Fi

                    </div>


                    <div class="amenity">

                        <i class="fa-solid fa-square-parking"></i>

                        Free Parking

                    </div>


                    <div class="amenity">

                        <i class="fa-solid fa-utensils"></i>

                        Restaurant

                    </div>


                    <div class="amenity">

                        <i class="fa-solid fa-bell-concierge"></i>

                        24/7 Front Desk

                    </div>


                    <div class="amenity">

                        <i class="fa-solid fa-snowflake"></i>

                        Air Conditioning

                    </div>


                    <div class="amenity">

                        <i class="fa-solid fa-tv"></i>

                        TV

                    </div>

                </div>

            </div>



            <!-- ROOM -->

            <div class="content-card">

                <h2>
                    Available room
                </h2>


                <div class="room-box">


                    <div class="room-info">

                        <h3>
                            Standard Room
                        </h3>

                        <p>

                            1 Double Bed
                            <br>

                            Suitable for comfortable stay

                        </p>

                    </div>


                    <div class="room-price">

                        ₹<?php

                        echo number_format(
                            $price
                        );

                        ?>

                        <span>
                            / night
                        </span>

                    </div>

                </div>

            </div>


        </section>



        <!-- =================================================
             BOOKING CARD
        ================================================= -->

        <aside class="booking-card">


            <h3>
                Reserve your stay
            </h3>


            <form
                action="booking.php"
                method="GET"
            >


                <!-- HOTEL ID -->

                <input
                    type="hidden"
                    name="hotel_id"
                    value="<?php echo $hotelId; ?>"
                >


                <!-- CHECK IN -->

                <div class="booking-field">

                    <label>
                        Check-in
                    </label>

                    <input
                        type="date"
                        name="check_in"
                        id="checkIn"
                        required
                    >

                </div>


                <!-- CHECK OUT -->

                <div class="booking-field">

                    <label>
                        Check-out
                    </label>

                    <input
                        type="date"
                        name="check_out"
                        id="checkOut"
                        required
                    >

                </div>


                <!-- GUESTS -->

                <div class="booking-field">

                    <label>
                        Guests
                    </label>

                    <select
                        name="guests"
                        required
                    >

                        <option value="1">
                            1 Guest
                        </option>

                        <option
                            value="2"
                            selected
                        >
                            2 Guests
                        </option>

                        <option value="3">
                            3 Guests
                        </option>

                        <option value="4">
                            4 Guests
                        </option>

                        <option value="5">
                            5 Guests
                        </option>

                        <option value="6">
                            6 Guests
                        </option>

                    </select>

                </div>


                <!-- PRICE -->

                <div class="booking-price">

                    <div>

                        <small>
                            Price per night
                        </small>

                    </div>

                    <div>

                        <strong>

                            ₹<?php

                            echo number_format(
                                $price
                            );

                            ?>

                        </strong>

                        <span>
                            / night
                        </span>

                    </div>

                </div>


                <!-- BUTTON -->

                <button
                    type="submit"
                    class="book-btn"
                >

                    Reserve Now

                    <i
                        class="fa-solid fa-arrow-right"
                    ></i>

                </button>


                <p class="secure-note">

                    <i class="fa-solid fa-shield-halved"></i>

                    Secure booking with VR HOTELS

                </p>


            </form>

        </aside>


    </div>

</main>



<script>

/* =========================================
   DATE VALIDATION
========================================= */

const checkIn =
    document.getElementById("checkIn");

const checkOut =
    document.getElementById("checkOut");


const today =
    new Date().toISOString().split("T")[0];


if (checkIn) {

    checkIn.min = today;

}


if (checkOut) {

    checkOut.min = today;

}


if (checkIn && checkOut) {

    checkIn.addEventListener(
        "change",
        function() {

            checkOut.min = this.value;

            if (
                checkOut.value &&
                checkOut.value <= this.value
            ) {

                checkOut.value = "";

            }

        }
    );

}

</script>


</body>

</html>