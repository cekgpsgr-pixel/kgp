<?php
include 'CheckLogIn.php';
include '../connection.php';
$Year=date('Y');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Previous Record</title>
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
    <!-- Spacer between menu and rest of the page -->
    <div class="my-4"></div>

    <div class="card shadow-sm">
        <div class="card-header text-white bg-primary text-center">
            <h5 class="card-title mb-0">Previous Data Window</h5>
        </div>

        <div class="card-body">
            <?php
            if (isset($_SESSION['ERROR'])) {
                echo '<div class="alert alert-danger" role="alert">' . $_SESSION['ERROR'] . '</div>';
                unset($_SESSION['ERROR']);
            }
            ?>

            <!-- Year Form in Center -->
            <div class="row justify-content-center align-items-center g-3">
                <div class="col-12 col-md-4"> <!-- Centered column of width 4 (col-md-4) -->
                    <form action="PreviousRecord.php" method="POST" id="yearForm">
                        <div class="mb-3">
                            <label for="yearofadmission" class="form-label">Enter Year(2024 on words)</label>
                            <input type="number" class="form-control" name="yearofadmission" id="yearofadmission" placeholder="Enter year (e.g., 2024)" min="2024" max="<?php echo $Year-1;?>" step="1" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Enter</button> <!-- w-100 makes the button full width -->
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
    include '../footer.php';
    ?>
</body>

</html>
