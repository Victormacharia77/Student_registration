<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first  = $_POST['firstname'];
    $last   = $_POST['lastname'];
    $gender = $_POST['gender'];
    $email  = $_POST['email'];

    $sql = "INSERT INTO students (first_name, last_name, gender, email, admission_date)
            VALUES ('$first', '$last', '$gender', '$email', CURDATE())";

    if (mysqli_query($conn, $sql)) {
        echo "Student registered successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>






