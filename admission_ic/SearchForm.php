<?php
include 'CheckLogIn.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navigation Bar -->
    <?php
    include "riban.php";
    include "menu.php";
    ?>
    <hr>
    <div class="text-center">
        <h3>Student Search Place</h3>
    </div>
    <?php
                if (isset($_SESSION['ERROR'])) {
                    echo '<div class="alert alert-danger" role="alert">' . $_SESSION['ERROR'] .
                        '</div>';
                    unset($_SESSION['ERROR']);
                }
                ?>
    <form action="SearchFormAction.php" method="post">
        <div class="row justify-content-center my-4">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="searchInput" class="form-label">
                        <i class="bi bi-search"></i> Enter Roll Number, Name, or Mobile Number:
                    </label>
                    <input type="text" name="searchInput" id="searchInput" class="form-control" placeholder="Enter Roll Number, Name, or Mobile Number"
                     required oninput="this.value = this.value.trimStart();">
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
            </div>
        </div>
    </form>
    <hr>
    <div id="StudentInfo" class="mt-4"></div>

    <?php include '../footer.php'; ?>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>