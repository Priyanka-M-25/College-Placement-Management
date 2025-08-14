<?php
$conn = new mysqli("localhost", "root", '', "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT `NAME`, `EMAIL`, `PHONE NUMBER`, `REGISTER NUMBER` FROM register1");

if ($result->num_rows > 0) {
    echo '<h2>Student Information</h2>';
    echo '<table border="1">
            <tr>
                <th>NAME</th>
                <th>EMAIL</th>
                <th>PHONE NUMBER</th>
                <th>REGISTER NUMBER</th>
            </tr>';

    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . (isset($row['NAME']) ? $row['NAME'] : '') . '</td>';
        echo '<td>' . (isset($row['EMAIL']) ? $row['EMAIL'] : '') . '</td>';
        echo '<td>' . (isset($row['PHONE NUMBER']) ? $row['PHONE NUMBER'] : '') . '</td>';
        echo '<td>' . (isset($row['REGISTER NUMBER']) ? $row['REGISTER NUMBER'] : '') . '</td>';
        echo '</tr>';
    }

    echo '</table>'; // Move this line outside the while loop

} else {
    echo "No students found.";
}

$conn->close();
?>



