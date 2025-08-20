<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mobile = $_POST['mobile'];
    $input_password = $_POST['password'];
    
    $sql = "SELECT * FROM user WHERE mobile = '$mobile'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();
        
        if ($user['password'] === $input_password) {

            echo "<h2>Login Successful!</h2>";
            echo "<p>Welcome, " . $user['username'] . "!</p>";
            echo "<p><a href='index.html'>Logout</a></p>";
        } else {

            echo "Invalid password.";
            echo "<br><a href='index.html'>Try again</a>";
        }
    } else {

        echo "No user found with mobile: " . $mobile;
        echo "<br><a href='index.html'>Try again</a>";
    }
}


$conn->close();
?>