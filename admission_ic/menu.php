<nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="AdmissionInchargeHome.php">KGP-SGR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php
                    if(isset($_SESSION['PreviousRecord']))
                    {
                    
                        echo '<li>
                        <a class="nav-link btn btn-sm btn-primary text-white" href="AdmissionInchargeHome.php">
                            <i class="bi bi-house"></i> Back To ' . date('Y') . '
                        </a>
                      </li>';}
                    else{
                       
                        echo'<li><a class="nav-link" href="AdmissionInchargeHome.php"><i class="bi bi-house"></i> Home</a></li>';
                    }
                 
                    $currentPage = basename($_SERVER['PHP_SELF']);
                    if(isset($_SESSION['PreviousURL']) && $_SESSION['PreviousURL']=="SearchFormAction.php"){
                        echo '
                            <li><a class="nav-link" href="SearchForm.php"><i class="bi bi-arrow-left"></i> Go Back To Search Page</a></li>';
                            unset($_SESSION['PreviousURL']);

                    }
                    if(isset($_SESSION['PreviousRecord']) && $currentPage !="PreviousRecord.php"){
                        echo '
                            <li><a class="nav-link" href="PreviousRecord.php"><i class="bi bi-arrow-left"></i> Previous Record Home</a></li>';
                    

                    } 
                  
                    if ($currentPage == "AdmissionDateWiseList.php") {
                        echo'<li><a class="nav-link" href="AdmissionDateWiseListForm.php"><i class="bi bi-arrow-left"></i>Back to Admission List Date wise</a></li>';

                    }
                    if ($currentPage == "MasterGenerateReport.php") {
                        echo'<li><a class="nav-link" href="MasterReportForm.php"><i class="bi bi-arrow-left"></i>Back</a></li>';

                    }
                    if ($currentPage == "SelectionModeReport.php") {
                        echo'<li><a class="nav-link" href="SelectionModeReportForm.php"><i class="bi bi-arrow-left"></i>Back</a></li>';

                    }
                    
                    if ($currentPage == "AdmissionInchargeHome.php") {
                        if ($_SESSION['Role'] == "Admission Incharge" || $_SESSION['Role'] == "PRINCIPAL") {
                            echo '
                            <li><a class="nav-link" href="AddStudentForm.php"><i class="bi bi-plus-circle"></i> Add Student</a></li>
                            <li><a class="nav-link" href="UpdateSearchForm.php"><i class="bi bi-pencil-square"></i> Update Details</a></li>
                            <li><a class="nav-link" href="BranchChange1.php"><i class="bi bi-arrow-repeat"></i> Branch Change</a></li>
                            <li><a class="nav-link" href="CancelAdmissionForm.php"><i class="bi bi-x-circle"></i> Cancel Admission</a></li>
                            <li><a class="nav-link" href="SearchForm.php"><i class="bi bi-search"></i> Search Student</a></li>';
                        }
                    ?>
                    <li><a class="nav-link" href="PreviousRecodForm.php"><i class="bi bi-calendar"></i> Previous Record</a></li>

                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-list"></i> Reports
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                            <li><a class="dropdown-item" href="AdmissionDateWiseListForm.php"><i class="bi bi-calendar-check"></i>Admission List Date wise</a></li>
                            <li><a class="dropdown-item" href="SelectionModeReportForm.php"><i class="bi bi-collection"></i> Selection Mode Branch-Wise</a></li>
                            <li><a class="dropdown-item" href="BranchWiseAdmissionList.php"><i class="bi bi-folder2"></i> Branch-Wise Condidate List</a></li>
                            <li><a class="dropdown-item" href="AbcIDAadhaarList.php"><i class="bi bi-person-check"></i>Student list with ABC ID & AADHAAR </a></li>
                            <li><a class="dropdown-item" href="DistrictWiseBranchWiseList.php"><i class="bi bi-geo-alt"></i> Condidate List With Address</a></li>
                            <li><a class="dropdown-item" href="BranchCategoryWise.php"><i class="bi bi-people"></i> Category-Wise Count</a></li>
                            <li><a class="dropdown-item" href="GenderWiseCount.php"><i class="bi bi-gender-ambiguous"></i> Gender-Wise Count</a></li>
                            <li><a class="dropdown-item" href="MasterReportForm.php"><i class="bi bi-bar-chart-line"></i> Advanced Reports</a></li>
                            <li><a class="dropdown-item" href="DeficientDoc.php"><i class="bi bi-file-earmark-text"></i> Students with Deficient Documents</a></li>
                        </ul>
                    </li>
                    <?php
                    }
                    $currentPage = basename($_SERVER['PHP_SELF']);
                    if ($currentPage == "PreviousRecord.php") {?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-list"></i> Reports
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                            <li><a class="dropdown-item" href="BranchWiseAdmissionList.php"><i class="bi bi-folder2"></i> Branch-Wise Student List</a></li>
                            <li><a class="dropdown-item" href="DistrictWiseBranchWiseList.php"><i class="bi bi-geo-alt"></i> Condidate List With Address</a></li>
                            <li><a class="dropdown-item" href="GenderWiseCount.php"><i class="bi bi-gender-ambiguous"></i> Gender-Wise Count</a></li>
                        </ul>
                    </li>
                    <?php

                    }
                    ?>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li><a class="nav-link btn btn-sm btn-danger text-white" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>