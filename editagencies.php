<?php
include 'dbconfig.php';

$a_name = '';
$a_city = '';
$a_phone = '';
$a_country = '';
$a_contacts = '';

if (isset($_GET['eid'])) {
    $query = $conn->prepare("SELECT id, agency_name, agency_city, agency_phone, agency_country, agency_contacts FROM agency_info WHERE id = ?");
    $query->bind_param("i", $_GET['eid']);
    $query->execute();
    $result = $query->get_result();

    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $a_name = $row['agency_name'];
        $a_city = $row['agency_city'];
        $a_phone = $row['agency_phone'];
        $a_country = $row['agency_country'];
        $a_contacts = $row['agency_contacts'];
    }

    $query->close();
    $conn->close();
}

if (isset($_POST['cmd_submit'])) {
    include 'dbconfig.php';

    $agency_name = $_POST['txt_agency_name'];
    $city = $_POST['txt_city'];
    $phone = $_POST['txt_phone'];
    $country = $_POST['txt_country'];
    $contacts = $_POST['txt_contacts'];
    $id = $_GET['eid'];

    $command = $conn->prepare("UPDATE agency_info SET agency_name = ?, agency_city = ?, agency_phone = ?, agency_country = ?, agency_contacts = ? WHERE id = ?");
    $command->bind_param("sssssi", $agency_name, $city, $phone, $country, $contacts, $id);

    if ($command->execute()) {
        header("Location: agencylist.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error! " . $command->error . "</div>";
    }

    $command->close();
    $conn->close();
}
?>

<html>
    <head>
        <title>Agency Management Platform</title>
        <link rel="stylesheet" href="css/theme.css">
        <script src="js/bootstrap.min.js"></script>
    </head>
    <body>
        <div class="card" style="margin: 20px;">
            <div class="card-header">UPDATE AGENCY</div>
            <div class="card-body">Update agency information</div>
        </div>

        <form action="editagencies.php?eid=<?php echo $_GET['eid']; ?>" method="post" class="m-3">
            <div class="row g-3">
                <div class="form-group col-md-4">
                    <label for="txt_agency_name">Agency Name</label>
                    <input class="form-control" name="txt_agency_name" id="txt_agency_name" value="<?php echo htmlspecialchars($a_name); ?>" required>
                </div>

                <div class="form-group col-md-4">
                    <label for="txt_city">Agency City</label>
                    <input class="form-control" name="txt_city" id="txt_city" value="<?php echo htmlspecialchars($a_city); ?>" required>
                </div>

                <div class="form-group col-md-4">
                    <label for="txt_phone">Agency Phone</label>
                    <input class="form-control" name="txt_phone" id="txt_phone" value="<?php echo htmlspecialchars($a_phone); ?>" required>
                </div>

                <div class="form-group col-md-4">
                    <label for="txt_country">Country</label>
                    <select class="form-control" name="txt_country" id="txt_country" required>
                        <option value="<?php echo htmlspecialchars($a_country); ?>" selected><?php echo htmlspecialchars($a_country); ?></option>
                        <option value="Uganda">Uganda</option>
                        <option value="Kenya">Kenya</option>
                        <option value="Tanzania">Tanzania</option>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label for="txt_contacts">Agency Contacts</label>
                    <input class="form-control" name="txt_contacts" id="txt_contacts" value="<?php echo htmlspecialchars($a_contacts); ?>" required>
                </div>

                <div class="form-group col-md-4 d-flex align-items-end">
                    <button class="btn btn-lg btn-success form-control" name="cmd_submit" type="submit" id="cmd_submit">Save Changes</button>
                </div>
            </div>
        </form>
    </body>
</html>
