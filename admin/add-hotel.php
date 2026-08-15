<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include("../includes/db.php");

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $rating = (float)($_POST['rating'] ?? 0);
    $status = $_POST['status'] ?? 'Available';

    /* =========================
       VALIDATION
    ========================= */

    if ($name === "" || $location === "" || $price <= 0) {

        $error = "Please fill all required fields.";

    } else {

        /* =========================
           IMAGE UPLOAD
        ========================= */

        $imageName = "default-hotel.jpg";

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] === UPLOAD_ERR_OK
        ) {

            $uploadDir = "../uploads/hotels/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $originalName = $_FILES['image']['name'];

            $tmpName = $_FILES['image']['tmp_name'];

            $fileSize = $_FILES['image']['size'];

            $extension = strtolower(
                pathinfo(
                    $originalName,
                    PATHINFO_EXTENSION
                )
            );

            $allowed = [
                'jpg',
                'jpeg',
                'png',
                'webp'
            ];

            if (!in_array($extension, $allowed)) {

                $error = "Only JPG, JPEG, PNG and WEBP images are allowed.";

            } elseif ($fileSize > 5 * 1024 * 1024) {

                $error = "Image size must be less than 5MB.";

            } else {

                $imageName =
                    time() .
                    "_" .
                    bin2hex(random_bytes(4)) .
                    "." .
                    $extension;

                $destination =
                    $uploadDir .
                    $imageName;

                if (!move_uploaded_file(
                    $tmpName,
                    $destination
                )) {

                    $error = "Unable to upload image.";

                }

            }
        }


        /* =========================
           INSERT HOTEL
        ========================= */

        if ($error === "") {

            $sql = "
                INSERT INTO hotels
                (
                    name,
                    location,
                    description,
                    price,
                    rating,
                    status,
                    image
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ";

            $stmt = mysqli_prepare(
                $conn,
                $sql
            );

            if (!$stmt) {

                $error =
                    "Database error: " .
                    mysqli_error($conn);

            } else {

                mysqli_stmt_bind_param(
                    $stmt,
                    "sssddss",
                    $name,
                    $location,
                    $description,
                    $price,
                    $rating,
                    $status,
                    $imageName
                );

                if (mysqli_stmt_execute($stmt)) {

                    header(
                        "Location: hotels.php?added=1"
                    );

                    exit;

                } else {

                    $error =
                        "Unable to add hotel: " .
                        mysqli_stmt_error($stmt);

                }

                mysqli_stmt_close($stmt);
            }
        }
    }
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
    Add Hotel | VR HOTELS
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

.topbar {
    height: 72px;
    background: #071525;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
}

.logo img {
    width: 155px;
}

.back {
    color: white;
    text-decoration: none;
    font-size: 12px;
}

.page {
    width: min(850px, 92%);
    margin: 35px auto 60px;
}

.heading {
    margin-bottom: 22px;
}

.heading h1 {
    font-size: 27px;
    color: #071525;
}

.heading p {
    margin-top: 6px;
    color: #7b8593;
    font-size: 12px;
}

.card {
    background: white;
    border: 1px solid #e2e7ed;
    border-radius: 14px;
    padding: 28px;
}

.alert {
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 12px;
}

.error {
    background: #fff0f0;
    border: 1px solid #ffd1d1;
    color: #c62828;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.field.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    margin-bottom: 7px;
    font-size: 11px;
    font-weight: bold;
    color: #263246;
}

input,
textarea,
select {
    width: 100%;
    border: 1px solid #dce2ea;
    border-radius: 8px;
    padding: 12px 13px;
    outline: none;
    font-size: 13px;
    font-family: inherit;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

input:focus,
textarea:focus,
select:focus {
    border-color: #062b63;
    box-shadow: 0 0 0 3px rgba(6,43,99,.07);
}

.file-box {
    border: 1px dashed #bfc8d5;
    border-radius: 9px;
    padding: 20px;
    background: #fafbfc;
}

.file-box input {
    border: none;
    padding: 0;
}

.help {
    color: #7b8593;
    font-size: 10px;
    margin-top: 7px;
}

.actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.btn {
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 11px;
    font-weight: bold;
}

.cancel {
    background: #eef1f5;
    color: #394454;
}

.save {
    background: #062b63;
    color: white;
}

.save:hover {
    background: #d6a928;
    color: #071525;
}

@media(max-width:650px) {

    .form-grid {
        grid-template-columns: 1fr;
    }

    .field.full {
        grid-column: auto;
    }

    .card {
        padding: 20px;
    }

}

</style>

</head>

<body>


<header class="topbar">

    <a href="dashboard.php" class="logo">

        <img
            src="../assets/images/vr-hotels-logo.png"
            alt="VR HOTELS"
        >

    </a>

    <a
        href="hotels.php"
        class="back"
    >
        ← Back to Hotels
    </a>

</header>


<main class="page">


    <div class="heading">

        <h1>
            Add New Hotel
        </h1>

        <p>
            Add a hotel to your VR HOTELS collection.
        </p>

    </div>


    <div class="card">


        <?php if ($error !== ""): ?>

            <div class="alert error">

                <?php
                echo htmlspecialchars($error);
                ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            enctype="multipart/form-data"
        >


            <div class="form-grid">


                <div class="field">

                    <label>
                        Hotel Name *
                    </label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Example: Hotel Chitra Park"
                        required
                    >

                </div>


                <div class="field">

                    <label>
                        Location *
                    </label>

                    <input
                        type="text"
                        name="location"
                        placeholder="Example: Tiruchendur"
                        required
                    >

                </div>


                <div class="field">

                    <label>
                        Price Per Night (₹) *
                    </label>

                    <input
                        type="number"
                        name="price"
                        min="1"
                        step="0.01"
                        placeholder="2500"
                        required
                    >

                </div>


                <div class="field">

                    <label>
                        Rating
                    </label>

                    <input
                        type="number"
                        name="rating"
                        min="0"
                        max="5"
                        step="0.1"
                        value="4.0"
                    >

                </div>


                <div class="field">

                    <label>
                        Status
                    </label>

                    <select name="status">

                        <option value="Available">
                            Available
                        </option>

                        <option value="Unavailable">
                            Unavailable
                        </option>

                    </select>

                </div>


                <div class="field">

                    <label>
                        Hotel Image
                    </label>

                    <div class="file-box">

                        <input
                            type="file"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <div class="help">
                            JPG, JPEG, PNG or WEBP • Max 5MB
                        </div>

                    </div>

                </div>


                <div class="field full">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                        placeholder="Describe the hotel, facilities, rooms, nearby attractions..."
                    ></textarea>

                </div>


            </div>


            <div class="actions">

                <a
                    href="hotels.php"
                    class="btn cancel"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="btn save"
                >
                    Save Hotel
                </button>

            </div>


        </form>


    </div>


</main>

</body>

</html>