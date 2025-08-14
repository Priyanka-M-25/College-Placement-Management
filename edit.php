<?php

$register_no = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $last_name = $_POST["lname"];
    $dob = $_POST["dob"];
    $phone_number = $_POST["phonenumber"];
    $address = $_POST["address"];
    $register_no = $_POST["register_no"]; // Added to retrieve register number

    // TODO: Add code to update the data in the database
    // Example using MySQLi prepared statement:

    $mysqli = new mysqli("localhost", "root", "", "project");

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    $query = "UPDATE student SET `Last Name`=?, `DOB`=?, `Phone Number`=?, `Address`=? WHERE `Register No`=?";

    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("sssss", $last_name, $dob, $phone_number, $address, $register_no);

    if ($stmt->execute()) {
    // Record updated successfully
    // You can redirect to another page or display a success message here
    echo "Record updated successfully"; // <- Corrected line
} else {
    echo "Error: " . $query . "<br>" . $mysqli->error;
}

    $stmt->close();
    $mysqli->close();
} elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["registerNo"])) {
    // Retrieve register number from the URL parameters
    $register_no = $_GET["registerNo"];
} else {
    // Default value or handle the error as needed
    $register_no = "";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href=".css">
</head>
<body>
    <div id="add-student-content" class="content">
        <center>
            <h1> EDIT STUDENT </h1><br>


            <form id="student-form" method="post" action=""> <!-- Corrected action -->
                <table width="400">
                    <tr>
                        <td height="30"><br>Last Name</br></td>
                        <td><input type="text" id="last_name" name="lname" onkeypress="return (event.charCode > 64 &&
                            event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)"></td>
                    </tr>


                    <tr>
                        <td><br>DOB </font></br></td>
                        <td><input type="date" id="dob" name="dob"></td>
                    </tr>
                    <tr>
                        <td><br>Phone Number </font></br></td>
                        <td><input type="number" name="phonenumber" onKeyDown="if(this.value.length==10 && event.keyCode!=8) return false;" id="phone_number"></td>
                    </tr>
                    <tr>
                        <td><br>Address</br></td>
                        <td><textarea id="address" name="address"></textarea></td>
                    </tr>

                    <input type="hidden" name="register_no" value="<?php echo htmlspecialchars($register_no); ?>"> <!-- Corrected name attribute -->
                </table>
                <div style="margin-top: 30px;"></div>
                <div style="display: flex; gap: 10px; justify-content: center;">
                    <center><input type="submit" value="SAVE CHANGES" style="margin-left: 10px"></center><br><br>
                    <center><input type="button" value="EXIT" onclick="navigateToMscCst()" style="margin-left: 10px"></center><br><br>
                </div>
            </form>
        </center>
    </div>

    <script>
        function navigateToMscCst() {
            window.location.href = 'msccst.php';
        }
    </script>
</body>
</html>
