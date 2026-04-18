<?php
include 'CheckLogIn.php';
include '../connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
        .vertical-align {
            display: flex;
            align-items: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php
        include 'header.php';
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12" style="border-radius:3px">
                <div class="text-center">
                    <li class="list-group-item list-group-item-success">
                        <a href="AdmissionInchargeHome.php" class="btn btn-sm btn-primary" style="float: left;margin-top: -5px;"><span class="glyphicon glyphicon-home"></span> &nbsp; Home</a>
                        Admission  Portal <?php echo date('Y')?> <a href="logout.php" class="btn btn-sm btn-danger" style="float: right;margin-top: -5px;"><span class="glyphicon glyphicon-log-out"></span> &nbsp;Logout</a>
                    </li>
                </div>
                <hr>
            </div>
        </div>
        <div class="row text-center">
            <div class="list-group">
                <div class="col-lg-12 col-md-12 col-sm-12 text-center">

                </div>
            </div>
        </div>
        <div class="row ">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr class="table-primary" style="background-color: #56d96091;">
                            <th colspan="6" class="text-center"><h4><font color="red">Admission Status Branch Wise Category Wise (<?php echo date('Y')?>)</font></h4></th>
                        </tr>
                    <tbody>
                        <?php
                        $i = 1;
                        $t = 0;
                        $sf = 0;
                        $a = 0;
                        $sql = "SELECT * FROM branches b,intakebranchwise t WHERE t.BranchCode=b.BranchCode";
                        $stmt = $con->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->get_result(); // get the mysqli result
                        while ($row = $result->fetch_assoc()) {
                            $BranchCode = $row['BranchCode'];
                            $sql = "SELECT count(*) FROM  admissions WHERE BranchCode=? AND AdmissionStatus='Active'";
                            $statement = $con->prepare($sql);
                            $statement->bind_param('s', $BranchCode);
                            $statement->execute();
                            $result1 = $statement->get_result();
                            $row1 = $result1->fetch_row();
                            $TotalAdmited = (int)$row1[0];
                            $a = $a + $TotalAdmited;
                            echo '<tr class="table-primary" style="background-color: #a5b19347;">
                            <th colspan="6"class="text-center">Branch : ' . $row['BranchName'] . '--&nbsp;&nbsp;Admissions :' . $TotalAdmited . '/' . $row['Totalitake'] . '</th>
                           </tr>';
                            $sql5 = "SELECT * FROM categories";
                            $stmt5 = $con->prepare($sql5);
                            $stmt5->execute();
                            $result5 = $stmt5->get_result();
                            $c = 0;
                            echo '<tr>';
                            while ($row5 = $result5->fetch_assoc()) {
                                
                            echo'<th  class="text-center" style="background-color: #c6b1c91a;">' . $row5['CategoryName'] . '</th>';
                                $CategoryCode = $row5['CategoryCode'];
                                $sql9 = "SELECT count(*) FROM  admissions WHERE BranchCode=? AND CategoryCode=? AND AdmissionStatus='Active'";
                                $statement9 = $con->prepare($sql9);
                                $statement9->bind_param('ss', $BranchCode, $CategoryCode);
                                $statement9->execute();
                                $result9 = $statement9->get_result();
                                $row9 = $result9->fetch_row();
                                $TotalCategoryAdmited = (int)$row9[0];
                                echo '<th  class="text-center">' . $TotalCategoryAdmited . '</th>';
                                $c++;
                                if ($c == 3) {
                                    echo '</tr>';
                                    $c = 0;
                                }
                            }

                            $t = ($t + (int)$row['Totalitake']);
                            $sf = ($sf + (((int)$row['Totalitake'] - $TotalAdmited)));
                        }
                        ?>
                        <tr style="font-weight: bold;">
                            <th colspan="6" class="text-center">Total Admissions :<?php echo $a . '
                            &nbsp;&nbsp;Total Shortfall :' . $sf . '&nbsp;&nbspTotal Intake :' . $t ?></th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php
    include '../footer.php';
    ?>
</body>

</html>