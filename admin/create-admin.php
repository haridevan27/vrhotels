<?php

include("../includes/db.php");

$fullname = "VR Hotels Admin";
$email = "admin@vrhotels.com";
$phone = "9876543210";
$password = "admin123";

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql = "
    INSERT INTO users
    (fullname, email, phone, password, role)
    VALUES (?, ?, ?, ?, 'admin')
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $fullname,
    $email,
    $phone,
    $hashedPassword
);

if (mysqli_stmt_execute($stmt)) {

    echo "<h2 style='color:green'>Admin Created Successfully!</h2>";

    echo "<p>Email: <strong>admin@vrhotels.com</strong></p>";

    echo "<p>Password: <strong>admin123</strong></p>";

} else {

    echo "Error: " . mysqli_stmt_error($stmt);

}
?>