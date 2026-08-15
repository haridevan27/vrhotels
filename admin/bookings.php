<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include("../includes/db.php");


// =====================================================
// UPDATE BOOKING STATUS
// =====================================================

if (isset($_POST['update_status'])) {

    $bookingId = (int)($_POST['booking_id'] ?? 0);
    $bookingStatus = $_POST['booking_status'] ?? 'Pending';

    $allowedStatuses = [
        'Pending',
        'Confirmed',
        'Cancelled',
        'Completed'
    ];

    if (
        $bookingId > 0 &&
        in_array($bookingStatus, $allowedStatuses, true)
    ) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE bookings
             SET booking_status = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $bookingStatus,
            $bookingId
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: bookings.php?updated=1");
    exit;
}


// =====================================================
// UPDATE PAYMENT STATUS
// =====================================================

if (isset($_POST['update_payment'])) {

    $bookingId = (int)($_POST['booking_id'] ?? 0);
    $paymentStatus = $_POST['payment_status'] ?? 'Pending';

    $allowedPaymentStatuses = [
        'Pending',
        'Paid',
        'Failed',
        'Refunded'
    ];

    if (
        $bookingId > 0 &&
        in_array($paymentStatus, $allowedPaymentStatuses, true)
    ) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE bookings
             SET payment_status = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $paymentStatus,
            $bookingId
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: bookings.php?updated=1");
    exit;
}


// =====================================================
// SEARCH
// =====================================================

$search = trim($_GET['search'] ?? '');


// =====================================================
// FETCH BOOKINGS
// =====================================================

if ($search !== '') {

    $searchValue = "%" . $search . "%";

    $sql = "
        SELECT
            b.*,
            h.name AS hotel_name,
            h.location AS hotel_location,
            h.image AS hotel_image

        FROM bookings b

        LEFT JOIN hotels h
            ON b.hotel_id = h.id

        WHERE
            CAST(b.id AS CHAR) LIKE ?
            OR b.guest_name LIKE ?
            OR b.guest_email LIKE ?
            OR b.guest_phone LIKE ?
            OR h.name LIKE ?

        ORDER BY b.id DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue
    );

    mysqli_stmt_execute($stmt);

    $bookings = mysqli_stmt_get_result($stmt);

} else {

    $sql = "
        SELECT
            b.*,
            h.name AS hotel_name,
            h.location AS hotel_location,
            h.image AS hotel_image

        FROM bookings b

        LEFT JOIN hotels h
            ON b.hotel_id = h.id

        ORDER BY b.id DESC
    ";

    $bookings = mysqli_query($conn, $sql);
}


// =====================================================
// STATISTICS
// =====================================================

$totalBookings = 0;
$pendingBookings = 0;
$confirmedBookings = 0;
$totalRevenue = 0;

$statsQuery = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total_bookings,

        SUM(
            CASE
                WHEN booking_status = 'Pending'
                THEN 1 ELSE 0
            END
        ) AS pending_bookings,

        SUM(
            CASE
                WHEN booking_status = 'Confirmed'
                THEN 1 ELSE 0
            END
        ) AS confirmed_bookings,

        COALESCE(
            SUM(
                CASE
                    WHEN payment_status = 'Paid'
                    THEN total_amount
                    ELSE 0
                END
            ),
            0
        ) AS revenue

     FROM bookings"
);

if ($statsQuery) {

    $stats = mysqli_fetch_assoc($statsQuery);

    $totalBookings =
        (int)($stats['total_bookings'] ?? 0);

    $pendingBookings =
        (int)($stats['pending_bookings'] ?? 0);

    $confirmedBookings =
        (int)($stats['confirmed_bookings'] ?? 0);

    $totalRevenue =
        (float)($stats['revenue'] ?? 0);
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

<title>Bookings | VR HOTELS Admin</title>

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

body {
    font-family: Arial, sans-serif;
    background: #f5f7fa;
    color: #172033;
}

a {
    text-decoration: none;
}


/* ================= SIDEBAR ================= */

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: 245px;
    background: #071525;
    padding: 25px 15px;
    color: white;
    z-index: 100;
}

.logo {
    text-align: center;
    padding-bottom: 25px;
    border-bottom: 1px solid rgba(255,255,255,.1);
}

.logo img {
    width: 105px;
    height: auto;
    display: block;
    margin: auto;
}

.admin-label {
    color: #8f9bac;
    font-size: 9px;
    letter-spacing: 2px;
    margin-top: 8px;
}

.menu {
    margin-top: 25px;
}

.menu-title {
    color: #68768a;
    font-size: 9px;
    letter-spacing: 1.5px;
    margin: 0 10px 10px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #b9c3d0;
    padding: 12px 13px;
    margin-bottom: 5px;
    border-radius: 7px;
    font-size: 12px;
    transition: .25s;
}

.menu a:hover,
.menu a.active {
    background: #10345f;
    color: white;
}

.menu a i {
    width: 18px;
    text-align: center;
}

.logout {
    position: absolute;
    left: 15px;
    right: 15px;
    bottom: 25px;
}

.logout a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #ff8b8b;
    padding: 12px;
    font-size: 12px;
}


/* ================= MAIN ================= */

.main {
    margin-left: 245px;
    min-height: 100vh;
}


/* ================= TOPBAR ================= */

.topbar {
    height: 75px;
    background: white;
    border-bottom: 1px solid #e4e8ee;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 30px;
}

.topbar h1 {
    font-size: 21px;
    color: #071525;
}

.topbar p {
    color: #7a8492;
    font-size: 10px;
    margin-top: 5px;
}

.admin-user {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #062b63;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: bold;
}

.user-info strong {
    display: block;
    font-size: 11px;
}

.user-info span {
    font-size: 9px;
    color: #7a8492;
}


/* ================= CONTENT ================= */

.content {
    padding: 30px;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}

.page-header h2 {
    font-size: 22px;
    color: #071525;
}

.page-header p {
    color: #7a8492;
    font-size: 11px;
    margin-top: 5px;
}


/* ================= ALERT ================= */

.alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 11px;
}

.alert.success {
    background: #eaf8ef;
    color: #267842;
    border: 1px solid #c9ecd4;
}


/* ================= STATS ================= */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.stat-card {
    background: white;
    border: 1px solid #e2e7ed;
    border-radius: 11px;
    padding: 19px;
    display: flex;
    align-items: center;
    gap: 14px;
}

.stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eef4fb;
    color: #062b63;
}

.stat-card:nth-child(2) .stat-icon {
    background: #fff8e5;
    color: #9a7100;
}

.stat-card:nth-child(3) .stat-icon {
    background: #eaf8ef;
    color: #278444;
}

.stat-card:nth-child(4) .stat-icon {
    background: #f2edff;
    color: #6a4eb3;
}

.stat-card strong {
    display: block;
    font-size: 19px;
    color: #071525;
}

.stat-card span {
    display: block;
    color: #7a8492;
    font-size: 9px;
    margin-top: 3px;
}


/* ================= SEARCH ================= */

.toolbar {
    background: white;
    border: 1px solid #e2e7ed;
    border-radius: 11px;
    padding: 15px;
    margin-bottom: 20px;
}

.search-form {
    display: flex;
    width: min(430px, 100%);
}

.search-form input {
    flex: 1;
    border: 1px solid #dce2ea;
    border-right: none;
    border-radius: 7px 0 0 7px;
    padding: 11px 13px;
    outline: none;
    font-size: 12px;
}

.search-btn {
    border: none;
    background: #062b63;
    color: white;
    padding: 0 17px;
    border-radius: 0 7px 7px 0;
    cursor: pointer;
}


/* ================= TABLE ================= */

.table-card {
    background: white;
    border: 1px solid #e2e7ed;
    border-radius: 12px;
    overflow: hidden;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1100px;
    border-collapse: collapse;
}

thead {
    background: #fafbfc;
}

th {
    text-align: left;
    padding: 14px 17px;
    border-bottom: 1px solid #e5e9ef;
    color: #7b8593;
    font-size: 9px;
    text-transform: uppercase;
}

td {
    padding: 15px 17px;
    border-bottom: 1px solid #edf0f4;
    font-size: 11px;
    vertical-align: middle;
}

tbody tr:hover {
    background: #fcfdff;
}


/* ================= BOOKING ================= */

.reference {
    color: #062b63;
    font-weight: bold;
    font-size: 11px;
}

.date-created {
    display: block;
    color: #929baa;
    font-size: 9px;
    margin-top: 5px;
}


/* ================= HOTEL ================= */

.hotel-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.hotel-image {
    width: 48px;
    height: 42px;
    border-radius: 7px;
    object-fit: cover;
}

.hotel-name {
    font-weight: bold;
    font-size: 11px;
}

.hotel-location {
    display: block;
    color: #7a8492;
    font-size: 9px;
    margin-top: 4px;
}


/* ================= GUEST ================= */

.customer-name {
    font-weight: bold;
    font-size: 11px;
}

.customer-contact {
    display: block;
    color: #7a8492;
    font-size: 9px;
    margin-top: 4px;
}


/* ================= STAY ================= */

.date-box strong {
    display: block;
    color: #172033;
    font-size: 10px;
}

.date-box span {
    display: block;
    color: #7a8492;
    font-size: 9px;
    margin-top: 3px;
}

.arrow {
    color: #a1a9b5;
    margin: 3px 0;
    font-size: 9px;
}


/* ================= AMOUNT ================= */

.amount {
    color: #062b63;
    font-weight: bold;
    white-space: nowrap;
}


/* ================= BADGES ================= */

.badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 8px;
    font-weight: bold;
    white-space: nowrap;
}

.pending {
    background: #fff8e5;
    color: #977100;
}

.confirmed {
    background: #eaf8ef;
    color: #278444;
}

.cancelled {
    background: #fff0f0;
    color: #c62828;
}

.completed {
    background: #eef4fb;
    color: #062b63;
}

.paid {
    background: #eaf8ef;
    color: #278444;
}

.payment-pending {
    background: #fff8e5;
    color: #977100;
}

.failed {
    background: #fff0f0;
    color: #c62828;
}

.refunded {
    background: #f2edff;
    color: #6a4eb3;
}


/* ================= UPDATE ================= */

.status-form {
    margin-bottom: 6px;
}

.status-form select {
    border: 1px solid #dce2ea;
    border-radius: 6px;
    padding: 6px 7px;
    font-size: 9px;
    background: white;
    color: #172033;
    outline: none;
    cursor: pointer;
}


/* ================= EMPTY ================= */

.empty {
    text-align: center;
    padding: 70px 20px;
    color: #7a8492;
}

.empty i {
    font-size: 35px;
    color: #c7ced8;
    margin-bottom: 15px;
}

.empty h3 {
    color: #4d5868;
    font-size: 15px;
    margin-bottom: 6px;
}

.empty p {
    font-size: 11px;
}


/* ================= RESPONSIVE ================= */

@media(max-width:1050px) {

    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media(max-width:900px) {

    .sidebar {
        width: 70px;
        padding: 20px 8px;
    }

    .logo img {
        width: 42px;
    }

    .admin-label,
    .menu-title,
    .menu a span,
    .logout span {
        display: none;
    }

    .menu a {
        justify-content: center;
    }

    .logout a {
        justify-content: center;
    }

    .main {
        margin-left: 70px;
    }

}

@media(max-width:650px) {

    .topbar {
        padding: 0 15px;
    }

    .user-info {
        display: none;
    }

    .content {
        padding: 15px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

}

</style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside class="sidebar">

    <div class="logo">

        <img
            src="../assets/images/vr-hotels-logo.png"
            alt="VR HOTELS"
        >

        <div class="admin-label">
            ADMIN PANEL
        </div>

    </div>


    <nav class="menu">

        <div class="menu-title">
            MANAGEMENT
        </div>


        <a href="dashboard.php">

            <i class="fa-solid fa-chart-pie"></i>

            <span>
                Dashboard
            </span>

        </a>


        <a href="hotels.php">

            <i class="fa-solid fa-hotel"></i>

            <span>
                Hotels
            </span>

        </a>


        <a href="add-hotel.php">

            <i class="fa-solid fa-plus"></i>

            <span>
                Add Hotel
            </span>

        </a>


        <a
            href="bookings.php"
            class="active"
        >

            <i class="fa-solid fa-calendar-check"></i>

            <span>
                Bookings
            </span>

        </a>


        <div
            class="menu-title"
            style="margin-top:25px;"
        >
            ACCOUNT
        </div>


        <a href="../index.php">

            <i class="fa-solid fa-globe"></i>

            <span>
                View Website
            </span>

        </a>

    </nav>


    <div class="logout">

        <a href="logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>
                Logout
            </span>

        </a>

    </div>

</aside>



<!-- =====================================================
     MAIN
===================================================== -->

<main class="main">


<header class="topbar">

    <div>

        <h1>
            Booking Management
        </h1>

        <p>
            View and manage customer reservations
        </p>

    </div>


    <div class="admin-user">

        <div class="avatar">

            <?php

            $adminName =
                $_SESSION['admin_name'] ?? 'Admin';

            echo strtoupper(
                substr($adminName, 0, 1)
            );

            ?>

        </div>


        <div class="user-info">

            <strong>

                <?php
                echo htmlspecialchars($adminName);
                ?>

            </strong>

            <span>
                Administrator
            </span>

        </div>

    </div>

</header>



<section class="content">


<div class="page-header">

    <div>

        <h2>
            All Bookings
        </h2>

        <p>
            Monitor reservations, payments and booking status.
        </p>

    </div>

</div>



<?php if (isset($_GET['updated'])): ?>

<div class="alert success">

    <i class="fa-solid fa-circle-check"></i>

    Booking updated successfully.

</div>

<?php endif; ?>



<!-- ================= STATS ================= -->

<div class="stats">


    <div class="stat-card">

        <div class="stat-icon">

            <i class="fa-solid fa-calendar-check"></i>

        </div>

        <div>

            <strong>
                <?= $totalBookings ?>
            </strong>

            <span>
                Total Bookings
            </span>

        </div>

    </div>



    <div class="stat-card">

        <div class="stat-icon">

            <i class="fa-solid fa-clock"></i>

        </div>

        <div>

            <strong>
                <?= $pendingBookings ?>
            </strong>

            <span>
                Pending
            </span>

        </div>

    </div>



    <div class="stat-card">

        <div class="stat-icon">

            <i class="fa-solid fa-circle-check"></i>

        </div>

        <div>

            <strong>
                <?= $confirmedBookings ?>
            </strong>

            <span>
                Confirmed
            </span>

        </div>

    </div>



    <div class="stat-card">

        <div class="stat-icon">

            <i class="fa-solid fa-indian-rupee-sign"></i>

        </div>

        <div>

            <strong>
                ₹<?= number_format($totalRevenue) ?>
            </strong>

            <span>
                Paid Revenue
            </span>

        </div>

    </div>


</div>



<!-- ================= SEARCH ================= -->

<div class="toolbar">

    <form
        method="GET"
        class="search-form"
    >

        <input
            type="text"
            name="search"
            placeholder="Search booking ID, guest, email or hotel..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <button
            type="submit"
            class="search-btn"
        >

            <i class="fa-solid fa-magnifying-glass"></i>

        </button>

    </form>

</div>



<!-- ================= TABLE ================= -->

<div class="table-card">

<div class="table-wrap">


<?php if (
    $bookings &&
    mysqli_num_rows($bookings) > 0
): ?>


<table>

<thead>

<tr>

    <th>
        Booking
    </th>

    <th>
        Hotel
    </th>

    <th>
        Guest
    </th>

    <th>
        Stay
    </th>

    <th>
        Amount
    </th>

    <th>
        Payment
    </th>

    <th>
        Booking Status
    </th>

    <th>
        Update
    </th>

</tr>

</thead>


<tbody>


<?php while (
    $booking = mysqli_fetch_assoc($bookings)
): ?>


<?php

$bookingId =
    (int)$booking['id'];

$hotelImage =
    trim($booking['hotel_image'] ?? '');

if ($hotelImage === '') {
    $hotelImage = 'default-hotel.jpg';
}

$hotelImagePath =
    "../uploads/hotels/" .
    basename($hotelImage);


$bookingStatus =
    $booking['booking_status'] ?? 'Pending';

$paymentStatus =
    $booking['payment_status'] ?? 'Pending';


$statusClass =
    strtolower($bookingStatus);

$paymentClass =
    strtolower($paymentStatus);


if ($statusClass === 'pending') {

    $statusClass = 'pending';

} elseif ($statusClass === 'confirmed') {

    $statusClass = 'confirmed';

} elseif ($statusClass === 'cancelled') {

    $statusClass = 'cancelled';

} else {

    $statusClass = 'completed';
}


if ($paymentClass === 'pending') {

    $paymentClass = 'payment-pending';

} elseif ($paymentClass === 'paid') {

    $paymentClass = 'paid';

} elseif ($paymentClass === 'failed') {

    $paymentClass = 'failed';

} else {

    $paymentClass = 'refunded';
}

?>


<tr>


<!-- ================= BOOKING ================= -->

<td>

    <span class="reference">

        #VR<?= str_pad(
            $bookingId,
            5,
            '0',
            STR_PAD_LEFT
        ) ?>

    </span>


    <span class="date-created">

        <?= date(
            "d M Y",
            strtotime($booking['created_at'])
        ) ?>

    </span>

</td>



<!-- ================= HOTEL ================= -->

<td>

<div class="hotel-cell">


<img
    src="<?= htmlspecialchars($hotelImagePath) ?>"
    class="hotel-image"
    alt="Hotel"
    onerror="this.src='../assets/images/default-hotel.jpg';"
>


<div>

    <div class="hotel-name">

        <?= htmlspecialchars(
            $booking['hotel_name'] ??
            'Hotel'
        ) ?>

    </div>


    <span class="hotel-location">

        <i class="fa-solid fa-location-dot"></i>

        <?= htmlspecialchars(
            $booking['hotel_location'] ??
            ''
        ) ?>

    </span>

</div>


</div>

</td>



<!-- ================= GUEST ================= -->

<td>

    <div class="customer-name">

        <?= htmlspecialchars(
            $booking['guest_name']
        ) ?>

    </div>


    <span class="customer-contact">

        <?= htmlspecialchars(
            $booking['guest_email']
        ) ?>

    </span>


    <span class="customer-contact">

        <?= htmlspecialchars(
            $booking['guest_phone']
        ) ?>

    </span>

</td>



<!-- ================= STAY ================= -->

<td>

<div class="date-box">


<strong>

    <?= date(
        "d M Y",
        strtotime($booking['check_in'])
    ) ?>

</strong>

<span>
    Check-in
</span>


<div class="arrow">
    ↓
</div>


<strong>

    <?= date(
        "d M Y",
        strtotime($booking['check_out'])
    ) ?>

</strong>

<span>
    Check-out
</span>


<span style="margin-top:6px;">

    <?= (int)$booking['rooms'] ?>
    room ·

    <?= (int)$booking['guests'] ?>
    guest

</span>


<span>

    <?= (int)$booking['nights'] ?>
    night

</span>


</div>

</td>



<!-- ================= AMOUNT ================= -->

<td>

<span class="amount">

    ₹<?= number_format(
        (float)$booking['total_amount']
    ) ?>

</span>

<span
    class="date-created"
>

    ₹<?= number_format(
        (float)$booking['price_per_night']
    ) ?>
    / night

</span>

</td>



<!-- ================= PAYMENT ================= -->

<td>

<span
    class="badge <?= $paymentClass ?>"
>

    <i class="fa-solid fa-circle"></i>

    <?= htmlspecialchars(
        $paymentStatus
    ) ?>

</span>

</td>



<!-- ================= BOOKING STATUS ================= -->

<td>

<span
    class="badge <?= $statusClass ?>"
>

    <i class="fa-solid fa-circle"></i>

    <?= htmlspecialchars(
        $bookingStatus
    ) ?>

</span>

</td>



<!-- ================= UPDATE ================= -->

<td>


<form
    method="POST"
    class="status-form"
>

    <input
        type="hidden"
        name="booking_id"
        value="<?= $bookingId ?>"
    >


    <select
        name="booking_status"
        onchange="this.form.submit()"
    >

        <option
            value="Pending"
            <?= $bookingStatus === 'Pending'
                ? 'selected'
                : '' ?>
        >
            Pending
        </option>


        <option
            value="Confirmed"
            <?= $bookingStatus === 'Confirmed'
                ? 'selected'
                : '' ?>
        >
            Confirmed
        </option>


        <option
            value="Cancelled"
            <?= $bookingStatus === 'Cancelled'
                ? 'selected'
                : '' ?>
        >
            Cancelled
        </option>


        <option
            value="Completed"
            <?= $bookingStatus === 'Completed'
                ? 'selected'
                : '' ?>
        >
            Completed
        </option>

    </select>


    <input
        type="hidden"
        name="update_status"
        value="1"
    >

</form>



<form
    method="POST"
    class="status-form"
>

    <input
        type="hidden"
        name="booking_id"
        value="<?= $bookingId ?>"
    >


    <select
        name="payment_status"
        onchange="this.form.submit()"
    >

        <option
            value="Pending"
            <?= $paymentStatus === 'Pending'
                ? 'selected'
                : '' ?>
        >
            Payment Pending
        </option>


        <option
            value="Paid"
            <?= $paymentStatus === 'Paid'
                ? 'selected'
                : '' ?>
        >
            Paid
        </option>


        <option
            value="Failed"
            <?= $paymentStatus === 'Failed'
                ? 'selected'
                : '' ?>
        >
            Failed
        </option>


        <option
            value="Refunded"
            <?= $paymentStatus === 'Refunded'
                ? 'selected'
                : '' ?>
        >
            Refunded
        </option>

    </select>


    <input
        type="hidden"
        name="update_payment"
        value="1"
    >

</form>


</td>


</tr>


<?php endwhile; ?>


</tbody>

</table>


<?php else: ?>


<div class="empty">

    <i class="fa-solid fa-calendar-xmark"></i>

    <h3>
        No bookings found
    </h3>

    <p>
        Customer bookings will appear here.
    </p>

</div>


<?php endif; ?>


</div>

</div>


</section>

</main>


</body>

</html>