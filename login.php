<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['name'];
            header(header:"Location: https://phenomenal-kheer-a53a1e.netlify.app/");
exit();

            
        } else {
            echo "Wrong password";
        }
    } else {
        echo "User not found";
    }
}
?>