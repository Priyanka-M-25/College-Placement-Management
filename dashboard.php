<?php
// Your database connection code
$conn = new mysqli("localhost", "root", '', "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch the total number of students
$result = $conn->query("SELECT COUNT(*) AS total_students FROM student");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalStudents = $row['total_students'];
} else {
    //echo "No students found.";
}

$companyResult = $conn->query("SELECT COUNT(*) AS total_companies FROM company");

if ($companyResult->num_rows > 0) {
    $companyRow = $companyResult->fetch_assoc();
    $totalCompanies = $companyRow['total_companies'];
} else {
    // Handle the case when no companies are found.
    
    // For example: $totalCompanies = 0;
}

// Query to fetch the total number of placed students
$result = $conn->query("SELECT COUNT(*) AS total_placed_students FROM `select`");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalPlacedStudents = $row['total_placed_students'];
} else {
    //echo "No placed students found.";
}

// Query to fetch the total number of students who have applied
$result = $conn->query("SELECT COUNT(*) AS total_applied_students FROM applyjob");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalAppliedStudents = $row['total_applied_students'];
} else {
    // Handle the case where no students have applied
}


// Query to retrieve student information
$studentQuery = "SELECT * FROM student";
$studentResult = $conn->query($studentQuery);

// Query to retrieve student information
$companyQuery = "SELECT * FROM company";
$companyResult = $conn->query($companyQuery);

$bcaStudentQuery = "SELECT COUNT(*) AS total_bca_students FROM student WHERE Department = 'BCA'";
$bcaResult = $conn->query($bcaStudentQuery);

if ($bcaResult->num_rows > 0) {
    $bcaRow = $bcaResult->fetch_assoc();
    $totalBCAStudents = $bcaRow['total_bca_students'];
} else {
    // Handle the case when no BCA students are found
    $totalBCAStudents = 0;
}

// Output the total number of BCA students
//echo "Total BCA Students: " . $totalBCAStudents;

$mscCSTStudentQuery = "SELECT COUNT(*) AS total_msc_cst_students FROM student WHERE Department = 'MSC CST'";
$mscCSTResult = $conn->query($mscCSTStudentQuery);

if ($mscCSTResult->num_rows > 0) {
    $mscCSTRow = $mscCSTResult->fetch_assoc();
    $totalMSCCSTStudents = $mscCSTRow['total_msc_cst_students'];
} else {
    // Handle the case when no MSC CST students are found
    $totalMSCCSTStudents = 0;
}

// Output the total number of MSC CST students
//echo "Total MSC CST Students: " . $totalMSCCSTStudents;

$itStudentQuery = "SELECT COUNT(*) AS total_it_students FROM student WHERE Department = 'IT'";
$itResult = $conn->query($itStudentQuery);

if ($itResult === false) {
    // Handle the case when the query fails
    die("Error executing query: " . $conn->error);
}

if ($itResult->num_rows > 0) {
    $itRow = $itResult->fetch_assoc();
    $totalITStudents = $itRow['total_it_students'];
} else {
    // Handle the case when no IT students are found
    $totalITStudents = 0;
}

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register_no"])) {
    // Retrieve register number from the session or any other source
    $register_no = $_POST['register_no'];

    // TODO: Add code to delete the record from the database
    $query = "DELETE FROM student WHERE `Register No` = ?";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param("s", $register_no);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "success";
        } else {
            echo "Error deleting student";
        }

        $stmt->close();
    } else {
        echo "Error preparing statement";
    }
}

// Handle company deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["company_name"])) {
    $companyName = $_POST["company_name"];

    // TODO: Add code to delete the company from the database
    $deleteCompanyQuery = "DELETE FROM company WHERE `Company Name` = ?";
    $deleteCompanyStmt = $conn->prepare($deleteCompanyQuery);

    if ($deleteCompanyStmt) {
        $deleteCompanyStmt->bind_param("s", $companyName);
        $deleteCompanyStmt->execute();

        if ($deleteCompanyStmt->affected_rows > 0) {
            echo "success";
        } else {
            echo "Error deleting company";
        }

        $deleteCompanyStmt->close();
    } else {
        echo "Error preparing delete statement";
    }
}

// Close the database connection
$conn->close();
?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
  <link rel="stylesheet" href="admin.css">
  <style>
  
  </style>
</head>

<body>
  <div class="container">
    <aside>
      <div class="top">
        <div class="logo">
         
          <h5 class="dashboard-title"> <span class="danger"> <br>  CPMS </span> </h5>
        </div>
        <div class="close">
          <span class="material-symbols-outlined">    </span>
        </div>
      </div>

      <div class="sidebar">
        <a href="#" class="active" onclick="showContent('dashboard')" data-content="dashboard">
          <span class="material-symbols-outlined"> grid_view </span>
          <h3> DASHBOARD </h3>
        </a>
        <a href="#" onclick="showContent('students')" data-content="students">
          <span class="material-symbols-outlined"> person </span>
          <h3> STUDENTS </h3>
        </a>
        <a href="#" onclick="showContent('company')" data-content="company">
          <span class="material-symbols-outlined"> corporate_fare </span>
          <h3> COMPANY </h3>
        </a>
        

        <a href="#" onclick="showContent('logout')" data-content="logout">
          <span class="material-symbols-outlined"> logout </span>
          <h3> LOGOUT </h3>
        </a>
      </div>
    </aside>

   
   
     <main>

        <div id="dashboard-content" class="content active">
        <h1> ADMIN </h1>
        <div class="date">
          <input type="date" value="">
        </div>

        <div class="insights">
        <div class="total">
        <span class="material-symbols-outlined"> groups </span>
        <div class="middle">
        <div class="left">
            <h2> TOTAL NO OF STUDENTS</h2>
            <h1><?php echo $totalStudents; ?></h1>
        </div>
        <div class="progress">
    <svg>
        <circle r="30" cy="40" cx="40"></circle>
    </svg>
    <div class="number">
      <p id="percentage">${calculatedPercentage}%</p>
    </div>
</div>
           </div>
              <small> LAST 24 HOURS</small>
         </div>
   
       

                    <div class="placed">
            <span class="material-symbols-outlined"> verified </span>
            <div class="middle">
              <div class="left">
                <h2> NO OF STUDENTS PLACED</h2>  
                <h1><?php echo $totalPlacedStudents; ?></h1>
                
              </div>
              <div class="progress">
                <svg>
                  <circle r="30" cy="40" cx="40"></circle>
                </svg>
                <div class="number">
                <p id="percentage">${calculatedPercentagePlaced}%</p> </div> 
              </div>
            </div>
            <small> LAST 24 HOURS</small>
          </div>






          <div class="placement">
            <span class="material-symbols-outlined"> trending_up </span>
            <div class="middle">
              <div class="left">
                <h2> NO OF STUDENTS APPLIED FOR JOB</h2> 
                <h1><?php echo $totalAppliedStudents; ?></h1>
                
              </div>
              <div class="progress">
                <svg>
                  <circle r="30" cy="40" cx="40"></circle>
                </svg>
                <div class="number"> <p id="percentage">${calculatedPercentageApplied}%</p>    </div>
              </div>
            </div>
            <small> LAST 24 HOURS</small>
          </div>



           <div class="company">
            <span class="material-symbols-outlined"> assistant_navigation </span>
            <div class="middle">
              <div class="left">
                <h2> TOTAL NO OF COMPANIES</h2>
                 <h1><?php echo $totalCompanies; ?></h1>
              </div>  
              <div class="progress">
                <svg>
                  <circle r="30" cy="40" cx="40"></circle>
                </svg>
                 <div class="number">
                 <p id="percentage">${calculatedPercentageCompanies}%</p>
              </div>
              </div>
            </div>
            <small> LAST 24 HOURS</small>
          </div>



          <!-- Vacancy Table -->
          <div class="recent_vacancy">
            <h1> VACANCY</h1>
            <table>
              <thead>
                <tr>
                  <th> COMPANY NAME</th>
                  <th> ROLE</th>
                  <th> DESCRIPTION</th>
                  <th> ELIGIBILITY</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td> TCS </td>
                  <td> SOFTWARE ENGINEERING</td>
                  <td> TO BE RESPONSIBLE FOR DEVELOPING A WHOLE SOFTWARE</td>
                  <td> MASTERS IN ANY COMPUTER RELATED DEGREE</td>
                </tr>
                <tr>
                  <td> TCS </td>
                  <td> SOFTWARE TESTING</td>
                  <td> TO BE RESPONSIBLE FOR TESTING A SOFTWARE</td>
                  <td> MASTERS IN ANY COMPUTER RELATED DEGREE</td>
                </tr>
                <tr>
                  <td> WIPRO </td>
                  <td> SOFTWARE ENGINEERING</td>
                  <td> TO BE RESPONSIBLE FOR DEVELOPING A WHOLE SOFTWARE</td>
                  <td> MASTERS IN ANY COMPUTER RELATED DEGREE</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>









<!-- Students Content -->
<div id="students-content" class="content">
  <h1> STUDENTS </h1>
  <div class="date">
    <input type="date" value="">
  </div><br><br><br>
  <div class="insight">
  <div class="middle">
  <h2> <a href="addstudent.php" class="add-button">Add Student</a></h2><br><br>
  <div class="container">
    <div class="department">
      <a href="msccst.php" class="button">
        <h2>MSC CST</h2><br>
        <h2>No of students &nbsp<?php echo $totalMSCCSTStudents; ?></h2><br><br>
      </a>
    </div>
    <div class="department">
      <a href="bca.php" class="button">
        <h2>BCA</h2><br>
        <h2>No of students &nbsp<?php echo $totalBCAStudents; ?></h2>
      </a>
    </div>
    <div class="department">
      <a href="it.php" class="button">
        <h2>IT</h2><br>
        <h2>No of students &nbsp <?php echo  $totalITStudents;  ?></h2>
      </a>
    </div>
    <!-- Add more departments as needed -->
  </div>
</div>
</div>
</div>
   

      



      





<!-- Company Content -->
<div id="company-content" class="content">
    <h1> COMPANY </h1>
    <div class="date">
        <input type="date" value="">
    </div>
    <!-- Add your content for companies here -->

    <h2> <a href="addcompany.php" class="add-button">Add Company</a></h2><br><br>
    <table>
        <thead>
            <tr>
                <th> Company Name </th>
                <th> Email </th>
                <th> Phone number </th>
                <th> Password </th>
                <!-- Add more headers as needed -->
            </tr>
        </thead>
        <tbody>
            <?php
            // Loop through the data and display each row
            while ($row = $companyResult->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['Company Name'] . "</td>";
                echo "<td>" . $row['Email'] . "</td>";
                echo "<td>" . $row['Phone Number'] . "</td>";
                echo "<td>" . $row['Password'] . "</td>";
                // Add more columns as needed
                echo '<td>
                      
                       <button onclick="deletecompany(\'' . $row['Company Name'] . '\')">Delete</button>
                      </td>';
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</div>




      
      <!-- Logout Content -->
      <div id="logout-content" class="content">
        <h1> LOGOUT </h1>
        <div class="date">
          <input type="date" value="">
        </div>
        <!-- Add your content for logout here -->
      </div>
    </main>
  </div>





 <script>
   document.addEventListener('DOMContentLoaded', function () {
      // Get the current date
      const currentDate = new Date();

      // Format the date as YYYY-MM-DD (matching the input type)
      const formattedDate = currentDate.toISOString().split('T')[0];

      // Set the formatted date as the input value for all content sections
      document.querySelectorAll('.content .date input[type="date"]').forEach(input => {
        input.value = formattedDate;
      });
    });

    function showContent(contentType) {
      // If Logout is clicked, redirect to the login page
      if (contentType === 'logout') {
        window.location.href = 'admin_login.php'; // Replace 'login.html' with your actual login page URL
        return;
      }



      // Hide all content sections
      const contentSections = document.querySelectorAll('.content');
      contentSections.forEach(section => section.classList.remove('active'));

      // Show the specific content section based on the clicked link
      document.getElementById(`${contentType}-content`).classList.add('active');

      // Remove the 'active' class from all sidebar links
      const sidebarLinks = document.querySelectorAll('.sidebar a');
      sidebarLinks.forEach(link => link.classList.remove('active'));

      // Add the 'active' class to the clicked sidebar link
      const clickedLink = document.querySelector(`.sidebar a[data-content="${contentType}"]`);
      clickedLink.classList.add('active');
    }

    document.addEventListener('DOMContentLoaded', function () {
      const sidebarToggle = document.querySelector('.top .close');

      // Toggle sidebar when the close button is clicked
      sidebarToggle.addEventListener('click', function () {
        const aside = document.querySelector('aside');
        aside.classList.toggle('closed');
      });
    });

    function toggleSidebar() {
      const aside = document.querySelector('aside');
      aside.classList.toggle('closed');
    }
   






   

    function deletecompany(companyName) {
        // Confirm deletion with the user
        if (confirm("Are you sure you want to delete this company?")) {
            // Perform AJAX request to delete the company
            const xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        // Check the response from the server
                        if (xhr.responseText === "success") {
                            // Remove the deleted company row from the table
                            const rowToDelete = document.querySelector(`tr[data-company-name="${companyName}"]`);
                            if (rowToDelete) {
                                rowToDelete.remove();
                            }
                        } else {
                            // Handle error
                            alert("Company deleted");
                        }
                    }
                }
            };

            // Replace "your_php_script.php" with the correct path to your PHP script
            xhr.open("POST", "", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            // Pass company name as a parameter to the PHP script
            xhr.send(`company_name=${encodeURIComponent(companyName)}`);
        }
    }




// Total number of students
    const totalStudents = 50;

    // Number of students present (replace this with the actual number)
    const studentsPresent = <?php echo $totalStudents; ?>;

    // Calculate the percentage
    const calculatedPercentage = (studentsPresent / totalStudents) * 100;

    // Update the circle and percentage display
    const circle = document.querySelector('circle');
    const percentageText = document.getElementById('percentage');

    // Calculate the dash array based on the percentage
    const dashArray = (calculatedPercentage / 100) * (2 * Math.PI * 30);
    
    // Set the dash array and update the percentage text
    circle.style.strokeDasharray = `${dashArray} ${500 - dashArray}`;
    percentageText.textContent = `${calculatedPercentage.toFixed()}%`;





// Total number of companies
const totalCompanies = 20;

// Number of companies present (replace this with the actual number)
const companiesPresent = <?php echo $totalCompanies; ?>; // Replace with the actual number of companies present

// Calculate the percentage
const calculatedPercentageCompanies = (companiesPresent / totalCompanies) * 100;

// Update the circle and percentage display for companies
const circleCompanies = document.querySelector('#dashboard-content .company circle');
const percentageTextCompanies = document.querySelector('#dashboard-content .company #percentage');

// Calculate the dash array based on the percentage
const dashArrayCompanies = (calculatedPercentageCompanies / 100) * (2 * Math.PI * 30);

// Set the dash array and update the percentage text for companies
circleCompanies.style.strokeDasharray = `${dashArrayCompanies} ${500 - dashArrayCompanies}`;
percentageTextCompanies.textContent = `${calculatedPercentageCompanies.toFixed()}%`;


<!-- Applied Students -->
//const totalStudents1 = 20;
// Total number of students who have applied for a job (replace this with the actual total)
const totalAppliedStudents = <?php echo $totalAppliedStudents; ?>;

// Calculate the percentage of students who have applied
const calculatedPercentageApplied = (totalAppliedStudents / totalStudents) * 100;

// Update the circle and percentage display for applied students
const circleApplied = document.querySelector('#dashboard-content .placement circle');
const percentageTextApplied = document.querySelector('#dashboard-content .placement #percentage');

// Calculate the dash array based on the percentage of applied students
const dashArrayApplied = (calculatedPercentageApplied / 100) * (2 * Math.PI * 30);

// Set the dash array and update the percentage text for applied students
circleApplied.style.strokeDasharray = `${dashArrayApplied} ${500 - dashArrayApplied}`;
percentageTextApplied.textContent = `${calculatedPercentageApplied.toFixed()}%`;

// Placed Students
//const totalStudents1 = 20;
// Total number of students placed (replace this with the actual total)
const totalPlacedStudents = <?php echo $totalPlacedStudents; ?>;

// Calculate the percentage of students placed
const calculatedPercentagePlaced = (totalPlacedStudents / totalStudents) * 100;

// Update the circle and percentage display for placed students
const circlePlaced = document.querySelector('#dashboard-content .placed circle');
const percentageTextPlaced = document.querySelector('#dashboard-content .placed #percentage');

// Calculate the dash array based on the percentage of placed students
const dashArrayPlaced = (calculatedPercentagePlaced / 100) * (2 * Math.PI * 30);

// Set the dash array and update the percentage text for placed students
circlePlaced.style.strokeDasharray = `${dashArrayPlaced} ${500 - dashArrayPlaced}`;
percentageTextPlaced.textContent = `${calculatedPercentagePlaced.toFixed()}%`;






</script>
</body>

</html>
