<?php
include 'CheckLogIn.php';
include '../connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Branch Change</title>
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
                xmlhttp.open("GET", "BranchChange2.php?q=" + str, true);
                xmlhttp.send();
            }
        }
    </script>
    <style>
        @keyframes pixelate {
            0% {
                opacity: 1;
                filter: none;
            }

            50% {
                opacity: 0.7;
                filter: url(#pixelate);
            }

            100% {
                opacity: 0;
                filter: url(#pixelate);
                transform: scale(1.1);
            }
        }

        .fade-out {
            animation: pixelate 1.5s ease-out forwards;
        }

        /* SVG filter for pixelation effect */
        svg {
            position: absolute;
            width: 0;
            height: 0;
        }
    </style>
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
            <h5 class="card-title mb-0">Branch Change Window</h5>
        </div>
        <form id="branchChangeForm" action="BranchChange3.php" method="POST" enctype="multipart/form-data">
            <div class="card-body">
                <?php
                if (isset($_SESSION['ERROR'])) {
                    echo '<div id="error-message" class="alert alert-danger" role="alert">' . $_SESSION['ERROR'] .
                        '</div>';
                    unset($_SESSION['ERROR']);
                }
                ?>
                <svg style="display: none;">
                    <filter id="pixelate">
                        <feTile in="SourceGraphic" result="a" />
                        <feDisplacementMap in="a" in2="a" scale="15" result="b" />
                        <feComposite in="b" in2="SourceGraphic" operator="in" />
                    </filter>
                </svg>
                <div class="row justify-content-center align-items-center g-3">
                    <label for="RollNumber" class="form-label col-auto">
                        <i class="bi bi-person"></i> Enter Roll Number:
                    </label>
                    <div class="col-auto">
                        <input type="text" id="RollNumber" name="RollNumber" class="form-control" placeholder="Enter Roll Number" required oninput="this.value = this.value.trimStart();">
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" onclick="myFunction()">
                            <i class="bi bi-search"></i> Search Details
                        </button>
                    </div>
                </div>

                <!-- Student Info Section -->
                <div id="StudentInfo" class="mt-4">
                    <!-- Dynamic content will be injected here -->
                </div>

                <!-- Update Button Section -->
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#confirmationModal">
                        Click To Change Branch
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Are you sure you want to save the changes?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" form="branchChangeForm">Save</button>
                </div>

            </div>
        </div>
    </div>

    <?php
    include '../footer.php';
    ?>
    <script>
        setTimeout(function() {
            var errorMessage = document.getElementById("error-message");
            if (errorMessage) {
                errorMessage.classList.add("fade-out");
                setTimeout(() => {
                    errorMessage.style.display = "none";
                }, 1500); // Hide the element after animation ends
            }
        }, 5000); // 8 seconds delay
    </script>
</body>

</html>