<?php
// Assuming you have a MySQL database connection

// Create connection
$conn = new mysqli("localhost", "root", "", "project");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user input to prevent SQL injection
    $firstName = mysqli_real_escape_string($conn, $_POST["fname"]);
    $lastName = mysqli_real_escape_string($conn, $_POST["lname"]);
    $registerNo = mysqli_real_escape_string($conn, $_POST["registerno"]);
    $department = mysqli_real_escape_string($conn, $_POST["department"]);
    $dob = mysqli_real_escape_string($conn, $_POST["dob"]);
    $phoneNumber = mysqli_real_escape_string($conn, $_POST["phonenumber"]);
    $residentialAddress = mysqli_real_escape_string($conn, $_POST["address"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);

    // Insert data into the database using prepared statements for security
    $sql = "INSERT INTO student (`First Name`,  `Last Name`, `Register No`, `Department`, `DOB`, `Phone Number`, `Address`, `Email`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssssss", $firstName, $lastName, $registerNo, $department, $dob, $phoneNumber, $residentialAddress, $email);

        if ($stmt->execute()) {
            echo '<script> echo "Record inserted successfully"; </script>';
        } else {
            echo "Error executing query: " . $stmt->error;
        }
    } else {
        echo "Error preparing statement: " . $conn->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Student</title>
  <link rel="stylesheet" href="styles.css">
  <script>
    function performRegistration(event) {
        event.preventDefault(); // Pre.vent form submission

        var firstName = document.getElementById("first_name").value;
        var registerNo = document.getElementById("register").value;
        var department = document.getElementById("department").value;
        var dob = document.getElementById("dob").value;
        var phoneNumber = document.getElementById("phone_number").value;
        var residentialAddress = document.getElementById("address").value;
        var email = document.getElementById("email").value;

        // Check if any of the required fields are empty
        if (!firstName || !registerNo || !department || !dob || !phoneNumber || !residentialAddress || !email) {
            alert("Please fill in all the fields");
            return;
        }

        // If all required fields are filled, submit the form
        document.getElementById("student-form").submit();
    }
</script>

</head>
<body>

<div id="add-student-content" class="content">
  <center>
    <h1> ADD STUDENT </h1><br>

    <form id="student-form" method="post" action="">
      <table width="400">
        <tr>
          <td height="30"><br>First Name<font color="red"> * </font> </br></td>
          <td><input type="text" id="first_name" name="fname" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32;"></td>
        </tr>

        <tr>
          <td height="30"><br>Last Name</br></td>
          <td><input type="text" id="last_name" name="lname" onkeypress="return (event.charCode > 64 &&
            event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)"></td>
        </tr>
        <tr>
          <td><br>Register Number<font color="red"> * </font></br></td>
          <td><input type="text" id="register" name="registerno"></td>
        </tr>
        <tr>
          <td><br>Department<font color="red"> * </font></br></td>
          <td><input type="text" id="department" name="department"></td>
        </tr>
        <tr>
          <td><br>DOB<font color="red"> * </font></br></td>
          <td><input type="date" id="dob" name="dob"></td>
        </tr>
        <tr>
          <td><br>Phone Number<font color="red"> * </font></br></td>
          <td><input type="number" name="phonenumber" onKeyDown="if(this.value.length==10 && event.keyCode!=8) return false;" id="phone_number"></td>
        </tr>
        <tr>
          <td><br>Residential Address<font color="red"> * </font></br></td>
          <td><textarea id="address" name="address"></textarea></td>
        </tr>
        <tr>
    <td><br>Email<font color="red"> * </font></br></td>
    <td><input type="email" id="email" name="email" pattern=".+@wcc\.edu\.in"></td>
</tr>


      </table>
      <div style="margin-top: 30px;"></div>
      <div style="display: flex; gap: 10px; justify-content: center;">
      <center><input type="submit" value="SAVE" onclick="performRegistration(event)" style="margin-left: 40%"></center><br><br>
      <center><input type="button" value="EXIT" onclick="navigateTodashboard()" style="margin-left: 10px"></center><br><br>
    </form>
     </div>
   
  </center>
</div>

<script>
    function navigateTodashboard() {
        window.location.href = 'dashboard.php';
    }
</script>

</body>
</html>
