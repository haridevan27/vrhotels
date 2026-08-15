<?php
include("includes/db.php");
include("includes/header.php");
include("includes/navbar.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VR HOTELS | Find Your Perfect Stay</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

</head>

<body>

<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="nav-container">

        <a href="index.php" class="logo">
            <img
                src="assets/images/vr-hotels-logo.png"
                alt="VR HOTELS"
            >
        </a>

        <nav class="nav-links">

            <a href="index.php" class="active">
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

    </div>

</header>


<!-- ================= HERO ================= -->

<section class="hero">

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <div class="hero-badge">
            <i class="fa-solid fa-crown"></i>
            VR HOTELS
        </div>

        <h1>
            Find Your Perfect
            <span>Stay</span>
        </h1>

        <p>
            Discover hotels, compare rooms and book your stay
            with VR HOTELS.
        </p>

    </div>


    <!-- ================= SEARCH BOX ================= -->

    <div class="search-container">

        <form action="hotels.php" method="GET" class="search-box">

            <!-- LOCATION -->

            <div class="search-item">

                <div class="search-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <div class="search-content">

                    <label>LOCATION</label>

                    <input
                        type="text"
                        name="location"
                        placeholder="Where are you going?"
                    >

                </div>

            </div>


            <!-- CHECK IN -->

            <div class="search-item">

                <div class="search-icon">
                    <i class="fa-regular fa-calendar"></i>
                </div>

                <div class="search-content">

                    <label>CHECK-IN</label>

                    <input
                        type="date"
                        name="check_in"
                        id="check_in"
                        required
                    >

                </div>

            </div>


            <!-- CHECK OUT -->

            <div class="search-item">

                <div class="search-icon">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>

                <div class="search-content">

                    <label>CHECK-OUT</label>

                    <input
                        type="date"
                        name="check_out"
                        id="check_out"
                        required
                    >

                </div>

            </div>


            <!-- GUESTS -->

            <div class="search-item">

                <div class="search-icon">
                    <i class="fa-solid fa-user-group"></i>
                </div>

                <div class="search-content">

                    <label>GUESTS & ROOMS</label>

                    <select name="guests">

                        <option value="2">
                            2 Guests • 1 Room
                        </option>

                        <option value="1">
                            1 Guest • 1 Room
                        </option>

                        <option value="3">
                            3 Guests • 1 Room
                        </option>

                        <option value="4">
                            4 Guests • 1 Room
                        </option>

                        <option value="5">
                            5 Guests • 2 Rooms
                        </option>

                        <option value="6">
                            6 Guests • 2 Rooms
                        </option>

                    </select>

                </div>

            </div>


            <!-- SEARCH BUTTON -->

            <button type="submit" class="search-btn">

                <i class="fa-solid fa-magnifying-glass"></i>

                Search

            </button>

        </form>

    </div>

</section>
<!-- ================= POPULAR HOTELS ================= -->

<section class="hotels-section">

    <div class="section-heading">

        <div>
            <span>EXPLORE OUR HOTELS</span>

            <h2>
                Popular <strong>Stays</strong>
            </h2>

            <p>
                Discover comfortable stays at great locations.
            </p>
        </div>

        <a href="hotels.php" class="view-all">
            View All Hotels
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>


    <div class="hotel-grid">

        <?php

        $hotelQuery = mysqli_query(
            $conn,
            "SELECT * FROM hotels
             WHERE status = 'Available'
             ORDER BY id DESC
             LIMIT 6"
        );

        if ($hotelQuery && mysqli_num_rows($hotelQuery) > 0):

            while ($hotel = mysqli_fetch_assoc($hotelQuery)):

                $hotelImage = !empty($hotel['image'])
                    ? "uploads/hotels/" . $hotel['image']
                    : "assets/images/default-hotel.jpg";

        ?>

        <div class="hotel-card">

            <div class="hotel-image">

                <img
                    src="<?php echo htmlspecialchars($hotelImage); ?>"
                    alt="<?php echo htmlspecialchars($hotel['name']); ?>"
                    onerror="this.src='assets/images/default-hotel.jpg'"
                >

                <div class="hotel-rating">

                    <i class="fa-solid fa-star"></i>

                    <?php
                    echo number_format(
                        (float)$hotel['rating'],
                        1
                    );
                    ?>

                </div>

            </div>


            <div class="hotel-info">

                <h3>
                    <?php
                    echo htmlspecialchars($hotel['name']);
                    ?>
                </h3>


                <p class="hotel-location">

                    <i class="fa-solid fa-location-dot"></i>

                    <?php
                    echo htmlspecialchars($hotel['location']);
                    ?>

                </p>


                <div class="hotel-bottom">

                    <div class="hotel-price">

                        <small>Starting from</small>

                        <strong>
                            ₹<?php
                            echo number_format(
                                (float)$hotel['price']
                            );
                            ?>
                        </strong>

                        <span>/ night</span>

                    </div>


                    <a
                        href="hotel-details.php?id=<?php echo $hotel['id']; ?>"
                        class="details-btn"
                    >
                        View Details
                    </a>

                </div>

            </div>

        </div>

        <?php

            endwhile;

        else:

        ?>

            <div class="no-hotels">

                <i class="fa-solid fa-hotel"></i>

                <h3>No Hotels Available</h3>

                <p>
                    Hotels added through the admin panel will appear here.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>


<!-- ================= WHY VR HOTELS ================= -->

<section class="why-us">

    <div class="section-title">

        <span>WHY VR HOTELS</span>

        <h2>
            Everything You Need
            <strong>For A Better Stay</strong>
        </h2>

    </div>


    <div class="why-grid">

        <div class="why-card">

            <div class="why-icon">
                <i class="fa-solid fa-hotel"></i>
            </div>

            <h3>Quality Hotels</h3>

            <p>
                Discover carefully selected hotels
                for a comfortable stay.
            </p>

        </div>


        <div class="why-card">

            <div class="why-icon">
                <i class="fa-solid fa-tags"></i>
            </div>

            <h3>Best Prices</h3>

            <p>
                Compare available stays and find
                the right price for you.
            </p>

        </div>


        <div class="why-card">

            <div class="why-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <h3>Secure Booking</h3>

            <p>
                Your booking information is handled
                through a secure system.
            </p>

        </div>


        <div class="why-card">

            <div class="why-icon">
                <i class="fa-solid fa-headset"></i>
            </div>

            <h3>Easy Support</h3>

            <p>
                Get help whenever you need it
                throughout your booking journey.
            </p>

        </div>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <div class="footer-content">

        <div class="footer-brand">

            <img
                src="assets/images/vr-hotels-logo.png"
                alt="VR HOTELS"
            >

            <p>
                Discover better stays.
                Book smarter with VR HOTELS.
            </p>

        </div>


        <div class="footer-links">

            <h4>Quick Links</h4>

            <a href="index.php">Home</a>
            <a href="hotels.php">Hotels</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>

        </div>


        <div class="footer-links">

            <h4>Support</h4>

            <a href="#">Help Center</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Privacy Policy</a>

        </div>

    </div>


    <div class="footer-bottom">

        <span>
            © <?php echo date("Y"); ?> VR HOTELS
        </span>

        <span>
            Built by <strong>HD INFOTECH</strong>
        </span>

    </div>

</footer>


<script>

const today = new Date().toISOString().split("T")[0];

const checkIn = document.getElementById("check_in");
const checkOut = document.getElementById("check_out");

checkIn.min = today;
checkOut.min = today;

checkIn.addEventListener("change", function () {

    checkOut.min = this.value;

    if (
        checkOut.value &&
        checkOut.value <= this.value
    ) {
        checkOut.value = "";
    }

});

</script>

</body>
</html>