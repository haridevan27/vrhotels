<?php
include("includes/db.php");
include("includes/header.php");
include("includes/navbar.php");


/* =====================================================
   SEARCH VALUES
===================================================== */

$location = isset($_GET['location'])
    ? trim($_GET['location'])
    : '';

$checkIn = isset($_GET['check_in'])
    ? trim($_GET['check_in'])
    : '';

$checkOut = isset($_GET['check_out'])
    ? trim($_GET['check_out'])
    : '';

$guests = isset($_GET['guests'])
    ? (int) $_GET['guests']
    : 2;

if ($guests < 1) {
    $guests = 1;
}


/* =====================================================
   SORT
===================================================== */

$sort = isset($_GET['sort'])
    ? $_GET['sort']
    : 'recommended';


/* =====================================================
   HOTEL QUERY
===================================================== */

$sql = "
    SELECT *
    FROM hotels
    WHERE status = 'Available'
";

$params = [];
$types = "";


/* =====================================================
   LOCATION SEARCH
===================================================== */

if ($location !== '') {

    $sql .= "
        AND (
            LOWER(name) LIKE LOWER(?)
            OR LOWER(location) LIKE LOWER(?)
        )
    ";

    $searchLocation = "%" . $location . "%";

    $params[] = $searchLocation;
    $params[] = $searchLocation;

    $types .= "ss";
}


/* =====================================================
   SORT
===================================================== */

switch ($sort) {

    case 'price_low':

        $sql .= "
            ORDER BY price ASC
        ";

        break;


    case 'price_high':

        $sql .= "
            ORDER BY price DESC
        ";

        break;


    case 'rating':

        $sql .= "
            ORDER BY rating DESC
        ";

        break;


    default:

        $sql .= "
            ORDER BY id DESC
        ";

        break;
}


/* =====================================================
   PREPARE QUERY
===================================================== */

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {

    die(
        "Database Query Error: " .
        mysqli_error($conn)
    );

}


/* =====================================================
   BIND SEARCH PARAMETER
===================================================== */

if (!empty($params)) {

    mysqli_stmt_bind_param(
        $stmt,
        $types,
        ...$params
    );

}


/* =====================================================
   EXECUTE
===================================================== */

mysqli_stmt_execute($stmt);


/* =====================================================
   GET RESULT
===================================================== */

$result = mysqli_stmt_get_result($stmt);

$totalHotels = mysqli_num_rows($result);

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
        Hotels | VR HOTELS
    </title>


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <!-- HOTEL CSS -->

    <link
        rel="stylesheet"
        href="assets/css/hotels.css"
    >

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<header class="hotel-navbar">

    <div class="hotel-nav-container">


        <!-- LOGO -->

        <a
            href="index.php"
            class="hotel-logo"
        >

            <img
                src="assets/images/vr-hotels-logo.png"
                alt="VR HOTELS"
            >

        </a>



        <!-- NAVIGATION -->

        <nav>

            <a href="index.php">
                Home
            </a>

            <a
                href="hotels.php"
                class="active"
            >
                Hotels
            </a>

            <a href="about.php">
                About
            </a>

            <a href="contact.php">
                Contact
            </a>

        </nav>



        <!-- LOGIN -->

        <a
            href="login.php"
            class="nav-login"
        >

            <i class="fa-regular fa-user"></i>

            Login

        </a>

    </div>

</header>



<!-- =====================================================
     SEARCH BAR
===================================================== -->

<section class="results-search">

    <form
        action="hotels.php"
        method="GET"
        class="results-search-box"
    >


        <!-- LOCATION -->

        <div class="result-field">

            <i class="fa-solid fa-location-dot"></i>

            <div>

                <label>
                    DESTINATION
                </label>

                <input
                    type="text"
                    name="location"
                    value="<?php echo htmlspecialchars($location); ?>"
                    placeholder="Where are you going?"
                >

            </div>

        </div>



        <!-- CHECK IN -->

        <div class="result-field">

            <i class="fa-regular fa-calendar"></i>

            <div>

                <label>
                    CHECK-IN
                </label>

                <input
                    type="date"
                    name="check_in"
                    value="<?php echo htmlspecialchars($checkIn); ?>"
                >

            </div>

        </div>



        <!-- CHECK OUT -->

        <div class="result-field">

            <i class="fa-regular fa-calendar-check"></i>

            <div>

                <label>
                    CHECK-OUT
                </label>

                <input
                    type="date"
                    name="check_out"
                    value="<?php echo htmlspecialchars($checkOut); ?>"
                >

            </div>

        </div>



        <!-- GUESTS -->

        <div class="result-field">

            <i class="fa-solid fa-user-group"></i>

            <div>

                <label>
                    GUESTS
                </label>

                <select name="guests">

                    <?php

                    for ($i = 1; $i <= 8; $i++):

                    ?>

                        <option
                            value="<?php echo $i; ?>"
                            <?php
                            echo
                            ($guests == $i)
                                ? 'selected'
                                : '';
                            ?>
                        >

                            <?php echo $i; ?>

                            Guest<?php echo $i > 1 ? 's' : ''; ?>

                        </option>

                    <?php endfor; ?>

                </select>

            </div>

        </div>



        <!-- SEARCH BUTTON -->

        <button
            type="submit"
            class="search-results-btn"
        >

            <i class="fa-solid fa-magnifying-glass"></i>

            Search

        </button>

    </form>

</section>



<!-- =====================================================
     MAIN
===================================================== -->

<main class="results-page">


    <!-- =================================================
         RESULTS HEADER
    ================================================= -->

    <div class="results-top">


        <div>

            <span class="results-label">

                VR HOTELS COLLECTION

            </span>


            <h1>

                Hotels in

                <?php

                if ($location !== '') {

                    echo htmlspecialchars(
                        $location
                    );

                } else {

                    echo "Tiruchendur";

                }

                ?>

            </h1>


            <p>

                <?php echo $totalHotels; ?>

                properties available


                <?php

                if (
                    $checkIn !== '' &&
                    $checkOut !== ''
                ):

                ?>

                    &nbsp; • &nbsp;

                    <?php
                    echo htmlspecialchars($checkIn);
                    ?>

                    →

                    <?php
                    echo htmlspecialchars($checkOut);
                    ?>

                <?php endif; ?>

            </p>

        </div>



        <!-- SORT -->

        <form
            method="GET"
            action="hotels.php"
            class="sort-form"
        >


            <?php if ($location !== ''): ?>

                <input
                    type="hidden"
                    name="location"
                    value="<?php
                    echo htmlspecialchars($location);
                    ?>"
                >

            <?php endif; ?>


            <?php if ($checkIn !== ''): ?>

                <input
                    type="hidden"
                    name="check_in"
                    value="<?php
                    echo htmlspecialchars($checkIn);
                    ?>"
                >

            <?php endif; ?>


            <?php if ($checkOut !== ''): ?>

                <input
                    type="hidden"
                    name="check_out"
                    value="<?php
                    echo htmlspecialchars($checkOut);
                    ?>"
                >

            <?php endif; ?>


            <input
                type="hidden"
                name="guests"
                value="<?php echo $guests; ?>"
            >


            <label>
                Sort by
            </label>


            <select
                name="sort"
                onchange="this.form.submit()"
            >

                <option
                    value="recommended"
                    <?php
                    echo
                    $sort === 'recommended'
                        ? 'selected'
                        : '';
                    ?>
                >
                    Recommended
                </option>


                <option
                    value="price_low"
                    <?php
                    echo
                    $sort === 'price_low'
                        ? 'selected'
                        : '';
                    ?>
                >
                    Price: Low to High
                </option>


                <option
                    value="price_high"
                    <?php
                    echo
                    $sort === 'price_high'
                        ? 'selected'
                        : '';
                    ?>
                >
                    Price: High to Low
                </option>


                <option
                    value="rating"
                    <?php
                    echo
                    $sort === 'rating'
                        ? 'selected'
                        : '';
                    ?>
                >
                    Guest Rating
                </option>

            </select>

        </form>

    </div>



    <!-- =================================================
         RESULTS LAYOUT
    ================================================= -->

    <div class="results-layout">


        <!-- =================================================
             FILTER SIDEBAR
        ================================================= -->

        <aside class="filters">


            <div class="filter-header">

                <h3>
                    Filters
                </h3>

                <a href="hotels.php">
                    Clear all
                </a>

            </div>



            <!-- PRICE -->

            <div class="filter-group">

                <h4>
                    Price per night
                </h4>


                <div class="price-inputs">

                    <input
                        type="text"
                        placeholder="₹ Min"
                        disabled
                    >

                    <span>
                        —
                    </span>

                    <input
                        type="text"
                        placeholder="₹ Max"
                        disabled
                    >

                </div>

            </div>



            <!-- RATING -->

            <div class="filter-group">

                <h4>
                    Guest rating
                </h4>


                <div class="check-option">

                    <input
                        type="radio"
                        name="rating"
                        disabled
                    >

                    <span>
                        4.5+
                    </span>

                    <small>
                        Excellent
                    </small>

                </div>


                <div class="check-option">

                    <input
                        type="radio"
                        name="rating"
                        disabled
                    >

                    <span>
                        4.0+
                    </span>

                    <small>
                        Very Good
                    </small>

                </div>


                <div class="check-option">

                    <input
                        type="radio"
                        name="rating"
                        disabled
                    >

                    <span>
                        3.0+
                    </span>

                    <small>
                        Good
                    </small>

                </div>

            </div>



            <!-- PROPERTY TYPE -->

            <div class="filter-group">

                <h4>
                    Property type
                </h4>


                <div class="check-option">

                    <input
                        type="checkbox"
                        disabled
                    >

                    <span>
                        Hotels
                    </span>

                </div>


                <div class="check-option">

                    <input
                        type="checkbox"
                        disabled
                    >

                    <span>
                        Resorts
                    </span>

                </div>


                <div class="check-option">

                    <input
                        type="checkbox"
                        disabled
                    >

                    <span>
                        Lodges
                    </span>

                </div>

            </div>



            <!-- FACILITIES -->

            <div class="filter-group">

                <h4>
                    Popular facilities
                </h4>


                <div class="check-option">

                    <input
                        type="checkbox"
                        disabled
                    >

                    <span>
                        Free Wi-Fi
                    </span>

                </div>


                <div class="check-option">

                    <input
                        type="checkbox"
                        disabled
                    >

                    <span>
                        Parking
                    </span>

                </div>


                <div class="check-option">

                    <input
                        type="checkbox"
                        disabled
                    >

                    <span>
                        Restaurant
                    </span>

                </div>

            </div>

        </aside>



        <!-- =================================================
             HOTEL RESULTS
        ================================================= -->

        <section class="hotel-results">


            <?php

            if ($totalHotels > 0):

            ?>


                <?php

                while (
                    $hotel =
                    mysqli_fetch_assoc($result)
                ):

                ?>


                    <?php

                    /* ===============================
                       HOTEL IMAGE
                    =============================== */

                    if (
                        isset($hotel['image']) &&
                        trim($hotel['image']) !== ''
                    ) {

                        $hotelImage =
                            "uploads/hotels/" .
                            $hotel['image'];

                    } else {

                        $hotelImage =
                            "assets/images/default-hotel.jpg";

                    }


                    /* ===============================
                       HOTEL DATA
                    =============================== */

                    $hotelName =
                        isset($hotel['name'])
                        ? $hotel['name']
                        : 'VR Hotel';


                    $hotelLocation =
                        isset($hotel['location'])
                        ? $hotel['location']
                        : 'Tiruchendur';


                    $hotelDescription =
                        isset($hotel['description'])
                        ? $hotel['description']
                        : 'Comfortable accommodation for your stay.';


                    $hotelPrice =
                        isset($hotel['price'])
                        ? (float)$hotel['price']
                        : 0;


                    $hotelRating =
                        isset($hotel['rating'])
                        ? (float)$hotel['rating']
                        : 0;


                    $hotelId =
                        isset($hotel['id'])
                        ? (int)$hotel['id']
                        : 0;

                    ?>


                    <!-- =================================
                         HOTEL CARD
                    ================================= -->

                    <article class="result-card">


                        <!-- IMAGE -->

                        <div class="result-image">

                            <img
                                src="<?php echo htmlspecialchars($hotelImage); ?>"
                                alt="<?php echo htmlspecialchars($hotelName); ?>"
                                onerror="this.onerror=null; this.src='assets/images/default-hotel.jpg';"
                            >


                            <!-- HEART -->

                            <button
                                type="button"
                                class="heart-btn"
                                aria-label="Add to favourites"
                            >

                                <i class="fa-regular fa-heart"></i>

                            </button>

                        </div>



                        <!-- DETAILS -->

                        <div class="result-details">


                            <!-- TITLE -->

                            <div class="hotel-title-row">


                                <div>

                                    <h2>

                                        <?php

                                        echo htmlspecialchars(
                                            $hotelName
                                        );

                                        ?>

                                    </h2>


                                    <p class="location">

                                        <i
                                            class="fa-solid fa-location-dot"
                                        ></i>

                                        <?php

                                        echo htmlspecialchars(
                                            $hotelLocation
                                        );

                                        ?>

                                    </p>

                                </div>



                                <!-- RATING -->

                                <div class="rating-box">

                                    <strong>

                                        <?php

                                        echo number_format(
                                            $hotelRating,
                                            1
                                        );

                                        ?>

                                    </strong>

                                    <i
                                        class="fa-solid fa-star"
                                    ></i>

                                </div>

                            </div>



                            <!-- DESCRIPTION -->

                            <p class="description">

                                <?php

                                echo htmlspecialchars(
                                    mb_strimwidth(
                                        $hotelDescription,
                                        0,
                                        170,
                                        '...'
                                    )
                                );

                                ?>

                            </p>



                            <!-- FEATURES -->

                            <div class="hotel-features">

                                <span>

                                    <i
                                        class="fa-solid fa-wifi"
                                    ></i>

                                    Free Wi-Fi

                                </span>


                                <span>

                                    <i
                                        class="fa-solid fa-square-parking"
                                    ></i>

                                    Parking

                                </span>


                                <span>

                                    <i
                                        class="fa-solid fa-bed"
                                    ></i>

                                    Comfortable Rooms

                                </span>

                            </div>



                            <!-- BOTTOM -->

                            <div class="result-bottom">


                                <div>

                                    <small>
                                        Starting from
                                    </small>


                                    <div class="result-price">

                                        ₹<?php

                                        echo number_format(
                                            $hotelPrice
                                        );

                                        ?>

                                        <span>
                                            / night
                                        </span>

                                    </div>


                                    <small>
                                        Taxes may apply
                                    </small>

                                </div>



                                <!-- VIEW DETAILS -->

                                <a
                                    href="hotel-details.php?id=<?php echo $hotelId; ?>"
                                    class="view-hotel-btn"
                                >

                                    View Details

                                    <i
                                        class="fa-solid fa-arrow-right"
                                    ></i>

                                </a>

                            </div>

                        </div>

                    </article>


                <?php

                endwhile;

                ?>


            <?php else: ?>


                <!-- =================================
                     NO RESULTS
                ================================= -->

                <div class="empty-results">

                    <div class="empty-icon">

                        <i
                            class="fa-solid fa-hotel"
                        ></i>

                    </div>


                    <h2>
                        No hotels found
                    </h2>


                    <p>

                        We couldn't find any hotels
                        matching

                        <?php

                        if ($location !== '') {

                            echo
                            " \"" .
                            htmlspecialchars($location) .
                            "\"";

                        }

                        ?>.

                    </p>


                    <a href="hotels.php">

                        View All Hotels

                    </a>

                </div>


            <?php endif; ?>


        </section>

    </div>

</main>



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

/* =========================================
   FAVOURITE HEART
========================================= */

const heartButtons =
    document.querySelectorAll(".heart-btn");


heartButtons.forEach(function(button) {

    button.addEventListener(
        "click",
        function() {

            const icon =
                this.querySelector("i");


            if (
                icon.classList.contains(
                    "fa-regular"
                )
            ) {

                icon.classList.remove(
                    "fa-regular"
                );

                icon.classList.add(
                    "fa-solid"
                );

            } else {

                icon.classList.remove(
                    "fa-solid"
                );

                icon.classList.add(
                    "fa-regular"
                );

            }

        }
    );

});


/* =========================================
   DATE VALIDATION
========================================= */

const checkIn =
    document.querySelector(
        'input[name="check_in"]'
    );


const checkOut =
    document.querySelector(
        'input[name="check_out"]'
    );


if (checkIn && checkOut) {

    checkIn.addEventListener(
        "change",
        function() {

            checkOut.min =
                this.value;

        }
    );

}

</script>


</body>

</html>