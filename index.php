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
<div class="container mt-4">
        <?php include 'header.php'; ?>
        <!-- Header Section -->
        <div class="text-center mb-4">
            <div class="alert alert-success" role="alert">
                <h4>ADMISSION PORTAL <?php echo date('Y') ?></h4>
            </div>
        </div>
             <!-- Login form -->
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center bg-success text-white">
                        Login Window
                    </div>
                    <div class="card-body">
                        <form name="form1" action="LoginAction.php" method="post">
                            <?php
                            if (isset($_SESSION['msg'])) {
                                echo '<div class="alert alert-danger text-center">' . $_SESSION['msg'] . '</div>';
                                unset($_SESSION['msg']);
                            }
                            ?>

                            <div class="mb-3">
                                <label for="inputEmail" class="form-label"><i class="bi bi-person"></i> Mobile Number/User Name:</label>
                                <input type="text" name="MobileNumber" class="form-control" id="inputEmail" placeholder="Phone Number" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label"><i class="bi bi-lock"></i> Password:</label>
                                <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="submit_button" class="btn btn-success"><i class="bi bi-box-arrow-in-right"></i> Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'footer.php'; ?>
    </div>
</body>

</html>
