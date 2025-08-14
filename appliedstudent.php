<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
     <link rel="stylesheet" href="admin.css">
 <style>
     table th {
            background-color: rgba(78, 78, 158, 0.868);
            color: #fff; /* Set text color to white */
            height: 30px; /* Set the desired height */
            padding: 30px; 
            border: 1px solid #ddd;
        }

        table {
            width: 100%;
            padding: 10px; 
            border-collapse: collapse; /* Add this to remove space between cells */
        }
        
       
          
        table tr {
            border: 1px solid #ddd;
        }

         information {
            margin-bottom: 20px; /* Adjust as needed */
        }
  </style>
<script>
  function ajaxFunction(action, companyId, studentId, firstName, email) {
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                document.getElementById("result").innerHTML = xhr.responseText;
                document.getElementById("selectBtn_" + studentId).disabled = true;
                document.getElementById("rejectBtn_" + studentId).disabled = true;
            } else {
                console.error("Error with the AJAX request");
            }
        }
    };

    var encodedFirstName = encodeURIComponent(firstName);
    var encodedEmail = encodeURIComponent(email);

    // Pass the action, companyId, studentId, firstName, and email to the server
    xhr.open("GET", "get_status.php?action=" + action + "&companyId=" + companyId + "&studentId=" + studentId + "&firstName=" + encodedFirstName + "&email=" + encodedEmail, true);
    xhr.send();
}

</script>
</head>
<body>

<div id="student-information">
    <?php
    // Enable error reporting
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Start the session
    session_start();

    // Assuming you have a MySQL database connection
    $conn = new mysqli("localhost", "root", "", "project");

    // Check the connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if company_id is set in the session
    if (!isset($_SESSION['company_id'])) {
        die("Company ID is not set in the session.");
    }

    // Retrieve company_id from the session
    $company_id = $_SESSION['company_id'];

    // Retrieve student data for the specific company
    $sql = "SELECT * FROM applyjob WHERE company_id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $company_id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            echo "<h1><center>Applied Student Information:</h1></center>";
            echo "<table border='1'>";
            echo "<tr><th>Student_Id</th><th>First Name</th><th>Email</th><th>Department</th><th>Passing out year</th><th>CGPA</th><th>Role</th><th>Action</th></tr>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                // Check if the key exists in the array before accessing it
                echo "<td>" . (isset($row["Student_Id"]) ? $row["Student_Id"] : "") . "</td>";
                echo "<td>" . (isset($row["First Name"]) ? $row["First Name"] : "") . "</td>";
                echo "<td>" . (isset($row["Email"]) ? $row["Email"] : "") . "</td>";
                echo "<td>" . (isset($row["Department"]) ? $row["Department"] : "") . "</td>";
                echo "<td>" . (isset($row["Passing_Out_Year"]) ? $row["Passing_Out_Year"] : "") . "</td>";
                echo "<td>" . (isset($row["Cgpa"]) ? $row["Cgpa"] : "") . "</td>";
                echo "<td>" . (isset($row["Role"]) ? $row["Role"] : "") . "</td>";

                // Correctly include the button element within the PHP echo statement
    echo "<td> <br> ";
echo "<button id='selectBtn_" . $row["Student_Id"] . "' onclick='ajaxFunction(\"select\", \"" . $company_id . "\", \"" . $row["Student_Id"] . "\", \"" . $row["First Name"] . "\", \"" . $row["Email"] . "\")'>select</button> <br>";

echo "<button id='rejectBtn_" . $row["Student_Id"] . "' onclick='ajaxFunction(\"reject\", \"" . $company_id . "\", \"" . $row["Student_Id"] . "\", \"" . $row["First Name"] . "\", \"" . $row["Email"] . "\")'>reject</button>";
echo "</td>";


    echo "</tr> <br> <br>"; 
            }

            echo "</table>";
            } else {
                echo "No student data found for the company.";
            }

            echo "<div style='margin-top: 23px;'></div>";
            echo "<center>";
            echo "<input type='button' value='EXIT' onclick='navigateTocompanydashboard()' style='margin-left: 5px; width: 10%; font-size: 14px; padding: 10px;'>";
            

            $stmt->close();
        } else {
            echo "Error preparing statement: " . $conn->error;
        }

        // Close the connection
        $conn->close();
        ?>

        <div id="result"></div>
    </div>

<script>
    function navigateTocompanydashboard() {
        window.location.href = 'companydashboard.php';
    }
</script>


</body>

</html>
