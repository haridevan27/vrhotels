<?php

$pageTitle = "Contact Us | VR HOTELS";

include("includes/db.php");
include("includes/header.php");
include("includes/navbar.php");

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === "" || $email === "" || $message === "") {

        $error = "Please fill all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $sql = "
            INSERT INTO contact_messages
            (name, email, phone, subject, message)
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $name,
                $email,
                $phone,
                $subject,
                $message
            );

            if (mysqli_stmt_execute($stmt)) {

                $success =
                    "Thank you! Your message has been sent successfully.";

            } else {

                $error =
                    "Unable to send your message. Please try again.";

            }

            mysqli_stmt_close($stmt);

        } else {

            $error = "Database connection error.";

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

<title>Contact Us | VR HOTELS</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f7f8fa;
    color: #172033;
}


/* HERO */

.contact-hero {
    background: #071525;
    color: white;
    text-align: center;
    padding: 75px 20px;
}

.contact-hero small {
    color: #d6a928;
    font-size: 10px;
    letter-spacing: 4px;
    font-weight: bold;
}

.contact-hero h1 {
    font-size: clamp(38px, 6vw, 62px);
    margin: 15px 0 10px;
}

.contact-hero p {
    color: #bfc8d5;
    font-size: 14px;
}


/* MAIN */

.contact-section {
    width: min(1100px, 90%);
    margin: 60px auto 80px;
}

.contact-grid {
    display: grid;
    grid-template-columns: 0.8fr 1.2fr;
    gap: 25px;
}


/* INFO */

.contact-info {
    background: #071525;
    color: white;
    border-radius: 16px;
    padding: 35px;
}

.contact-info small {
    color: #d6a928;
    font-size: 10px;
    letter-spacing: 3px;
    font-weight: bold;
}

.contact-info h2 {
    font-size: 30px;
    margin: 15px 0;
}

.contact-info > p {
    color: #bfc8d5;
    font-size: 12px;
    line-height: 1.8;
    margin-bottom: 30px;
}

.info-item {
    display: flex;
    gap: 14px;
    margin: 22px 0;
}

.info-icon {
    min-width: 40px;
    height: 40px;
    background: rgba(255,255,255,.08);
    border-radius: 9px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: #d6a928;
}

.info-item strong {
    display: block;
    font-size: 11px;
    margin-bottom: 5px;
}

.info-item span {
    color: #bfc8d5;
    font-size: 11px;
}


/* FORM */

.contact-form {
    background: white;
    border: 1px solid #e3e7ec;
    border-radius: 16px;
    padding: 35px;
}

.contact-form h2 {
    margin: 0 0 7px;
    font-size: 25px;
}

.form-subtitle {
    color: #7a8492;
    font-size: 11px;
    margin-bottom: 25px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 17px;
}

.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    font-size: 10px;
    font-weight: bold;
    margin-bottom: 7px;
}

input,
textarea {
    width: 100%;
    padding: 12px 13px;

    border: 1px solid #dce2ea;
    border-radius: 8px;

    outline: none;

    font-family: inherit;
    font-size: 12px;
}

textarea {
    height: 130px;
    resize: vertical;
}

input:focus,
textarea:focus {
    border-color: #062b63;
    box-shadow:
        0 0 0 3px rgba(6,43,99,.06);
}

.submit-btn {
    border: none;
    background: #062b63;
    color: white;

    padding: 13px 23px;
    border-radius: 8px;

    cursor: pointer;

    font-size: 11px;
    font-weight: bold;

    margin-top: 20px;
}

.submit-btn:hover {
    background: #d6a928;
    color: #071525;
}


/* ALERT */

.alert {
    padding: 12px 14px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 11px;
}

.success {
    background: #eaf8ef;
    color: #267842;
    border: 1px solid #c9ecd4;
}

.error {
    background: #fff0f0;
    color: #c62828;
    border: 1px solid #ffd0d0;
}


/* RESPONSIVE */

@media(max-width: 750px) {

    .contact-grid {
        grid-template-columns: 1fr;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }

    .contact-info,
    .contact-form {
        padding: 25px;
    }

}

</style>

</head>


<body>


<section class="contact-hero">

    <small>
        GET IN TOUCH
    </small>

    <h1>
        Contact VR HOTELS
    </h1>

    <p>
        Have a question? We're here to help you.
    </p>

</section>



<section class="contact-section">

    <div class="contact-grid">


        <!-- CONTACT INFORMATION -->

        <div class="contact-info">

            <small>
                CONTACT INFORMATION
            </small>

            <h2>
                Let's Talk.
            </h2>

            <p>
                Whether you need help finding a hotel,
                have a booking question, or want to know
                more about VR HOTELS, send us a message.
            </p>


            <div class="info-item">

                <div class="info-icon">
                    📍
                </div>

                <div>

                    <strong>
                        Location
                    </strong>

                    <span>
                        Tiruchendur, Tamil Nadu
                    </span>

                </div>

            </div>


            <div class="info-item">

                <div class="info-icon">
                    ✉
                </div>

                <div>

                    <strong>
                        Email
                    </strong>

                    <span>
                        support@vrhotels.com
                    </span>

                </div>

            </div>


            <div class="info-item">

                <div class="info-icon">
                    ☎
                </div>

                <div>

                    <strong>
                        Phone
                    </strong>

                    <span>
                        +91 00000 00000
                    </span>

                </div>

            </div>


        </div>



        <!-- CONTACT FORM -->

        <div class="contact-form">

            <h2>
                Send Us a Message
            </h2>

            <p class="form-subtitle">
                Fill in the details below and our team will
                get back to you.
            </p>


            <?php if ($success !== ""): ?>

                <div class="alert success">

                    ✓

                    <?php
                    echo htmlspecialchars($success);
                    ?>

                </div>

            <?php endif; ?>


            <?php if ($error !== ""): ?>

                <div class="alert error">

                    ⚠

                    <?php
                    echo htmlspecialchars($error);
                    ?>

                </div>

            <?php endif; ?>


            <form
                method="POST"
                action=""
            >


                <div class="form-grid">


                    <div>

                        <label>
                            NAME *
                        </label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Your name"
                            required
                        >

                    </div>


                    <div>

                        <label>
                            EMAIL *
                        </label>

                        <input
                            type="email"
                            name="email"
                            placeholder="you@example.com"
                            required
                        >

                    </div>


                    <div>

                        <label>
                            PHONE
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            placeholder="+91"
                        >

                    </div>


                    <div>

                        <label>
                            SUBJECT
                        </label>

                        <input
                            type="text"
                            name="subject"
                            placeholder="How can we help?"
                        >

                    </div>


                    <div class="full">

                        <label>
                            MESSAGE *
                        </label>

                        <textarea
                            name="message"
                            placeholder="Write your message..."
                            required
                        ></textarea>

                    </div>


                </div>


                <button
                    type="submit"
                    class="submit-btn"
                >
                    Send Message →
                </button>


            </form>


        </div>


    </div>

</section>


</body>

</html>