<?php
session_start();

include("../includes/db.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $error = "Please enter email and password.";

    } else {

        $sql = "
            SELECT id, fullname, email, password
            FROM users
            WHERE email = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $user["password"])) {

                $_SESSION["admin_id"] = $user["id"];
                $_SESSION["admin_name"] = $user["fullname"];
                $_SESSION["admin_email"] = $user["email"];

                header("Location: dashboard.php");
                exit;

            } else {

                $error = "Invalid email or password.";

            }

        } else {

            $error = "Invalid email or password.";

        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | VR HOTELS</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    font-family: Arial, sans-serif;

    background:
        linear-gradient(
            135deg,
            #061525,
            #0b315f
        );

    display: flex;
    align-items: center;
    justify-content: center;
}

.login-wrapper {
    width: min(420px, 92%);
}

.login-card {
    background: #fff;

    border-radius: 18px;

    padding: 38px;

    box-shadow:
        0 25px 70px rgba(0,0,0,.25);
}

.logo {
    text-align: center;
    margin-bottom: 25px;
}

.logo img {
    width: 180px;
    max-width: 100%;
}

.badge {
    text-align: center;

    font-size: 10px;

    letter-spacing: 2px;

    color: #777;

    margin-top: 8px;
}

.login-card h1 {
    text-align: center;

    color: #071525;

    font-size: 24px;

    margin-top: 25px;

    margin-bottom: 8px;
}

.subtitle {
    text-align: center;

    color: #7b8491;

    font-size: 12px;

    margin-bottom: 25px;
}

.error {
    background: #fff0f0;

    border: 1px solid #ffd0d0;

    color: #c62828;

    padding: 11px;

    border-radius: 7px;

    font-size: 12px;

    margin-bottom: 17px;

    text-align: center;
}

.field {
    margin-bottom: 17px;
}

.field label {
    display: block;

    font-size: 11px;

    font-weight: bold;

    color: #263246;

    margin-bottom: 7px;
}

.field input {
    width: 100%;

    padding: 13px 14px;

    border: 1px solid #dce2ea;

    border-radius: 8px;

    outline: none;

    font-size: 13px;
}

.field input:focus {
    border-color: #0a3c7d;

    box-shadow:
        0 0 0 3px rgba(10,60,125,.08);
}

.login-btn {
    width: 100%;

    border: none;

    padding: 14px;

    border-radius: 8px;

    background: #062b63;

    color: white;

    font-size: 12px;

    font-weight: bold;

    cursor: pointer;

    transition: .3s;
}

.login-btn:hover {
    background: #d6a928;

    color: #071525;
}

.back-home {
    display: block;

    text-align: center;

    margin-top: 20px;

    color: #687384;

    text-decoration: none;

    font-size: 11px;
}

.back-home:hover {
    color: #062b63;
}

.footer {
    text-align: center;

    margin-top: 20px;

    color: rgba(255,255,255,.65);

    font-size: 10px;
}

</style>

</head>


<body>


<div class="login-wrapper">


    <div class="login-card">


        <div class="logo">

            <img
                src="../assets/images/vr-hotels-logo.png"
                alt="VR HOTELS"
            >

            <div class="badge">
                ADMIN PANEL
            </div>

        </div>


        <h1>
            Welcome Back
        </h1>


        <p class="subtitle">
            Sign in to manage VR HOTELS
        </p>


        <?php if ($error !== ""): ?>

            <div class="error">

                <?php
                echo htmlspecialchars($error);
                ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            action=""
        >


            <div class="field">

                <label>
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="admin@example.com"
                    required
                >

            </div>


            <div class="field">

                <label>
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>


            <button
                type="submit"
                class="login-btn"
            >
                LOGIN TO ADMIN PANEL
            </button>


        </form>


        <a
            href="../index.php"
            class="back-home"
        >
            ← Back to VR HOTELS
        </a>


    </div>


    <div class="footer">
        VR HOTELS • Admin Management System
    </div>


</div>


</body>

</html>