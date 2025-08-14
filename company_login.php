






<?php
$email = $_POST['email'];
$password = $_POST['password'];

$con = mysqli_connect("localhost", "root", "", "project");
if (!$con) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

// Use mysqli_real_escape_string to prevent SQL injection
$email = mysqli_real_escape_string($con, $email);
$password = mysqli_real_escape_string($con, $password);

// Check if the user is registered with the provided email and dob
$sql = "SELECT * FROM company WHERE `Email` = '$email' AND `Password` = '$password'";
$result = mysqli_query($con, $sql);

if (!$result) {
    echo "Error executing query: " . mysqli_error($con);
    mysqli_close($con);
    exit;
}

if (mysqli_num_rows($result) == 1) {
    // Login successful, set session variable and redirect to the dashboard
    session_start();
     $row = mysqli_fetch_assoc($result);
    $_SESSION['user_email'] = $row['Email'];
    $_SESSION['company_name'] = $row['Company Name'];
    $_SESSION['phone_number'] = $row['Phone Number'];

    header("Location: companydashboard.php");
} else {
    echo "Login not successful. Email or password  is incorrect.";
}

mysqli_close($con);
?>

