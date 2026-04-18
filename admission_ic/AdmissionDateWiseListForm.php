<?php
include 'CheckLogIn.php';
include '../connection.php';
$Year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admission List Date Wise</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap 5 Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    include "riban.php";
    include "menu.php";
    ?>
    <div class="my-4"></div>

    <div class="card shadow-sm">
        <div class="card-header text-white bg-primary text-center">
            <h5 class="card-title mb-0">Admissions Date Wise Selection Mode Wise</h5>
        </div>

        <div class="card-body">
            <?php
            if (isset($_SESSION['ERROR'])) {
                echo '<div class="alert alert-danger" role="alert">' . $_SESSION['ERROR'] . '</div>';
                unset($_SESSION['ERROR']);
            }
            ?>

            <!-- Year Form -->
            <div class="row justify-content-center align-items-center g-3">
                <div class="col-12 col-md-6"> 
                    <form action="AdmissionDateWiseList.php" method="POST" id="admissionForm">
                        
                        <!-- Selection Mode -->
                        <div class="mb-3">
                            <label for="selectionMode" class="form-label">Select Mode</label>
                            <select class="form-select" id="selectionMode" name="selectionMode" required>
                                <option value="single">Single Date</option>
                                <option value="range">Date Range</option>
                            </select>
                        </div>

                        <!-- Single Date Field -->
                        <div class="mb-3" id="singleDateField">
                            <label for="singleDate" class="form-label">Select Date</label>
                            <input type="date" class="form-control" name="singleDate" id="singleDate" min="2024-01-01" max="<?php echo date('Y-m-d', strtotime('today')); ?>">
                        </div>

                        <!-- Date Range Fields (Hidden Initially) -->
                        <div class="mb-3 d-none" id="dateRangeFields">
                            <label for="fromDate" class="form-label">From Date</label>
                            <input type="date" class="form-control" name="fromDate" id="fromDate" min="2024-01-01" max="<?php echo date('Y-m-d', strtotime('today')); ?>">

                            <label for="toDate" class="form-label mt-2">To Date</label>
                            <input type="date" class="form-control" name="toDate" id="toDate" min="2024-01-01" max="<?php echo date('Y-m-d', strtotime('today')); ?>">
                        </div>

                        <!-- Admission Type -->
                        <div class="mb-3">
                            <label class="form-label">Admission Type</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="jkbote" name="admissionType[]" value="JKBOTE">
                                <label class="form-check-label" for="jkbote">JKBOTE Selected</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="college" name="admissionType[]" value="College">
                                <label class="form-check-label" for="college">College Selected</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Get Admissions List</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include '../footer.php'; ?>

    <script>
        document.getElementById("selectionMode").addEventListener("change", function () {
            let mode = this.value;
            let singleDateField = document.getElementById("singleDateField");
            let dateRangeFields = document.getElementById("dateRangeFields");

            if (mode === "single") {
                singleDateField.classList.remove("d-none");
                dateRangeFields.classList.add("d-none");
                document.getElementById("fromDate").value = "";
                document.getElementById("toDate").value = "";
            } else {
                singleDateField.classList.add("d-none");
                dateRangeFields.classList.remove("d-none");
                document.getElementById("singleDate").value = "";
            }
        });

        // JavaScript to disable future dates for single date field and manage date range validation
        window.onload = function () {
            let singleDateField = document.getElementById("singleDate");
            let fromDateField = document.getElementById("fromDate");
            let toDateField = document.getElementById("toDate");

            // Disable tomorrow and future dates for single date field
            let today = new Date();
            let tomorrow = new Date(today);
            tomorrow.setDate(today.getDate() + 1);
            singleDateField.setAttribute("max", today.toISOString().split('T')[0]);

            // Disable "toDate" field before "fromDate" and after today
            fromDateField.addEventListener("change", function () {
                let fromDate = new Date(this.value);
                toDateField.setAttribute("min", this.value);
                if (toDateField.value && new Date(toDateField.value) < fromDate) {
                    toDateField.value = "";
                }
            });

            // Disable dates in toDate field before "fromDate" and after today
            toDateField.setAttribute("max", today.toISOString().split('T')[0]);
        };
    </script>
</body>

</html>
