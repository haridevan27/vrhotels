<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include("../includes/db.php");


// ==========================================
// FETCH HOTELS
// ==========================================

$search = trim($_GET['search'] ?? '');

if ($search !== '') {

    $searchValue = "%" . $search . "%";

    $sql = "
        SELECT *
        FROM hotels
        WHERE name LIKE ?
           OR location LIKE ?
        ORDER BY id DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $searchValue,
        $searchValue
    );

    mysqli_stmt_execute($stmt);

    $hotels = mysqli_stmt_get_result($stmt);

} else {

    $hotels = mysqli_query(
        $conn,
        "SELECT *
         FROM hotels
         ORDER BY id DESC"
    );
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
    Hotels | VR HOTELS Admin
</title>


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


/* ==========================================
   SIDEBAR
========================================== */

.sidebar {
    position: fixed;

    top: 0;
    left: 0;
    bottom: 0;

    width: 245px;

    background: #071525;

    padding: 25px 15px;

    color: white;

    z-index: 10;
}

.logo {
    text-align: center;

    padding-bottom: 25px;

    border-bottom:
        1px solid rgba(255,255,255,.1);
}

.logo img {
    width: 155px;
    max-width: 100%;
}

.admin-label {
    color: #8f9bac;

    font-size: 9px;

    letter-spacing: 2px;

    margin-top: 7px;
}


.menu {
    margin-top: 25px;
}

.menu-title {
    color: #68768a;

    font-size: 9px;

    letter-spacing: 1.5px;

    margin:
        0 10px 10px;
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


/* ==========================================
   MAIN
========================================== */

.main {
    margin-left: 245px;

    min-height: 100vh;
}


/* ==========================================
   TOPBAR
========================================== */

.topbar {
    height: 75px;

    background: white;

    border-bottom:
        1px solid #e4e8ee;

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


/* ==========================================
   CONTENT
========================================== */

.content {
    padding: 30px;
}


/* ==========================================
   HEADER
========================================== */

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

.add-btn {
    display: inline-flex;

    align-items: center;

    gap: 8px;

    background: #062b63;

    color: white;

    padding: 12px 17px;

    border-radius: 8px;

    font-size: 11px;

    font-weight: bold;

    transition: .25s;
}

.add-btn:hover {
    background: #d6a928;

    color: #071525;
}


/* ==========================================
   TOOLBAR
========================================== */

.toolbar {
    background: white;

    border:
        1px solid #e2e7ed;

    border-radius: 11px;

    padding: 15px;

    margin-bottom: 20px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 15px;
}

.search-form {
    display: flex;

    width: min(400px, 100%);
}

.search-form input {
    flex: 1;

    border:
        1px solid #dce2ea;

    border-right: none;

    border-radius:
        7px 0 0 7px;

    padding: 11px 13px;

    outline: none;

    font-size: 12px;
}

.search-form input:focus {
    border-color: #062b63;
}

.search-btn {
    border: none;

    background: #062b63;

    color: white;

    padding: 0 17px;

    border-radius:
        0 7px 7px 0;

    cursor: pointer;
}

.search-btn:hover {
    background: #d6a928;

    color: #071525;
}

.total-count {
    color: #7a8492;

    font-size: 10px;
}


/* ==========================================
   ALERTS
========================================== */

.alert {
    padding: 13px 16px;

    border-radius: 8px;

    margin-bottom: 18px;

    font-size: 11px;
}

.success {
    background: #eaf8ef;

    color: #277943;

    border:
        1px solid #c9ecd4;
}

.error {
    background: #fff0f0;

    color: #c62828;

    border:
        1px solid #ffd0d0;
}


/* ==========================================
   HOTEL TABLE
========================================== */

.table-card {
    background: white;

    border:
        1px solid #e2e7ed;

    border-radius: 12px;

    overflow: hidden;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;

    border-collapse: collapse;

    min-width: 850px;
}

thead {
    background: #fafbfc;
}

th {
    text-align: left;

    padding: 14px 18px;

    border-bottom:
        1px solid #e5e9ef;

    color: #7b8593;

    font-size: 9px;

    text-transform: uppercase;

    letter-spacing: .4px;
}

td {
    padding: 15px 18px;

    border-bottom:
        1px solid #edf0f4;

    font-size: 11px;

    vertical-align: middle;
}

tbody tr:hover {
    background: #fcfdff;
}

.hotel-image {
    width: 75px;
    height: 58px;

    border-radius: 8px;

    object-fit: cover;

    border:
        1px solid #e0e5eb;
}

.hotel-info strong {
    display: block;

    color: #172033;

    font-size: 12px;

    margin-bottom: 5px;
}

.hotel-info span {
    color: #7b8593;

    font-size: 10px;
}

.price {
    color: #062b63;

    font-weight: bold;

    white-space: nowrap;
}

.rating {
    color: #8a6500;

    font-weight: bold;

    white-space: nowrap;
}

.status {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 6px 9px;

    border-radius: 20px;

    font-size: 8px;

    font-weight: bold;
}

.status.available {
    background: #e8f7ed;

    color: #278444;
}

.status.unavailable {
    background: #fff0f0;

    color: #c62828;
}

.actions {
    display: flex;

    gap: 7px;
}

.action-btn {
    width: 31px;
    height: 31px;

    border-radius: 7px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 11px;
}

.edit-btn {
    background: #eef4fb;

    color: #062b63;
}

.edit-btn:hover {
    background: #062b63;

    color: white;
}

.delete-btn {
    background: #fff0f0;

    color: #c62828;
}

.delete-btn:hover {
    background: #c62828;

    color: white;
}


/* ==========================================
   EMPTY
========================================== */

.empty {
    text-align: center;

    padding: 60px 20px;

    color: #7b8593;
}

.empty i {
    font-size: 35px;

    margin-bottom: 15px;

    color: #c7ced8;
}

.empty h3 {
    color: #4d5868;

    font-size: 15px;

    margin-bottom: 6px;
}

.empty p {
    font-size: 11px;
}


/* ==========================================
   MOBILE
========================================== */

@media(max-width: 900px) {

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

}

@media(max-width: 650px) {

    .topbar {
        padding: 0 15px;
    }

    .user-info {
        display: none;
    }

    .content {
        padding: 15px;
    }

    .page-header {
        align-items: flex-start;

        gap: 15px;

        flex-direction: column;
    }

    .toolbar {
        flex-direction: column;

        align-items: stretch;
    }

    .search-form {
        width: 100%;
    }

}

</style>

</head>


<body>


<!-- ==========================================
     SIDEBAR
========================================== -->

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


        <a
            href="hotels.php"
            class="active"
        >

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



<!-- ==========================================
     MAIN
========================================== -->

<main class="main">


    <header class="topbar">


        <div>

            <h1>
                Hotel Management
            </h1>

            <p>
                Manage your VR HOTELS properties
            </p>

        </div>


        <div class="admin-user">


            <div class="avatar">

                <?php

                echo strtoupper(
                    substr(
                        $_SESSION['admin_name'],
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
                        $_SESSION['admin_name']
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


        <!-- ==================================
             PAGE HEADER
        ================================== -->

        <div class="page-header">


            <div>

                <h2>
                    All Hotels
                </h2>

                <p>
                    Add, edit and manage your hotel listings.
                </p>

            </div>


            <a
                href="add-hotel.php"
                class="add-btn"
            >

                <i class="fa-solid fa-plus"></i>

                Add New Hotel

            </a>


        </div>



        <!-- ==================================
             ALERTS
        ================================== -->


        <?php if (
            isset($_GET['added'])
        ): ?>

            <div class="alert success">

                <i class="fa-solid fa-circle-check"></i>

                Hotel added successfully.

            </div>

        <?php endif; ?>


        <?php if (
            isset($_GET['updated'])
        ): ?>

            <div class="alert success">

                <i class="fa-solid fa-circle-check"></i>

                Hotel updated successfully.

            </div>

        <?php endif; ?>


        <?php if (
            isset($_GET['deleted'])
        ): ?>

            <div class="alert success">

                <i class="fa-solid fa-circle-check"></i>

                Hotel deleted successfully.

            </div>

        <?php endif; ?>


        <?php if (
            isset($_GET['error'])
        ): ?>


            <div class="alert error">


                <?php

                $errorType =
                    $_GET['error'];


                if (
                    $errorType === 'hasbookings'
                ) {

                    echo
                        '<i class="fa-solid fa-triangle-exclamation"></i>
                        This hotel cannot be deleted because it has existing bookings.';

                } elseif (
                    $errorType === 'notfound'
                ) {

                    echo
                        'Hotel not found.';

                } elseif (
                    $errorType === 'invalid'
                ) {

                    echo
                        'Invalid hotel ID.';

                } else {

                    echo
                        'Unable to delete the hotel.';

                }

                ?>


            </div>


        <?php endif; ?>



        <!-- ==================================
             SEARCH TOOLBAR
        ================================== -->

        <div class="toolbar">


            <form
                method="GET"
                class="search-form"
            >


                <input
                    type="text"
                    name="search"
                    placeholder="Search hotel name or location..."
                    value="<?php
                        echo htmlspecialchars(
                            $search
                        );
                    ?>"
                >


                <button
                    type="submit"
                    class="search-btn"
                >

                    <i class="fa-solid fa-magnifying-glass"></i>

                </button>


            </form>


            <div class="total-count">

                <?php

                echo mysqli_num_rows(
                    $hotels
                );

                ?>

                hotel(s) found

            </div>


        </div>



        <!-- ==================================
             HOTEL TABLE
        ================================== -->

        <div class="table-card">


            <div class="table-wrap">


                <?php if (
                    mysqli_num_rows($hotels) > 0
                ): ?>


                    <table>


                        <thead>

                            <tr>

                                <th>
                                    Image
                                </th>

                                <th>
                                    Hotel
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Rating
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                        <?php while (
                            $row =
                            mysqli_fetch_assoc(
                                $hotels
                            )
                        ): ?>


                            <?php

                            $image =
                                trim(
                                    $row['image']
                                    ?? ''
                                );

                            if (
                                $image === ''
                            ) {

                                $image =
                                    'default-hotel.jpg';

                            }

                            $imagePath =
                                "../uploads/hotels/" .
                                basename($image);

                            ?>


                            <tr>


                                <!-- IMAGE -->

                                <td>

                                    <img
                                        src="<?php
                                            echo htmlspecialchars(
                                                $imagePath
                                            );
                                        ?>"
                                        class="hotel-image"
                                        alt="<?php
                                            echo htmlspecialchars(
                                                $row['name']
                                            );
                                        ?>"
                                        onerror="
                                            this.src='../assets/images/default-hotel.jpg';
                                        "
                                    >

                                </td>


                                <!-- HOTEL -->

                                <td>

                                    <div class="hotel-info">

                                        <strong>

                                            <?php

                                            echo htmlspecialchars(
                                                $row['name']
                                            );

                                            ?>

                                        </strong>


                                        <span>

                                            <i
                                                class="fa-solid fa-location-dot"
                                            ></i>

                                            <?php

                                            echo htmlspecialchars(
                                                $row['location']
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </td>


                                <!-- PRICE -->

                                <td>

                                    <span class="price">

                                        ₹<?php

                                        echo number_format(
                                            (float)$row['price']
                                        );

                                        ?>

                                        <small>
                                            / night
                                        </small>

                                    </span>

                                </td>


                                <!-- RATING -->

                                <td>

                                    <span class="rating">

                                        <i
                                            class="fa-solid fa-star"
                                        ></i>

                                        <?php

                                        echo number_format(
                                            (float)(
                                                $row['rating']
                                                ?? 0
                                            ),
                                            1
                                        );

                                        ?>

                                    </span>

                                </td>


                                <!-- STATUS -->

                                <td>


                                    <?php

                                    $status =
                                        $row['status']
                                        ?? 'Available';

                                    $statusClass =
                                        strtolower(
                                            $status
                                        ) === 'available'
                                        ? 'available'
                                        : 'unavailable';

                                    ?>


                                    <span
                                        class="status
                                        <?php
                                        echo $statusClass;
                                        ?>"
                                    >

                                        <i
                                            class="fa-solid
                                            fa-circle"
                                        ></i>

                                        <?php

                                        echo htmlspecialchars(
                                            $status
                                        );

                                        ?>

                                    </span>


                                </td>


                                <!-- ACTIONS -->

                                <td>


                                    <div class="actions">


                                        <a
                                            href="edit-hotel.php?id=<?php
                                                echo (int)$row['id'];
                                            ?>"
                                            class="action-btn edit-btn"
                                            title="Edit Hotel"
                                        >

                                            <i
                                                class="fa-solid fa-pen"
                                            ></i>

                                        </a>


                                        <a
                                            href="delete-hotel.php?id=<?php
                                                echo (int)$row['id'];
                                            ?>"
                                            class="action-btn delete-btn"
                                            title="Delete Hotel"
                                            onclick="
                                                return confirm(
                                                    'Are you sure you want to delete this hotel?'
                                                );
                                            "
                                        >

                                            <i
                                                class="fa-solid fa-trash"
                                            ></i>

                                        </a>


                                    </div>


                                </td>


                            </tr>


                        <?php endwhile; ?>


                        </tbody>


                    </table>


                <?php else: ?>


                    <div class="empty">

                        <i
                            class="fa-solid fa-hotel"
                        ></i>

                        <h3>
                            No hotels found
                        </h3>

                        <p>
                            Add your first hotel to get started.
                        </p>

                    </div>


                <?php endif; ?>


            </div>


        </div>


    </section>


</main>


</body>

</html>