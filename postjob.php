<?php
// Assuming you have a MySQL database connection
$conn = new mysqli("localhost", "root", "", "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

// Retrieve Company_Id from the session
if (isset($_SESSION['company_id'])) {
    $company_id = $_SESSION['company_id'];
    
    // Query to retrieve Company Name based on Company_Id
    $companyQuery = "SELECT `Company Name` FROM company WHERE `Company_Id` = ?";
    $stmtCompany = $conn->prepare($companyQuery);

    if ($stmtCompany) {
        $stmtCompany->bind_param("s", $company_id);
        $stmtCompany->execute();
        $stmtCompany->bind_result($company_name);

        // Fetch the result
        $stmtCompany->fetch();
        $stmtCompany->close();
    } else {
        echo "Error preparing statement for retrieving Company Name: " . $conn->error;
    }

    // Continue with the rest of your code...

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Sanitize user input to prevent SQL injection
       
        $role = mysqli_real_escape_string($conn, $_POST["role"]);
        $description = mysqli_real_escape_string($conn, $_POST["description"]);
        $eligibility = mysqli_real_escape_string($conn, $_POST["eligibility"]);
        $cgpa = mysqli_real_escape_string($conn, $_POST["cgpa"]);
        $ctc = mysqli_real_escape_string($conn, $_POST["ctc"]);

        // Insert data into the database using prepared statements for security
        $sql = "INSERT INTO postjob ( `Role`, `Description`, `Eligibility`, `Cgpa_above`, `CTC`, `Company_Id`) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ssssss", $role, $description, $eligibility, $cgpa, $ctc , $company_id);

            if ($stmt->execute()) {
                echo '<script> alert("Record inserted successfully"); </script>';
            } else {
                echo "Error executing query: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing statement: " . $conn->error;
        }
    }
} else {
    echo "Error: Company ID not found in the session.";
}

$conn->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>POST JOB</title>
 
<script>
    function performRegistration() {
        
        var role = document.getElementById("role").value;
        var description = document.getElementById("description").value;
        var eligibility = document.getElementById("eligibility").value;
        var cgpa = document.getElementById("cgpa").value;
        var ctc = document.getElementById("ctc").value;

        if ( !role || !description || !eligibility || !cgpa || !ctc) {
            alert("Please fill in all the fields");
            return;
        }

        // Add your logic for form submission or AJAX request if needed

        alert("Successfully registered...");
    }

    function navigateTocompanydashboard() {
        window.location.href = 'companydashboard.php';
    }
</script>


</head>
<body bgcolor = #20354C>
<font color ="white">
<div id="add-company-content" class="content">
  <center>
    <h1> POST JOB </h1><br>

    <form id="postjob-form" method="post">
      <table width="400">

         

        <tr>
          <td height="30"><br>Role<font color="red"> * </font> </br></td>
          <td><input type="text" id="role" name="role" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32;"></td>
        </tr>

           <tr>
          <td><br>Description<font color="red"> * </font></br></td>
          <td><input type="text" name="description" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32;" id="description"></td>
        </tr>
      
        <tr>
          <td><br>Eligibility<font color="red"> * </font></br></td>
          <td><input type="text" id="eligibility" name="eligibility" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32;"></td>
        </tr>
        
        <tr>
          <td><br>Cgpa above<font color="red"> * </font></br></td>
          <td><input type="number" name="cgpa" onKeyDown="if(this.value.length==2 && event.keyCode!=8) return false;" id="cgpa"></td>
        </tr>
         <tr>
          <td><br> CTC<font color="red"> * </font></br></td>
          <td><input type="number"  name="ctc" onKeyDown="if(this.value.length==6 && event.keyCode!=8) return false;" id="ctc"></td>
        </tr>
  
         <input type="hidden" name="company_id" value="<?php echo $company_id; ?>">  

      </table>
      <div style="margin-top: 30px;"></div>
      <div style="display: flex; gap: 10px; justify-content: center;">
      <center><input type="submit" value="SAVE" onclick="performRegistration()" style="margin-left: 40%"></center><br><br>
      <center><input type="button" value="EXIT" onclick="navigateTocompanydashboard()" style="margin-left: 10px"></center><br><br>
    </form>
     </div>
   </font>
  </center>
</div>

<script>
    function navigateTodashboard() {
        window.location.href = 'companydashboard.php';
    }
</script>
</body>
</html>