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
        <div class="container d-flex justify-content-center align-items-center">
    <div class="card p-4 shadow">
        <div class="row mt-4 justify-content-center align-items-center">
            <form action="SelectionModeReport.php" method="POST" class="d-flex flex-wrap align-items-center gap-3">
                <label for="SelectionType" class="form-label me-2">
                    <i class="bi bi-person"></i> Select Selection Type:
                </label>
                    <select id="SelectionType" name="SelectionType" class="form-select" required>
                        <option value="">--Select--</option>
                        <option value="COLLEGE">By College</option>
                        <option value="JKBOTE">By JKbote</option>
                    </select>
                <button type="submit" class="btn btn-primary">Generate List</button>
            </form>
        </div>
    </div>
</div>

        </div>



        <?php include '../footer.php'; ?>
    </div>
</body>

</html>