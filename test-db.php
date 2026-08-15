<?php

include("includes/db.php");

echo "<h2>Database Connection Test</h2>";

echo "<p style='color:green;'>
Database Connected Successfully
</p>";

echo "<p>
Connected Database:
<strong>";

echo mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT DATABASE() AS db")
)['db'];

echo "</strong>
</p>";


/* TEST HOTEL QUERY */

$sql = "
    SELECT id, name, location, status
    FROM hotels
    WHERE status = 'Available'
    AND (
        LOWER(name) LIKE LOWER('%tiruchendur%')
        OR LOWER(location) LIKE LOWER('%tiruchendur%')
    )
";

$result = mysqli_query($conn, $sql);


echo "<h3>Search Test: Tiruchendur</h3>";

echo "<p>
Hotels Found:
<strong>" .
mysqli_num_rows($result) .
"</strong>
</p>";


while ($hotel = mysqli_fetch_assoc($result)) {

    echo "<hr>";

    echo "<strong>ID:</strong> "
        . $hotel['id'];

    echo "<br>";

    echo "<strong>Name:</strong> "
        . htmlspecialchars($hotel['name']);

    echo "<br>";

    echo "<strong>Location:</strong> "
        . htmlspecialchars($hotel['location']);

    echo "<br>";

    echo "<strong>Status:</strong> "
        . htmlspecialchars($hotel['status']);
}

?>