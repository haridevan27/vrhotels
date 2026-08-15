<?php

include("includes/db.php");


/* =====================================================
   GET POST DATA
===================================================== */

$hotelId = isset($_POST['hotel_id'])
    ? (int)$_POST['hotel_id']
    : 0;

$guestName = trim($_POST['guest_name'] ?? '');

$guestEmail = trim($_POST['guest_email'] ?? '');

$guestPhone = trim($_POST['guest_phone'] ?? '');

$checkIn = $_POST['check_in'] ?? '';

$checkOut = $_POST['check_out'] ?? '';

$guests = isset($_POST['guests'])
    ? (int)$_POST['guests']
    : 1;

$nights = isset($_POST['nights'])
    ? (int)$_POST['nights']
    : 1;


/* =====================================================
   VALIDATION
===================================================== */

if (
    $hotelId <= 0 ||
    $guestName === '' ||
    $guestEmail === '' ||
    $guestPhone === '' ||
    $checkIn === '' ||
    $checkOut === ''
) {

    die("Please complete all required booking details.");

}


/* =====================================================
   GET CURRENT HOTEL PRICE
   Don't trust price coming from browser
===================================================== */

$sql = "
    SELECT id, name, location, price, image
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

    die("Hotel not found.");

}


$hotel = mysqli_fetch_assoc($result);


/* =====================================================
   HOTEL DETAILS
===================================================== */

$hotelName = $hotel['name'];

$location = $hotel['location'];

$price = (float)$hotel['price'];


/* =====================================================
   CALCULATE TOTAL
===================================================== */

$checkInDate = new DateTime($checkIn);

$checkOutDate = new DateTime($checkOut);

$calculatedNights =
    $checkInDate->diff($checkOutDate)->days;


if ($calculatedNights < 1) {

    die("Invalid booking dates.");

}


$nights = $calculatedNights;

$totalAmount = $price * $nights;


/* =====================================================
   INSERT BOOKING
===================================================== */

$insertSql = "
    INSERT INTO bookings
    (
        hotel_id,
        guest_name,
        guest_email,
        guest_phone,
        check_in,
        check_out,
        guests,
        rooms,
        nights,
        price_per_night,
        total_amount,
        booking_status,
        payment_status
    )
    VALUES
    (
        ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, 'Confirmed', 'Pending'
    )
";


$insertStmt = mysqli_prepare(
    $conn,
    $insertSql
);


if (!$insertStmt) {

    die(
        "Booking error: " .
        mysqli_error($conn)
    );

}


mysqli_stmt_bind_param(
    $insertStmt,
    "isssssiddd",
    $hotelId,
    $guestName,
    $guestEmail,
    $guestPhone,
    $checkIn,
    $checkOut,
    $guests,
    $nights,
    $price,
    $totalAmount
);


if (!mysqli_stmt_execute($insertStmt)) {

    die(
        "Unable to save booking: " .
        mysqli_stmt_error($insertStmt)
    );

}


$bookingId =
    mysqli_insert_id($conn);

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
    Booking Confirmed | VR HOTELS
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
}

.nav-container {
    width: min(1150px, 92%);
    height: 100%;
    margin: auto;

    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo img {
    width: 160px;
}

.home-btn {
    color: white;
    text-decoration: none;
    font-size: 12px;
}

.page {
    width: min(750px, 92%);
    margin: 60px auto;
}

.success-card {
    background: white;
    border-radius: 16px;
    padding: 40px;

    text-align: center;

    border: 1px solid #e1e6ed;

    box-shadow:
        0 15px 45px rgba(0,0,0,.07);
}

.success-icon {
    width: 75px;
    height: 75px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: #e8f7ed;

    color: #249044;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 32px;
}

.success-card h1 {
    font-size: 28px;
    color: #062b63;
    margin-bottom: 10px;
}

.success-card > p {
    color: #707b8c;
    font-size: 13px;
    line-height: 1.7;
}

.booking-id {
    margin: 25px 0;

    background: #f4f7fb;

    border-radius: 10px;

    padding: 15px;
}

.booking-id small {
    display: block;

    color: #707b8c;

    font-size: 10px;

    margin-bottom: 5px;
}

.booking-id strong {
    color: #062b63;

    font-size: 20px;
}

.summary {
    text-align: left;

    border-top: 1px solid #e4e8ee;

    margin-top: 25px;

    padding-top: 20px;
}

.summary-row {
    display: flex;

    justify-content: space-between;

    gap: 20px;

    padding: 11px 0;

    font-size: 12px;
}

.summary-row span:first-child {
    color: #707b8c;
}

.total {
    border-top: 1px solid #e4e8ee;

    margin-top: 10px;

    padding-top: 17px;

    display: flex;

    justify-content: space-between;

    font-size: 20px;

    font-weight: bold;

    color: #062b63;
}

.buttons {
    display: flex;

    gap: 12px;

    margin-top: 25px;
}

.btn {
    flex: 1;

    padding: 13px;

    border-radius: 8px;

    text-decoration: none;

    font-size: 11px;

    font-weight: bold;
}

.primary {
    background: #062b63;
    color: white;
}

.secondary {
    border: 1px solid #dce2ea;
    color: #062b63;
    background: white;
}

.primary:hover {
    background: #d6a928;
    color: #071525;
}

@media(max-width:600px) {

    .success-card {
        padding: 25px 18px;
    }

    .buttons {
        flex-direction: column;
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
            href="index.php"
            class="home-btn"
        >
            Home
        </a>

    </div>

</header>



<main class="page">


    <div class="success-card">


        <div class="success-icon">
            ✓
        </div>


        <h1>
            Booking Confirmed!
        </h1>


        <p>

            Thank you,
            <strong>
                <?php echo htmlspecialchars($guestName); ?>
            </strong>.

            Your reservation has been successfully created.

        </p>



        <div class="booking-id">

            <small>
                BOOKING ID
            </small>

            <strong>
                VR-<?php echo str_pad($bookingId, 5, '0', STR_PAD_LEFT); ?>
            </strong>

        </div>



        <div class="summary">


            <div class="summary-row">

                <span>
                    Hotel
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars($hotelName);
                    ?>
                </strong>

            </div>


            <div class="summary-row">

                <span>
                    Location
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars($location);
                    ?>
                </strong>

            </div>


            <div class="summary-row">

                <span>
                    Check-in
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars($checkIn);
                    ?>
                </strong>

            </div>


            <div class="summary-row">

                <span>
                    Check-out
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars($checkOut);
                    ?>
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
                    Price / Night
                </span>

                <strong>
                    ₹<?php echo number_format($price); ?>
                </strong>

            </div>


            <div class="total">

                <span>
                    Total Amount
                </span>

                <span>
                    ₹<?php echo number_format($totalAmount); ?>
                </span>

            </div>


        </div>



        <div class="buttons">

            <a
                href="hotels.php"
                class="btn secondary"
            >
                Explore More Hotels
            </a>


            <a
                href="index.php"
                class="btn primary"
            >
                Back to Home
            </a>

        </div>


    </div>

</main>

</body>

</html>