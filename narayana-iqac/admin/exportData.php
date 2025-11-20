<?php
require '../db.php';
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=ExportFile.xls");

// Corrected query execution
$sql = "SELECT * FROM institutional_activity";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result(); // Use get_result() instead of fetchAll()

echo "<table border='1'>";
echo "<tr>
        <th>#</th>
        <th>Username</th>
        <th>Coordinator</th>
        <th>Org Option</th>
        <th>Org Type</th>
        <th>Title</th>
        <th>Type-1</th>
        <th>Type-2</th>
        <th>Type-3</th>
        <th>Level</th>
        <th>From Date</th>
        <th>To Date</th>
        <th>Resource Name</th>
        <th>Targeted Audience</th>
        <th>Estimated Audience</th>
        <th>Faculty Coordinators</th>
        <th>Certificate Generation</th>
      </tr>";

$number = 0;
while ($row = $result->fetch_assoc()) {
    $number++;
    // Convert 1 to "Yes" and 0 to "No"
    $certificateStatus = ($row['certificate_required'] == 1) ? "Yes" : "No";

    echo "<tr>
            <td>{$number}</td>
            <td>" . htmlspecialchars($row['username']) . "</td>
            <td>" . htmlspecialchars($row['coordinator']) . "</td>
            <td>" . htmlspecialchars($row['org_option']) . "</td>
            <td>" . htmlspecialchars($row['org_type']) . "</td>
            <td>" . htmlspecialchars($row['title']) . "</td>
            <td>" . htmlspecialchars($row['type_1']) . "</td>
            <td>" . htmlspecialchars($row['type_2']) . "</td>
            <td>" . htmlspecialchars($row['type_3']) . "</td>
            <td>" . htmlspecialchars($row['level']) . "</td>
            <td>" . htmlspecialchars($row['from_date']) . "</td>
            <td>" . htmlspecialchars($row['to_date']) . "</td>
            <td>" . htmlspecialchars($row['resource_name']) . "</td>
            <td>" . htmlspecialchars($row['target_audience']) . "</td>
            <td>" . htmlspecialchars($row['estimated_audience']) . "</td>
            <td>" . htmlspecialchars($row['faculty_coordinators']) . "</td>
            <td>" . $certificateStatus . "</td>
          </tr>";
}

echo "</table>";
?>
