<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include("../includes/db.php");


// ==========================================
// GET HOTEL ID
// ==========================================

$hotelId = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;


if ($hotelId <= 0) {
    header("Location: hotels.php?error=invalid");
    exit;
}


// ==========================================
// CHECK HOTEL EXISTS
// ==========================================

$sql = "
    SELECT id, name, image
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

    mysqli_stmt_close($stmt);

    header("Location: hotels.php?error=notfound");

    exit;
}


$hotel = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


// ==========================================
// CHECK EXISTING BOOKINGS
// ==========================================

$bookingSql = "
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE hotel_id = ?
";

$bookingStmt = mysqli_prepare(
    $conn,
    $bookingSql
);

mysqli_stmt_bind_param(
    $bookingStmt,
    "i",
    $hotelId
);

mysqli_stmt_execute($bookingStmt);

$bookingResult =
    mysqli_stmt_get_result($bookingStmt);

$bookingData =
    mysqli_fetch_assoc($bookingResult);

$bookingCount =
    (int)$bookingData['total'];

mysqli_stmt_close($bookingStmt);


// ==========================================
// DON'T DELETE HOTEL WITH BOOKINGS
// ==========================================

if ($bookingCount > 0) {

    header(
        "Location: hotels.php?error=hasbookings"
    );

    exit;
}


// ==========================================
// DELETE HOTEL
// ==========================================

$deleteSql = "
    DELETE FROM hotels
    WHERE id = ?
";

$deleteStmt = mysqli_prepare(
    $conn,
    $deleteSql
);

mysqli_stmt_bind_param(
    $deleteStmt,
    "i",
    $hotelId
);


if (mysqli_stmt_execute($deleteStmt)) {

    mysqli_stmt_close($deleteStmt);


    // ======================================
    // DELETE IMAGE
    // ======================================

    $imageName =
        basename(
            $hotel['image'] ?? ''
        );


    if (
        $imageName !== "" &&
        $imageName !== "default-hotel.jpg"
    ) {

        $imagePath =
            "../uploads/hotels/" .
            $imageName;


        if (
            file_exists($imagePath)
        ) {

            unlink($imagePath);

        }
    }


    header(
        "Location: hotels.php?deleted=1"
    );

    exit;

}


mysqli_stmt_close($deleteStmt);


header(
    "Location: hotels.php?error=deletefailed"
);

exit;

?>