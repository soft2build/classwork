<?php
include 'dbconfig.php';

if (isset($_GET['did'])) {
    $delete_stmt = $conn->prepare("DELETE FROM agency_info WHERE id = ?");
    $delete_stmt->bind_param("i", $_GET['did']);
    $delete_stmt->execute();
    $delete_stmt->close();
}

$sql = "SELECT id, agency_name, agency_city, agency_phone, agency_country, agency_contacts FROM agency_info ORDER BY id DESC";
$result = $conn->query($sql);
?>

<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Agency Management Platform</title>
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <script src="js/bootstrap.min.js"></script>
    </head>
    <body>
        <div class="card" style="margin: 20px;">
            <div class="card-header">AGENCY MANAGEMENT</div>
            <div class="card-body">This is my agency management platform</div>
        </div>

        <div style="margin: 20px;">
            <?php
            if ($result && $result->num_rows > 0) {
                echo "<table class='table table-striped table-bordered'>";
                echo "<tr><th>ID</th><th>Agency Name</th><th>City</th><th>Phone</th><th>Country</th><th>Contacts</th><th>Delete</th><th>Edit</th></tr>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['agency_name'] . "</td>";
                    echo "<td>" . $row['agency_city'] . "</td>";
                    echo "<td>" . $row['agency_phone'] . "</td>";
                    echo "<td>" . $row['agency_country'] . "</td>";
                    echo "<td>" . $row['agency_contacts'] . "</td>";
                    echo "<td><a href='agencylist.php?did=" . $row['id'] . "' class='btn btn-sm btn-danger'>Delete</a></td>";
                    echo "<td><a href='editagencies.php?eid=" . $row['id'] . "' class='btn btn-sm btn-primary'>Edit</a></td>";
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "<div class='alert alert-info'>No Agency Data Found</div>";
            }

            $conn->close();
            ?>
        </div>
    </body>
</html>
