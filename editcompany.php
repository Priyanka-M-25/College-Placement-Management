<?php
$company_name = '';  // Initialize $company_name to an empty string

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $phone_number = $_POST["phonenumber"];
    $password = $_POST["password"];

    // TODO: Add code to update the data in the database
    // Example using MySQLi:
    $mysqli = new mysqli("localhost", "root", "", "project");

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    

        $stmt->close();
    } else {
        echo '<script>alert("Error preparing statement");</script>';
    }

    $mysqli->close();
} else {
    // Fetch company name from the database when the page loads
    $mysqli = new mysqli("localhost", "root", "", "project");

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    $fetchQuery = "SELECT `Company Name` FROM company WHERE `Email`='email' ";  // Add a condition to select the specific company
    $result = $mysqli->query($fetchQuery);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $company_name = $row['Company Name'];
    }

    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT COMPANY</title>
 
    <script>
        function performUpdate() {
            var phoneNumber = document.getElementById("phone_number").value;
            var password = document.getElementById("password").value;
            
            if (!phoneNumber || !password) {
                alert("Please fill in all the fields");
                return false;
            }

            // Uncomment the next line if you want to submit the form
            // document.getElementById("company-form").submit();
            return true;
        }
    </script>
</head>
<body>


        </form>
    </center>
</div>

<script>
    function navigateTodashboard() {
        window.location.href = 'dashboard.php';
    }
</script>

</body>
</html>