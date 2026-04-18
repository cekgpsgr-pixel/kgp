<?php
include 'CheckLogIn.php';
include '../connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap 5 Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css">
    <script>
        function myFunction() {
            var R = document.getElementById("RollNumber").value;
            if (R == "") {
                return false;
            } else {
                SearchStudent(R);
            }
        }

        function SearchStudent(str) {
            if (str == "") {
                document.getElementById("StudentInfo").innerHTML = "";
                return;
            } else {
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("StudentInfo").innerHTML = this.responseText;
                    }
                };
                xmlhttp.open("GET", "GetStudentDetails_C_A.php?q=" + str, true);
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
    <!-- Spacer between menu and rest of the page -->
    <div class="my-4"></div>

    <div class="card shadow-sm">
        <div class="card-header text-white bg-primary text-center">
            <h5 class="card-title mb-0">Admission cancellation Window </h5>
        </div>
            <div class="card-body">
                <?php
                if (isset($_SESSION['ERROR'])) {
                    echo '<div class="alert alert-danger" role="alert">' . $_SESSION['ERROR'] .
                        '</div>';
                    unset($_SESSION['ERROR']);
                }
                ?>
                <?php
                if (isset($_SESSION['msg'])) {
                    echo '<div class="alert alert-danger" role="alert">' . $_SESSION['msg'] .
                        '</div>';
                    unset($_SESSION['msg']);
                }
                ?>
                <div class="row justify-content-center align-items-center g-3">
                    <label for="RollNumber" class="form-label col-auto">
                        <i class="bi bi-person"></i> Enter Roll Number:
                    </label>
                    <div class="col-auto">
                        <input type="text" id="RollNumber" name="RollNumber" class="form-control" placeholder="Enter Roll Number" 
                        value="<?php if (isset($_SESSION['ERROR1'])) { echo $_SESSION['RollNumber'];}?>"
                        required oninput="this.value = this.value.trimStart();" >
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" onclick="myFunction()">
                            <i class="bi bi-search"></i> Search Details
                        </button>
                    </div>
                </div>
                <?php
                $x=1;
                if (isset($_SESSION['ERROR1'])) {
                    include'GetStudentDetails_C_A.php';
                    unset($_SESSION['ERROR1']);
                    $x++;
                }
                ?>
                <!-- Student Info Section -->
                <?php
                if ($x==1) {?>
                <div id="StudentInfo" class="mt-4">
                    <!-- Dynamic content will be injected here -->
                </div>
                <?php
                }
                ?>
                <!-- Update Button Section -->
               
            </div>

    </div>

       <?php
    include '../footer.php';
    ?>
</body>

</html>