<?php
// Assuming you have a MySQL database connection
$conn = new mysqli("localhost", "root", "", "project");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user input to prevent SQL injection
    $companyName = mysqli_real_escape_string($conn, $_POST["cname"]);
    $phoneNumber = mysqli_real_escape_string($conn, $_POST["phonenumber"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    // Insert data into the database using prepared statements for security
    $sql = "INSERT INTO company (`Company Name`,  `Phone Number`, `Email` , `password`) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssss", $companyName, $phoneNumber, $email , $password);

        if ($stmt->execute()) {
            echo '<script>alert("Record inserted successfully");</script>';
        } else {
            echo "Error executing query: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Company</title>
 
  <script>
    function performRegistration(event) {
        event.preventDefault(); // Prevent form submission

        var companyName = document.getElementById("company_name").value;
        var phoneNumber = document.getElementById("phone_number").value;
        var email = document.getElementById("email").value;
        var password = document.getElementById("password").value;

        // Check if any of the required fields are empty
        if (!companyName || !phoneNumber || !email || !password) {
            alert("Please fill in all the fields");
            return;
        }

        // If all required fields are filled, submit the form
        document.getElementById("company-form").submit();
    }
</script>


</head>
<body>

<div id="add-company-content" class="content">
  <center>
    <h1> ADD COMPANY </h1><br>

    <form id="company-form" method="post" action="">
      <table width="400">
        <tr>
          <td height="30"><br>Company Name<font color="red"> * </font> </br></td>
          <td><input type="text" id="company_name" name="cname" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32;"></td>
        </tr>

      
        <tr>
          <td><br>Phone Number<font color="red"> * </font></br></td>
          <td><input type="number" name="phonenumber" onKeyDown="if(this.value.length==10 && event.keyCode!=8) return false;" id="phone_number"></td>
        </tr>
        
        <tr>
          <td><br>Email<font color="red"> * </font></br></td>
          <td><input type="email" id="email" name="email" pattern=".+@gmail\.com"></td>
        </tr>
         <tr>
          <td><br>Password<font color="red"> * </font></br></td>
          <td><input type="password" id="password" name="password"></td>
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
