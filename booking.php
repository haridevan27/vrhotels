<?php

include("includes/db.php");


/* ================================
   GET BOOKING DATA
================================ */

$hotelId = isset($_GET['hotel_id'])
    ? (int)$_GET['hotel_id']
    : 0;

$checkIn = $_GET['check_in'] ?? '';

$checkOut = $_GET['check_out'] ?? '';

$guests = isset($_GET['guests'])
    ? (int)$_GET['guests']
    : 2;


/* ================================
   BASIC VALIDATION
================================ */

if ($hotelId <= 0 || empty($checkIn) || empty($checkOut)) {
    header("Location: hotels.php");
    exit;
}


/* ================================
   DATE VALIDATION
================================ */

$checkInDate = new DateTime($checkIn);
$checkOutDate = new DateTime($checkOut);

if ($checkOutDate <= $checkInDate) {
    die("Invalid check-in / check-out dates.");
}


/* ================================
   CALCULATE NIGHTS
================================ */

$nights = $checkInDate->diff($checkOutDate)->days;


/* ================================
   GET HOTEL
================================ */

$sql = "
    SELECT *
    FROM hotels
    WHERE id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $hotelId
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


if (mysqli_num_rows($result) === 0) {
    header("Location: hotels.php");
    exit;
}


$hotel = mysqli_fetch_assoc($result);


/* ================================
   HOTEL DATA
================================ */

$hotelName = $hotel['name'] ?? 'VR Hotel';

$location = $hotel['location'] ?? 'Tiruchendur';

$price = isset($hotel['price'])
    ? (float)$hotel['price']
    : 0;


/* ================================
   TOTAL
================================ */

$totalAmount = $price * $nights;


/* ================================
   IMAGE
================================ */

if (
    isset($hotel['image']) &&
    trim($hotel['image']) !== ''
) {

    $imageName = basename($hotel['image']);

    $hotelImage = "uploads/hotels/" . $imageName;

} else {

    $hotelImage = "assets/images/default-hotel.jpg";

}


if (!file_exists(__DIR__ . "/" . $hotelImage)) {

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
    Complete Booking | VR HOTELS
</title>


<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #f5f7fa;
    color: #172033;
}

.navbar {
    height: 75px;
    background: #071525;
    display: flex;
    align-items: center;
}

.nav-container {
    width: min(1200px, 92%);
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo img {
    width: 160px;
}

.back {
    color: white;
    text-decoration: none;
    font-size: 13px;
}

.page {
    width: min(1150px, 92%);
    margin: 35px auto 70px;
}

.page-title {
    margin-bottom: 25px;
}

.page-title h1 {
    font-size: 30px;
    margin-bottom: 7px;
}

.page-title p {
    color: #707b8c;
    font-size: 13px;
}

.booking-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 25px;
}

.card {
    background: white;
    border: 1px solid #e0e5ec;
    border-radius: 13px;
    padding: 25px;
    margin-bottom: 20px;
}

.card h2 {
    font-size: 18px;
    margin-bottom: 20px;
}

.hotel-summary {
    display: flex;
    gap: 18px;
}

.hotel-summary img {
    width: 150px;
    height: 110px;
    object-fit: cover;
    border-radius: 9px;
}

.hotel-summary h3 {
    font-size: 18px;
    margin-bottom: 8px;
}

.hotel-summary p {
    color: #707b8c;
    font-size: 12px;
    line-height: 1.7;
}

.fields {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.field {
    margin-bottom: 15px;
}

.field.full {
    grid-column: 1 / -1;
}

.field label {
    display: block;
    font-size: 11px;
    font-weight: bold;
    margin-bottom: 7px;
}

.field input {
    width: 100%;
    padding: 13px;
    border: 1px solid #dce2ea;
    border-radius: 7px;
    outline: none;
    font-size: 13px;
}

.field input:focus {
    border-color: #0a3c7d;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #edf0f4;
    font-size: 13px;
}

.summary-row span:first-child {
    color: #707b8c;
}

.total {
    display: flex;
    justify-content: space-between;
    padding-top: 20px;
    font-size: 20px;
    font-weight: bold;
    color: #062b63;
}

.confirm-btn {
    width: 100%;
    border: none;
    background: #062b63;
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-top: 20px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
}

.confirm-btn:hover {
    background: #d6a928;
    color: #071525;
}

.note {
    text-align: center;
    color: #7a8492;
    font-size: 10px;
    margin-top: 12px;
}

@media(max-width: 800px) {

    .booking-grid {
        grid-template-columns: 1fr;
    }

    .fields {
        grid-template-columns: 1fr;
    }

    .field.full {
        grid-column: auto;
    }

}

</style>

</head>


<body>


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

        <a
            href="hotel-details.php?id=<?php echo $hotelId; ?>"
            class="back"
        >
            ← Back to hotel
        </a>

    </div>

</header>



<main class="page">


    <div class="page-title">

        <h1>
            Complete your booking
        </h1>

        <p>
            Enter your details to reserve your stay with VR HOTELS.
        </p>

    </div>



    <form
        action="confirm-booking.php"
        method="POST"
    >


        <input
            type="hidden"
            name="hotel_id"
            value="<?php echo $hotelId; ?>"
        >

        <input
            type="hidden"
            name="check_in"
            value="<?php echo htmlspecialchars($checkIn); ?>"
        >

        <input
            type="hidden"
            name="check_out"
            value="<?php echo htmlspecialchars($checkOut); ?>"
        >

        <input
            type="hidden"
            name="guests"
            value="<?php echo $guests; ?>"
        >

        <input
            type="hidden"
            name="nights"
            value="<?php echo $nights; ?>"
        >



        <div class="booking-grid">


            <!-- LEFT -->

            <section>


                <div class="card">

                    <h2>
                        Your selected hotel
                    </h2>


                    <div class="hotel-summary">

                        <img
                            src="<?php echo htmlspecialchars($hotelImage); ?>"
                            alt="<?php echo htmlspecialchars($hotelName); ?>"
                        >


                        <div>

                            <h3>
                                <?php
                                echo htmlspecialchars($hotelName);
                                ?>
                            </h3>

                            <p>
                                <?php
                                echo htmlspecialchars($location);
                                ?>
                            </p>

                            <p>
                                Check-in:
                                <?php
                                echo htmlspecialchars($checkIn);
                                ?>
                            </p>

                            <p>
                                Check-out:
                                <?php
                                echo htmlspecialchars($checkOut);
                                ?>
                            </p>

                            <p>
                                Guests:
                                <?php echo $guests; ?>
                            </p>

                        </div>

                    </div>

                </div>



                <div class="card">

                    <h2>
                        Guest information
                    </h2>


                    <div class="fields">


                        <div class="field">

                            <label>
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="guest_name"
                                placeholder="Enter your full name"
                                required
                            >

                        </div>


                        <div class="field">

                            <label>
                                Phone Number
                            </label>

                            <input
                                type="tel"
                                name="guest_phone"
                                placeholder="Enter phone number"
                                required
                            >

                        </div>


                        <div class="field full">

                            <label>
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="guest_email"
                                placeholder="Enter your email"
                                required
                            >

                        </div>


                    </div>

                </div>


            </section>



            <!-- RIGHT -->

            <aside>


                <div class="card">

                    <h2>
                        Booking summary
                    </h2>


                    <div class="summary-row">

                        <span>
                            Price per night
                        </span>

                        <strong>
                            ₹<?php echo number_format($price); ?>
                        </strong>

                    </div>


                    <div class="summary-row">

                        <span>
                            Nights
                        </span>

                        <strong>
                            <?php echo $nights; ?>
                        </strong>

                    </div>


                    <div class="summary-row">

                        <span>
                            Guests
                        </span>

                        <strong>
                            <?php echo $guests; ?>
                        </strong>

                    </div>


                    <div class="total">

                        <span>
                            Total
                        </span>

                        <span>
                            ₹<?php echo number_format($totalAmount); ?>
                        </span>

                    </div>


                    <input
                        type="hidden"
                        name="total_amount"
                        value="<?php echo $totalAmount; ?>"
                    >


                    <button
                        type="submit"
                        class="confirm-btn"
                    >
                        Confirm Booking →
                    </button>


                    <p class="note">
                        Your booking details are securely processed by VR HOTELS.
                    </p>

                </div>


            </aside>


        </div>


    </form>


</main>

</body>

</html>