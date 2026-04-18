<?php
include 'CheckLogIn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Generate Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        .form-container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-control:focus, .form-check-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-primary {
            transition: 0.3s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
        }
    </style>
</head>

<body>
    <?php include "riban.php"; include "menu.php"; ?>

    <div class="container py-5">
        <div class="form-container">
            <h4 class="text-center text-primary">Generate Admission Report</h4>
            <form action="MasterGenerateReport.php" method="POST">
                <div class="mb-3">
                    <label for="yearofadmission" class="form-label">Enter Year (2024 onwards)</label>
                    <input type="number" class="form-control" name="yearofadmission" id="yearofadmission" placeholder="Enter year (e.g., 2024)" min="2024" max="<?php echo date('Y'); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Select Columns for Report</label>
                    <div class="checkbox-grid">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" checked value="AdmissionNumber" id="AdmissionNumber">
                            <label class="form-check-label" for="AdmissionNumber">Admission Number</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="MobieNumber" id="MobieNumber">
                            <label class="form-check-label" for="MobieNumber">Mobile Number</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="StudentName" id="StudentName">
                            <label class="form-check-label" for="StudentName">Student Name</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="ParentContactNmber" id="ParentContactNmber">
                            <label class="form-check-label" for="ParentContactNmber">Parent Contact Number</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="Parentage" id="Parentage">
                            <label class="form-check-label" for="Parentage">Parentage</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="BranchCode" value="Branch" id="Branch">
                            <label class="form-check-label" for="Branch">Branch</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="CategoryCode" value="Category" id="Category">
                            <label class="form-check-label" for="Category">Category</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="Gender" id="Gender">
                            <label class="form-check-label" for="Gender">Gender</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="DOB" id="DOB">
                            <label class="form-check-label" for="DOB">Date of Birth</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="Marks" id="Marks">
                            <label class="form-check-label" for="Marks">Marks</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="Email" id="Email">
                            <label class="form-check-label" for="Email">Email</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="AadhaarNumber" id="AadhaarNumber">
                            <label class="form-check-label" for="AadhaarNumber">Aadhaar Number</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="AbcID" id="ABCID">
                            <label class="form-check-label" for="ABCID">ABC-ID</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="JKBOTE" value="JKBOTE" id="JKBOTE">
                            <label class="form-check-label" for="JKBOTE">Admission Mode JKBOTE</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="COLLEGE" value="COLLEGE" id="COLLEGE">
                            <label class="form-check-label" for="COLLEGE">Admission Mode COLLEGE</label>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Generate Report</button>
            </form>
        </div>
        
    </div>
    <?php include '../footer.php'; ?>
</body>
</html>
