<?php
include 'CheckLogIn.php';
include '../connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
    <script>
        function myFunction() {
            var R = document.getElementById("RollNumber").value;
            if (R.trim() === "") {
                return false;
            } else {
                SearchStudent(R);
            }
        }

        function SearchStudent(str) {
            if (str === "") {
                document.getElementById("StudentInfo").innerHTML = "";
                return;
            } else {
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("StudentInfo").innerHTML = this.responseText;
                    }
                };
                xmlhttp.open("GET", "GetStudentDetails.php?q=" + str, true);
                xmlhttp.send();
            }
        }
    </script>
</head>

<body>
    <?php
    include "riban.php";
    include "menu.php";
    ?>

    <!-- Responsive Table Section -->
    <div class="card mb-4">
        <div class="card-header bg-teal text-white text-center">
            <h5 class="card-title mb-0">Student Search Place</h5>
        </div>

        <div class="card-body">
            <div class="row mt-4 justify-content-center align-items-center">
                <div class="col-auto">
                    <label for="RollNumber" class="form-label me-2"><i class="bi bi-person"></i> Enter Roll Number:</label>
                </div>
                <div class="col-auto">
                    <input type="text" id="RollNumber" name="RollNumber" class="form-control" placeholder="Enter Roll Number"
                        value="<?php if (isset($_SESSION['RollNumber'])) {
                                    echo $_SESSION['RollNumber'];
                                } ?>"
                        oninput="this.value = this.value.trimStart();" required>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary" onclick="myFunction()"><i class="bi bi-search"></i> Search</button>
                </div>
            </div>

            <?php
            $x=1;
            if (isset($_SESSION['Update'])) {
                include 'GetStudentDetails.php';
                $x++;
            }
            if($x==1)
            {?>

            <div class="row mt-4">
                <div id="StudentInfo" class="col-12"></div>
            </div>
            <?php
            }
            ?>
        </div>

        <?php include '../footer.php'; ?>
    </div>
</body>

</html>