<?php
include 'CheckLogIn.php';
include '../connection.php';
//$AdmissionNumber = "250702";
$AdmissionNumber = $_SESSION['RollNumber']; 
$sql = "SELECT * FROM admissions AS A 
        JOIN branches AS B ON A.BranchCode = B.BranchCode 
        JOIN categories AS C ON A.CategoryCode = C.CategoryCode 
        WHERE A.AdmissionNumber = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param('s', $AdmissionNumber);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $BranchName = $row['BranchName'];
    $BranchCode = $row['BranchCode'];
    $MobileNumber = $row['MobieNumber'];
    $FullName = $row['StudentName'];
    $ParentMobileNumber = $row['ParentContactNmber'];
    $Parentage = $row['Parentage'];
    $CategoryName = $row['CategoryName'];
    $CategoryCode = $row['CategoryCode'];
    $Gender = $row['Gender'];
    $Email = $row['Email'];
    $DOB = $row['DOB'];
    $Marks = $row['Marks'];
    $Remarks = $row['Remarks'];
    $AadhaarNumber = (!empty($row['AadhaarNumber']) ? $row['AadhaarNumber'] : 'NA');
    $AbcID = (!empty($row['AbcID']) ? $row['AbcID'] : 'NA');
    $Remarks = (!empty($row['Remarks']) ? $row['Remarks'] : 'NA');
    $UTState = $row['UtState'];
    $District = $row['District'];
    $Tehsil = $row['Tehsil'];
    $VillageStreet = $row['VillageStreet'];
    $Pincode = $row['Pincode'];
    $SelectedBy = $row['SelectedBy'];
    $NotificationNumber = $row['NotificationNumber'];
    $NotificationDate = $row['NotificationDate'];
    $RankInTheList = (!empty($row['RankInTheList']) ? $row['RankInTheList'] : 'NA');
    $SerialNoInNotification = $row['SerialNoInNotification'];
    $UploadedNotice = (!empty($row['UploadedNotice']) ? $row['UploadedNotice'] : 'NA');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        #grad1 {
            background-color: red;
            background-image: linear-gradient(to right, red, orange, yellow, green, blue, indigo, violet);
        }
    </style>
    <script>
        function onlyNumberKey(evt) {
            var ASCIICode = (evt.which) ? evt.which : evt.keyCode;
            if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57)) return false;
            return true;
        }

        function updateInputLabel() {
            var selectBox = document.getElementById("selectBox");
            var inputLabel = document.getElementById("inputLabel");
            var inputValue = selectBox.value;

            if (inputValue == "34") {
                inputLabel.textContent = "Marks Obtained 12th:";
            } else {
                inputLabel.textContent = "Marks Obtained 10th:";
            }
        }
        function updateDistrictField(initialDistrict = '') {
    const utSelect = document.getElementById('selectUT');
    const districtFieldGroup = document.getElementById('districtFieldGroup');
    const selectedUT = utSelect.value;

    districtFieldGroup.innerHTML = ''; // Clear previous content

    if (selectedUT === 'Others') {
        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control';
        input.id = 'districtField';
        input.name = 'District';
        input.placeholder = 'Enter District';
        input.value = initialDistrict; // Pre-fill with the current value
        input.required = true;
        districtFieldGroup.appendChild(input);
    } else {
        const select = document.createElement('select');
        select.className = 'form-select';
        select.id = 'districtField';
        select.name = 'District';
        select.required = true;

        const placeholderOption = document.createElement('option');
        placeholderOption.value = '';
        placeholderOption.textContent = 'Please Select District';
        placeholderOption.disabled = true;

        if (!initialDistrict) {
            placeholderOption.selected = true; // Set placeholder as default if no initial value
        }
        select.appendChild(placeholderOption);

        const districtsByUT = {
            "JK": [
                "Srinagar", "Budgam", "Ganderbal", "Pulwama", "Baramulla", "Anantnag", "Kulgam",
                "Bandipora", "Kupwara", "Shopian", "Jammu", "Udhampur", "Kathua", "Doda",
                "Kishtwar", "Samba", "Reasi", "Poonch", "Ramban", "Rajouri"
            ],
            "LK": [
                "Leh", "Kargil"
            ]
        };

        if (districtsByUT.hasOwnProperty(selectedUT)) {
            districtsByUT[selectedUT].forEach(district => {
                const option = document.createElement('option');
                option.value = district;
                option.textContent = district;

                if (district === initialDistrict) {
                    option.selected = true; // Preselect the current district
                }
                select.appendChild(option);
            });
        }

        districtFieldGroup.appendChild(select);
    }
}

// Initialize the field on page load
document.addEventListener('DOMContentLoaded', () => {
    const currentDistrict = "<?php echo $District; ?>";
    updateDistrictField(currentDistrict);
});

    </script>
    </script>
    <style>
        #selectUT,
        #districtField {
            min-width: 200px;
            /* Ensures consistent widths for dropdowns */
        }

        #districtFieldGroup {
            flex-grow: 1;
            /* Allows the district field to grow to fit available space */
        }
    </style>
</head>

<body>
    <?php include "riban.php";
    include "menu.php"; ?>

    <div class="container py-4">
        <h3 class="text-center mb-4">Student Update Form</h3>
        <div class="alert alert-info" role="alert">
            <h4 class="text-center"> Update Form for the Roll Number <font color="red"><?php echo $AdmissionNumber . '</font> Branch Alotted <font color="red"> ' . $BranchName . '</font> Selected By <font color="red"> ' . $SelectedBy; ?></font>
        </div>
        <div class="alert alert-warning" role="alert">
            <i class="text-center"> "If you want to change the Roll Number or 'Selected By' details, you need to cancel
                the admission for that roll number and then add the same student with the correct details.
                If you want to change the branch of the student, select the 'Branch Change' option from the menu items."
        </div>
        <form name="form1" action="UpdateStudentAction.php" method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="selectedBy" class="form-label">Selected By:</label>
                    <?php
                    echo '<input type="text" name="SelectedBy" readonly class="form-control" id="SelectedBy" required value="' . $SelectedBy  . '">'
                    ?>
                </div>
                <div class="col-md-9 row g-3">
                    <?php
                    if ($SelectedBy == "JKBOTE") {
                        echo '<div class="col-md-3">
                        <label for="boteNotificationNumber" class="form-label">BOTE Notification Number:</label>
                        <input type="text" name="boteNotificationNumber" class="form-control" id="boteNotificationNumber" placeholder="Notification Number" required value="' . $NotificationNumber . '">
                    </div>
                    <div class="col-md-3">
                        <label for="dateOfNotification" class="form-label">Date of Notification:</label>
                        <input type="date" name="dateOfNotification" class="form-control" id="dateOfNotification" required value="' . $NotificationDate . '">
                    </div>
                    <div class="col-md-3">
                        <label for="rank" class="form-label">Rank in the List:</label>
                        <input type="number" name="rank" class="form-control" id="rank" min="1" placeholder="Rank" required value="' . $RankInTheList . '">
                    </div>
                    <div class="col-md-3">
                        <label for="serialNo" class="form-label">Serial No in List:</label>
                        <input type="number" name="serialNo" class="form-control" id="serialNo" min="1" placeholder="Serial No" required value="' . $SerialNoInNotification . '">
                    </div>';
                    } else {
                        echo '<div class="col-md-3">
                    <label for="collegeNotificationNumber" class="form-label">College Notification Number:</label>
                    <input type="text" name="collegeNotificationNumber" class="form-control" id="collegeNotificationNumber" placeholder="Notification Number" required value="' . $NotificationNumber . '">
                </div>
                <div class="col-md-3">
                    <label for="collegeNotificationDate" class="form-label">Notification Date:</label>
                    <input type="date" name="collegeNotificationDate" class="form-control" id="collegeNotificationDate" required value="' . $NotificationDate . '">
                </div>
                <div class="col-md-3" style="margin: 0; padding: 0;">
                         <label for="uploadNotice" class="form-label" style="margin: 0;">College Admission letter:</label><br>';

                        if ($UploadedNotice != 'NA') {
                            echo '<a href="uploads/' . $UploadedNotice . '" target="_blank" style="margin: 0; display: block;">View Uploaded Notice</a>';
                        }
                        echo '<input type="file" name="uploadNotice" class="form-control" id="uploadNotice" accept=".pdf" style="margin: 0; padding: 0; height: 38px;">
                </div>
                <div class="col-md-3">
                    <label for="serialNoCollege" class="form-label">Serial No in Notification:</label>
                    <input type="number" name="serialNoCollege" class="form-control" id="serialNoCollege" min="1" placeholder="Serial No" required value="' . $SerialNoInNotification . '">
                </div>';
                    }
                    ?>
                </div>
                <div class="col-md-2">
                    <label for="MobileNumber" class="form-label">Mobile Number of student:</label>
                    <input type="tel" name="MobileNumber" class="form-control" id="MobileNumber" placeholder="Student Mobile Number" pattern="[6-9][0-9]{9}" required onkeypress="return onlyNumberKey(event)" maxlength="10" value="<?php echo $MobileNumber; ?>">
                </div>

                <div class="col-md-4">
                    <label for="FullName" class="form-label">Full Name of the student:</label>
                    <input type="text" name="FullName" class="form-control text-uppercase" id="FullName" placeholder="Full name of the student" required value="<?php echo $FullName; ?>">
                </div>

                <div class="col-md-2">
                    <label for="ParentMobileNumber" class="form-label">Mobile Number of parent:</label>
                    <input type="tel" name="ParentMobileNumber" class="form-control" id="ParentMobileNumber" placeholder="Parent's Contact Number" pattern="[6-9][0-9]{9}" required onkeypress="return onlyNumberKey(event)" maxlength="10" value="<?php echo $ParentMobileNumber; ?>">
                </div>

                <div class="col-md-4">
                    <label for="Parentage" class="form-label">Parentage:</label>
                    <input type="text" name="Parentage" class="form-control text-uppercase" id="Parentage" placeholder="Parentage" required value="<?php echo $Parentage; ?>">
                </div>
                
                <div class="row mt-2">
                    <div class="col-md-3">
                        <label for="AbcID" class="form-label" id="inputLabel">ABC(Academic Bank Of Credits)ID:</label>
                        <input type="text" name="AbcID" class="form-control" id="AbcID"  placeholder="ABC-ID" value="<?php echo $AbcID; ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="AadhaarNumber" class="form-label" id="inputLabel">Aadhaar Number :</label>
                        <input type="text" name="AadhaarNumber" class="form-control" id="AadhaarNumber" minlength="12"
                         maxlength="12" placeholder="Aadhaar Number" value="<?php echo $AadhaarNumber; ?>">
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="Email" class="form-label">Email:</label>
                    <input type="email" name="Email" class="form-control" id="Email" placeholder="Email Address" required value="<?php echo $Email; ?>">
                </div>
                <div class="col-md-3">
                    <label for="DOB" class="form-label">Date of Birth:</label>
                    <input type="date" name="DOB" class="form-control" id="DOB" required value="<?php echo $DOB; ?>">
                </div>

                <div class="col-md-2">
                    <label for="Gender" class="form-label">Gender:</label>
                    <select class="form-select" name="Gender" id="Gender" required>
                        <option value="Male" <?php echo ($Gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($Gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo ($Gender == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="Category" class="form-label">Category:</label>
                    <select class="form-select" name="Category" id="Category" required>
                        <option value="" disabled selected>Select Category</option>
                        <?php
                        // Fetch categories from the database
                        $categoryQuery = "SELECT * FROM categories"; // Assuming you have a 'categories' table
                        $categoryResult = $con->query($categoryQuery);

                        // Loop through categories and display them as options
                        while ($categoryRow = $categoryResult->fetch_assoc()) {
                            $selected = ($categoryRow['CategoryCode'] == $CategoryCode) ? 'selected' : ''; // Preselect if necessary
                            echo '<option value="' . $categoryRow['CategoryCode'] . '" ' . $selected . '>' . $categoryRow['CategoryName'] . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="Marks" class="form-label">Marks Obtained (10th):</label>
                    <input type="number" name="Marks" class="form-control" id="Marks" placeholder="Marks in 10th" required value="<?php echo $Marks; ?>">
                </div>
                <div class="col-md-4 d-flex align-items-center gap-3">
                <div class="form-group">
                    <label for="selectUT" class="form-label">Select UT/State:</label>
                    <select class="form-select" id="selectUT" name="UTState" required onchange="updateDistrictField()">
                        <option value="" disabled>Select UT/State</option>
                        <option value="JK" <?php echo ($UTState == 'JK') ? 'selected' : ''; ?>>Jammu and Kashmir</option>
                        <option value="LK" <?php echo ($UTState == 'LK') ? 'selected' : ''; ?>>Ladakh</option>
                        <option value="" disabled <?php echo ($UTState == 'Others') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group" id="districtFieldGroup">
                
                    <label for="District" class="form-label">Select District:</label>
                    <select class="form-select" id="districtField" name="District" required>
                        <option value="<?php echo $District; ?>" selected disabled><?php echo $District; ?></option>
                    </select>
                </div>
                </div>

                <div class="col-md-3">
                    <label for="Tehsil" class="form-label">Tehsil:</label>
                    <input type="text" name="Tehsil" class="form-control" id="Tehsil" placeholder="Enter Tehsil" value="<?php echo $Tehsil; ?>" required>
                </div>

                <div class="col-md-3">
                    <label for="VillageStreet" class="form-label">Village/Street:</label>
                    <input type="text" name="VillageStreet" class="form-control" id="VillageStreet" placeholder="Enter Village or Street" value="<?php echo $VillageStreet; ?>" required>
                </div>

                <div class="col-md-2">
                    <label for="Pincode" class="form-label">Pincode:</label>
                    <input type="text" name="Pincode" class="form-control" id="Pincode" placeholder="Enter Pincode" value="<?php echo $Pincode; ?>" required>
                </div>


                <div class="col-md-6">
                    <label for="Remarks" class="form-label">Remarks:</label>
                    <input type="text" name="Remarks" class="form-control" id="Remarks" placeholder="Remarks" required value="<?php echo $Remarks; ?>">
                </div>



                <div class="col-md-12">
                    <button type="submit" class="btn btn-sm btn-primary">Save these changes</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>