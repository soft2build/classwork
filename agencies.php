<?php
if(isset($_POST["cmd_submit"]))
    {
        include 'dbconfig.php';
        $agency_name = $_POST["txt_agency_name"] ?? '';
        $city = $_POST["txt_city"] ?? '';
        $phone = $_POST["txt_phone"] ?? '';
        $country = $_POST["txt_country"] ?? '';
        $contacts = $_POST["txt_contacts"] ?? '';

        $command = $conn->prepare("INSERT INTO agency_info (agency_name, agency_city, agency_phone, agency_country, agency_contacts) VALUES (?, ?, ?, ?, ?)");
        $command->bind_param("sssss", $agency_name, $city, $phone, $country, $contacts);

        if($command->execute())
        {
            echo '<div class="alert alert-success" role="alert">New Agency Added</div>';
        }
        else{
            echo '<div class="alert alert-danger" role="alert">Error! '.$command->error.'</div>';
        }

        $command->close();
        $conn->close();
    }
?>
<html>
    <head>
    <title>Agency Management</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.min.js"></script>
    <style>
        h1 { color: red;font-size: 25px; }
        body{
            font-family: tahoma;
            background-color: bisque;
        }
        td { padding: 10px; border-width: 0px;}
        th { padding: 10px; border-width: 0px;
            text-align: left;}
        .my_style {
            margin: 20px;
            padding: 10px;
        }
    </style>
    </head>
    <body>
        <div class="card" style="margin: 20px">
            <div class="card-header">AGENCY MANAGEMENT</div>
            <div class="card-body">This is my agency management platform</div>
        </div>

        <form action="agencies.php" method="post" style="margin: 20px;">
            <div class="row g-3">
                <div class="col-md-4 form-group">
                    <label for="txt_agency_name">Agency Name</label>
                    <input class="form-control" name="txt_agency_name" id="txt_agency_name" type="text" />
                </div>

                <div class="col-md-4 form-group">
                    <label for="txt_city">Agency City</label>
                    <input class="form-control" name="txt_city" id="txt_city" type="text" />
                </div>

                <div class="col-md-4 form-group">
                    <label for="txt_phone">Agency Phone</label>
                    <input class="form-control" name="txt_phone" id="txt_phone" type="text" />
                </div>

                <div class="col-md-4 form-group">
                    <label for="txt_country">Country</label>
                    <select class="form-control" name="txt_country" id="txt_country">
                        <option value="Uganda" selected="selected">Uganda</option>
                        <option value="Kenya">Kenya</option>
                        <option value="Tanzania">Tanzania</option>
                    </select>
                </div>

                <div class="col-md-4 form-group">
                    <label for="txt_contacts">Agency Contacts</label>
                    <input class="form-control" name="txt_contacts" id="txt_contacts" type="text" />
                </div>

                <div class="col-md-4 form-group d-flex align-items-end">
                    <button class="btn btn-success btn-lg form-control" name="cmd_submit" type="submit" id="cmd_submit">Submit Form</button>
                </div>
            </div>
        </form>

        <script>
            const income_value = document.getElementById('txt_income');
            const residence_value = document.getElementById('txt_res_stat');
            const month_fee_value = document.getElementById('txt_month_fee');

            function CalculateFee() {
                try {
                    const income = parseFloat(income_value.value);
                    const stat = residence_value.value;
                    let fee = 0;

                    if (stat === 'Owner') {
                        fee = 0.01 * income;
                        month_fee_value.value = '' + fee.toFixed(0);
                    } else {
                        fee = 0.005 * income;
                        month_fee_value.value = '' + fee.toFixed(0);
                    }
                } catch (error) {
                    month_fee_value.value = 'Error! ' + error.message;
                }
            }
        </script>
    </body>
</