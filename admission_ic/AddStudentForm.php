<?php
include 'CheckLogIn.php';
include '../connection.php';
if (isset($_SESSION['RollNumber'])) {
    unset($_SESSION['RollNumber']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Add Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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

        function updateSelectedByFields() {
            const selectedBy = document.getElementById('selectedBy');
            const selectedValue = selectedBy.value;
            const additionalFieldsRow = document.getElementById('additionalFieldsRow');

            additionalFieldsRow.innerHTML = '';

            if (selectedValue === 'JKBOTE') {
                additionalFieldsRow.innerHTML = `
                    <div class="col-md-3">
                        <label for="boteNotificationNumber" class="form-label">BOTE Notification Number:</label>
                        <input type="text" name="boteNotificationNumber" class="form-control" id="boteNotificationNumber" placeholder="Notification Number" required>
                    </div>
                    <div class="col-md-3">
                        <label for="dateOfNotification" class="form-label">Date of Notification:</label>
                        <input type="date" name="dateOfNotification" class="form-control" id="dateOfNotification" required>
                    </div>
                    <div class="col-md-3">
                        <label for="rank" class="form-label">Rank in the List:</label>
                        <input type="number" name="rank" class="form-control" id="rank" min="1" placeholder="Rank" required>
                    </div>
                    <div class="col-md-3">
                        <label for="serialNo" class="form-label">Serial No in List:</label>
                        <input type="number" name="serialNo" class="form-control" id="serialNo"  min="1"  placeholder="Serial No" required>
                    </div>`;
            } else if (selectedValue === 'COLLEGE') {
                additionalFieldsRow.innerHTML = `
                    <div class="col-md-3">
                        <label for="collegeNotificationNumber" class="form-label">College Notification Number:</label>
                        <input type="text" name="collegeNotificationNumber" class="form-control" id="collegeNotificationNumber" placeholder="Notification Number" required>
                    </div>
                    <div class="col-md-3">
                        <label for="collegeNotificationDate" class="form-label">Notification Date:</label>
                        <input type="date" name="collegeNotificationDate" class="form-control" id="collegeNotificationDate" required>
                    </div>
                    <div class="col-md-3">
                        <label for="uploadNotice" class="form-label">College Admission letter:</label>
                        <input type="file" name="uploadNotice" class="form-control" id="uploadNotice" accept=".pdf" required>
                    </div>
                    <div class="col-md-3">
                        <label for="serialNoCollege" class="form-label">Serial No in Notification:</label>
                        <input type="number" name="serialNoCollege"  min="1"  class="form-control" id="serialNoCollege" placeholder="Serial No" required>
                    </div>`;
            }
        }

        function updateDistrictField() {
            const utSelect = document.getElementById('selectUT');
            const districtFieldGroup = document.getElementById('districtFieldGroup');
            const selectedUT = utSelect.value;

            districtFieldGroup.innerHTML = '';

            if (selectedUT === 'Others') {
                const input = document.createElement('input');
                input.type = 'text';
                input.className = 'form-control';
                input.id = 'districtField';
                input.name = 'District';
                input.placeholder = 'Enter District';
                input.required = true;
                districtFieldGroup.appendChild(input);
            } else {
                const select = document.createElement('select');
                select.className = 'form-control';
                select.id = 'districtField';
                select.name = 'District';
                select.required = true;

                const placeholderOption = document.createElement('option');
                placeholderOption.value = '';
                placeholderOption.textContent = 'Please Select District';
                placeholderOption.selected = true;
                placeholderOption.disabled = true;
                select.appendChild(placeholderOption);

                const districtsByUT = {
                    "JK": [
                        "Srinagar", "Budgam", "Ganderbal", "Pulwama", "Baramulla", "Anantnag", "Kulgam",
                        "Bandipora", "Kupwara", "Shopian",
                        "Jammu", "Udhampur", "Kathua", "Doda", "Kishtwar", "Samba", "Reasi", "Poonch", "Ramban", "Rajouri"
                    ],
                    "LK": [
                        "Leh", "Kargil"
                    ]
                };

                if (districtsByUT[selectedUT]) {
                    districtsByUT[selectedUT].forEach(district => {
                        const option = document.createElement('option');
                        option.value = district;
                        option.textContent = district;
                        select.appendChild(option);
                    });
                }

                districtFieldGroup.appendChild(select);
            }
        }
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
        <h1 class="text-center mb-4">New Student Registration Form</h1>
        <div class="alert alert-warning" role="alert">
            <i class="text-center"> "Enter details as per the 10th class marks sheet</i>"
        </div>
        <?php
        if (isset($_SESSION['ERROR'])) {
            echo '<div class="alert alert-danger" role="alert">' . $_SESSION['ERROR'] .
                '</div>';
            unset($_SESSION['ERROR']);
        }
        ?>
        <form name="form1" action="AddStudentAction.php" method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="selectedBy" class="form-label">Selected By:</label>
                    <select class="form-select" id="selectedBy" name="selectedBy" required onchange="updateSelectedByFields()">
                        <option value="" selected disabled>Please Select</option>
                        <option value="JKBOTE">J&K BOTE</option>
                        <option value="COLLEGE">College</option>
                    </select>
                </div>
                <div class="col-md-9 row g-3" id="additionalFieldsRow"></div>


                <div class="col-md-3">
                    <label for="FullName" class="form-label">Full Name of the student:</label>
                    <input type="text" name="FullName" class="form-control text-uppercase" id="FullName" placeholder="Full name of the student" required>
                </div>
                <div class="col-md-3">
                    <label for="Parentage" class="form-label">Parentage:</label>
                    <input type="text" name="Parentage" class="form-control text-uppercase" id="Parentage" placeholder="Parentage" required>
                </div>
                <div class="col-md-2">
                    <label for="DOB" class="form-label">Date of Birth:</label>
                    <input type="date" name="DOB" class="form-control" id="DOB" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Gender:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="Gender" id="Male" value="Male" checked>
                        <label class="form-check-label" for="Male">Male</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="Gender" id="Female" value="Female">
                        <label class="form-check-label" for="Female">Female</label>
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="Category" class="form-label">Category</label>
                    <select class="form-select" name="Category" required>
                        <option value="" selected disabled>Please Select</option>
                        <?php
                        $sql = "SELECT * FROM categories";
                        $stmt = $con->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        while ($row = $result->fetch_assoc()) {
                            echo '<option value="' . $row['CategoryCode'] . '">' . $row['CategoryName'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="MobileNumber" class="form-label">Mobile Number of student:</label>
                    <input type="tel" name="MobileNumber" class="form-control" id="MobileNumber" placeholder="Student Mobile Number" pattern="[6-9][0-9]{9}" required onkeypress="return onlyNumberKey(event)" maxlength="10">
                </div>
                <div class="col-md-2">
                    <label for="ParentMobileNumber" class="form-label">Mobile Number of parent:</label>
                    <input type="tel" name="ParentMobileNumber" class="form-control" id="ParentMobileNumber" placeholder="Parent's Contact Number" pattern="[6-9][0-9]{9}" required onkeypress="return onlyNumberKey(event)" maxlength="10">
                </div>
                <div class="col-md-3">
                    <label for="emailid" class="form-label">Email ID:</label>
                    <input type="email" name="emailid" class="form-control" id="emailid" placeholder="Email ID" required>
                </div>





                <div class="col-md-3">
                    <label for="Branch" class="form-label">Branch Allotted:</label>
                    <select class="form-select" id="selectBox" name="Branch" required onchange="updateInputLabel()">
                        <option value="" selected disabled>Please Select</option>
                        <?php
                        $sql = "SELECT * FROM branches";
                        $stmt = $con->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        while ($row = $result->fetch_assoc()) {
                            echo '<option value="' . $row['BranchCode'] . '">' . $row['BranchName'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="marks" class="form-label" id="inputLabel">Marks Obtained(10th):</label>
                    <input type="number" name="marks" class="form-control" id="marks" min="160" required>
                </div>

                <div class="row mt-2">
                    <div class="col-md-3">
                        <label for="AbcID" class="form-label" id="inputLabel">ABC(Academic Bank Of Credits)ID:</label>
                        <input type="text" name="AbcID" class="form-control" id="AbcID"  placeholder="ABC-ID">
                    </div>
                    <div class="col-md-3">
                        <label for="AadhaarNumber" class="form-label" id="inputLabel">Aadhaar Number :</label>
                        <input type="text" name="AadhaarNumber" class="form-control" id="AadhaarNumber" minlength="12"
                         maxlength="12"  placeholder="Aadhaar Number">
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-center gap-3">
                    <div class="form-group">
                        <label for="selectUT" class="form-label">Select UT / State:</label>
                        <select class="form-control" id="selectUT" name="UT" required onchange="updateDistrictField()">
                            <option value="" selected disabled>Please Select UT</option>
                            <option value="JK">Jammu and Kashmir</option>
                            <option value="LK">Ladakh</option>
                            <option value="" disabled>Others</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="districtField" class="form-label">Select District:</label>
                        <div id="districtFieldGroup">
                            <select class="form-control" id="districtField" name="District" required>
                                <option value="" selected disabled>Please Select District</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="Pincode" class="form-label">Tehsil:</label>
                    <input type="text" name="Tehsil" class="form-control text-uppercase" id="Tehsil" placeholder="Enter Tehsil" required>
                </div>
                <div class="col-md-3">
                    <label for="Village" class="form-label">Village/street:</label>
                    <input type="text" name="Village" class="form-control text-uppercase" id="Village" placeholder="Enter Village" required>
                </div>
                <div class="col-md-2">
                    <label for="Pincode" class="form-label">Pincode:</label>
                    <input type="number" name="pincode" class="form-control" id="Pincode" pattern="^[1-9][0-9]{5}$" placeholder="Enter Pincode" required maxlength="10">
                </div>
                <div class="col-md-6">
                    <label for="Remarks" class="form-label">Deficient Documents(If Any)/Remarks:</label>
                    <input type="text" name="Remarks" class="form-control" id="Remarks" placeholder="Pending Docs (If Any)/Remarks">
                </div>
                <?php
                if (!isset($_SESSION['form_token'])) {
                    $_SESSION['form_token'] = bin2hex(random_bytes(32));
                }
                ?>
                <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">
                <div class="col-12 text-center">
                    <button type="submit" name="submit_button" class="btn btn-primary">Register Student</button>
                </div>
            </div>
        </form>
    </div>
    <?php include '../footer.php'; ?>
</body>
</html>