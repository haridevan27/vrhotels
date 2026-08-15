<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

include("../includes/db.php");


/* =========================
   DASHBOARD COUNTS
========================= */

$hotelQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM hotels"
);

$totalHotels =
    mysqli_fetch_assoc($hotelQuery)['total'];


$bookingQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM bookings"
);

$totalBookings =
    mysqli_fetch_assoc($bookingQuery)['total'];


$customerQuery = mysqli_query(
    $conn,
    "SELECT COUNT(DISTINCT guest_email) AS total FROM bookings"
);

$totalCustomers =
    mysqli_fetch_assoc($customerQuery)['total'];


$revenueQuery = mysqli_query(
    $conn,
    "SELECT IFNULL(SUM(total_amount), 0) AS total
     FROM bookings
     WHERE payment_status = 'Paid'"
);

$totalRevenue =
    mysqli_fetch_assoc($revenueQuery)['total'];


/* =========================
   RECENT BOOKINGS
========================= */

$recentBookings = mysqli_query(
    $conn,
    "SELECT
        b.id,
        b.guest_name,
        b.check_in,
        b.check_out,
        b.total_amount,
        b.booking_status,
        h.name AS hotel_name
     FROM bookings b
     LEFT JOIN hotels h
        ON b.hotel_id = h.id
     ORDER BY b.id DESC
     LIMIT 6"
);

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
    Admin Dashboard | VR HOTELS
</title>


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


/* =========================
   SIDEBAR
========================= */

.sidebar {
    position: fixed;

    left: 0;
    top: 0;
    bottom: 0;

    width: 245px;

    background: #071525;

    padding: 25px 15px;

    color: white;
}

.logo {
    text-align: center;

    padding-bottom: 25px;

    border-bottom: 1px solid rgba(255,255,255,.1);
}

.logo img {
    width: 155px;
    max-width: 100%;
}

.admin-label {
    color: #aeb8c7;

    font-size: 9px;

    letter-spacing: 2px;

    margin-top: 7px;
}


/* =========================
   MENU
========================= */

.menu {
    margin-top: 25px;
}

.menu-title {
    color: #718096;

    font-size: 9px;

    letter-spacing: 1px;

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


/* =========================
   LOGOUT
========================= */

.logout {
    position: absolute;

    bottom: 25px;

    left: 15px;
    right: 15px;
}

.logout a {
    display: flex;

    align-items: center;

    gap: 10px;

    color: #ff8b8b;

    padding: 12px;

    font-size: 12px;
}


/* =========================
   MAIN
========================= */

.main {
    margin-left: 245px;

    min-height: 100vh;
}


/* =========================
   TOPBAR
========================= */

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


/* =========================
   CONTENT
========================= */

.content {
    padding: 30px;
}


/* =========================
   STATS
========================= */

.stats {
    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 18px;

    margin-bottom: 25px;
}

.stat-card {
    background: white;

    border: 1px solid #e3e7ed;

    border-radius: 11px;

    padding: 20px;

    display: flex;

    align-items: center;

    justify-content: space-between;
}

.stat-info span {
    display: block;

    color: #7b8593;

    font-size: 10px;

    margin-bottom: 8px;
}

.stat-info strong {
    font-size: 24px;

    color: #071525;
}

.stat-icon {
    width: 45px;
    height: 45px;

    border-radius: 10px;

    background: #eef4fb;

    color: #062b63;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 17px;
}


/* =========================
   SECTION
========================= */

.section {
    background: white;

    border: 1px solid #e3e7ed;

    border-radius: 11px;

    overflow: hidden;
}

.section-head {
    padding: 18px 20px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    border-bottom: 1px solid #e8ecf1;
}

.section-head h2 {
    font-size: 15px;
}

.view-all {
    color: #062b63;

    font-size: 10px;

    font-weight: bold;
}


/* =========================
   TABLE
========================= */

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;

    border-collapse: collapse;
}

th {
    text-align: left;

    padding: 13px 20px;

    background: #fafbfc;

    color: #7b8593;

    font-size: 9px;

    text-transform: uppercase;
}

td {
    padding: 15px 20px;

    border-top: 1px solid #edf0f4;

    font-size: 11px;
}

.hotel-name {
    font-weight: bold;

    color: #172033;
}

.guest-name {
    font-weight: bold;
}

.date {
    color: #707b8c;
}

.amount {
    font-weight: bold;

    color: #062b63;
}

.status {
    display: inline-block;

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 8px;

    font-weight: bold;
}

.status.confirmed {
    background: #e8f7ed;

    color: #278444;
}

.status.pending {
    background: #fff6df;

    color: #a87500;
}

.status.cancelled {
    background: #fff0f0;

    color: #c62828;
}


/* =========================
   RESPONSIVE
========================= */

@media(max-width: 1000px) {

    .stats {
        grid-template-columns:
            repeat(2, 1fr);
    }

}

@media(max-width: 700px) {

    .sidebar {
        width: 70px;

        padding: 20px 8px;
    }

    .logo img {
        width: 50px;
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

    .topbar {
        padding: 0 15px;
    }

    .content {
        padding: 15px;
    }

    .user-info {
        display: none;
    }

}

@media(max-width: 500px) {

    .stats {
        grid-template-columns: 1fr;
    }

}

</style>


<!-- FONT AWESOME -->

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>

</head>


<body>


<!-- =========================
     SIDEBAR
========================= -->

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


        <a
            href="dashboard.php"
            class="active"
        >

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


        <a href="bookings.php">

            <i class="fa-solid fa-calendar-check"></i>

            <span>
                Bookings
            </span>

        </a>


        <div class="menu-title" style="margin-top:25px;">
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



<!-- =========================
     MAIN
========================= -->

<main class="main">


    <header class="topbar">


        <div>

            <h1>
                Dashboard
            </h1>

            <p>
                Welcome back to VR HOTELS management
            </p>

        </div>


        <div class="admin-user">


            <div class="avatar">

                <?php

                echo strtoupper(
                    substr(
                        $_SESSION["admin_name"],
                        0,
                        1
                    )
                );

                ?>

            </div>


            <div class="user-info">

                <strong>

                    <?php
                    echo htmlspecialchars(
                        $_SESSION["admin_name"]
                    );
                    ?>

                </strong>

                <span>
                    Administrator
                </span>

            </div>


        </div>


    </header>



    <section class="content">


        <!-- =========================
             STATS
        ========================= -->

        <div class="stats">


            <div class="stat-card">

                <div class="stat-info">

                    <span>
                        TOTAL HOTELS
                    </span>

                    <strong>
                        <?php echo $totalHotels; ?>
                    </strong>

                </div>

                <div class="stat-icon">

                    <i class="fa-solid fa-hotel"></i>

                </div>

            </div>



            <div class="stat-card">

                <div class="stat-info">

                    <span>
                        TOTAL BOOKINGS
                    </span>

                    <strong>
                        <?php echo $totalBookings; ?>
                    </strong>

                </div>

                <div class="stat-icon">

                    <i class="fa-solid fa-calendar-check"></i>

                </div>

            </div>



            <div class="stat-card">

                <div class="stat-info">

                    <span>
                        CUSTOMERS
                    </span>

                    <strong>
                        <?php echo $totalCustomers; ?>
                    </strong>

                </div>

                <div class="stat-icon">

                    <i class="fa-solid fa-users"></i>

                </div>

            </div>



            <div class="stat-card">

                <div class="stat-info">

                    <span>
                        REVENUE
                    </span>

                    <strong>
                        ₹<?php
                        echo number_format(
                            $totalRevenue
                        );
                        ?>
                    </strong>

                </div>

                <div class="stat-icon">

                    <i class="fa-solid fa-indian-rupee-sign"></i>

                </div>

            </div>


        </div>



        <!-- =========================
             RECENT BOOKINGS
        ========================= -->

        <div class="section">


            <div class="section-head">

                <h2>
                    Recent Bookings
                </h2>

                <a
                    href="bookings.php"
                    class="view-all"
                >
                    View All →
                </a>

            </div>


            <div class="table-wrap">


                <table>


                    <thead>

                        <tr>

                            <th>
                                Guest
                            </th>

                            <th>
                                Hotel
                            </th>

                            <th>
                                Check-in
                            </th>

                            <th>
                                Check-out
                            </th>

                            <th>
                                Amount
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php if (
                        mysqli_num_rows(
                            $recentBookings
                        ) > 0
                    ): ?>


                        <?php while (
                            $booking =
                            mysqli_fetch_assoc(
                                $recentBookings
                            )
                        ): ?>


                            <tr>


                                <td>

                                    <div class="guest-name">

                                        <?php
                                        echo htmlspecialchars(
                                            $booking['guest_name']
                                        );
                                        ?>

                                    </div>

                                </td>


                                <td>

                                    <div class="hotel-name">

                                        <?php
                                        echo htmlspecialchars(
                                            $booking['hotel_name']
                                            ?? 'Unknown Hotel'
                                        );
                                        ?>

                                    </div>

                                </td>


                                <td>

                                    <span class="date">

                                        <?php
                                        echo htmlspecialchars(
                                            $booking['check_in']
                                        );
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <span class="date">

                                        <?php
                                        echo htmlspecialchars(
                                            $booking['check_out']
                                        );
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <span class="amount">

                                        ₹<?php

                                        echo number_format(
                                            $booking['total_amount']
                                        );

                                        ?>

                                    </span>

                                </td>


                                <td>


                                    <?php

                                    $status =
                                        strtolower(
                                            $booking[
                                                'booking_status'
                                            ]
                                        );

                                    ?>


                                    <span
                                        class="status
                                        <?php echo $status; ?>"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $booking[
                                                'booking_status'
                                            ]
                                        );
                                        ?>

                                    </span>


                                </td>


                            </tr>


                        <?php endwhile; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="6"
                                style="
                                    text-align:center;
                                    color:#7b8593;
                                    padding:35px;
                                "
                            >

                                No bookings yet.

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>


                </table>


            </div>


        </div>


    </section>


</main>


</body>

</html>