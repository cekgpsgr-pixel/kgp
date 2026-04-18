<style>
.beautiful-font {
    font-family: 'Arial', sans-serif;
    font-size: 1.5rem;
    color: #ffffff;
    letter-spacing: 1.5px;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
    text-transform: uppercase;
    background-color: #00695c;
    padding: 15px;
    border-radius: 5px;
    box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.2);
    margin: 10px 0;
}

.header-title h4 {
    color: #00695c;
    margin: 5px 0;
    font-size: 1.2rem;
}

/* Responsive Image Styling */
.header-logo img {
    max-width: 100%;
    height: auto;
    border-radius: 5px;
}

/* Welcome Section Styling */
.welcome-section h2 {
    font-size: 1.5rem;
    color: #007bff;
}

.welcome-section h4 {
    font-size: 1rem;
    color: #333333;
}

/* Media Queries for Smaller Devices */
@media (max-width: 768px) {
    .beautiful-font {
        font-size: 1.2rem;
        padding: 10px;
    }

    .header-title h4 {
        font-size: 1rem;
    }

    .welcome-section h2 {
        font-size: 1.2rem;
    }

    .welcome-section h4 {
        font-size: 0.9rem;
    }
}
</style>

<div class="row align-items-center">
    <!-- Logo Section -->
    <div class="col-sm-3 col-md-3 text-center header-logo">
        <img src="logo1.png" alt="College Logo" class="img-fluid">
    </div>

    <!-- Title Section -->
    <div class="col-sm-6 col-md-6 text-center header-title">
        <h2 class="beautiful-font">Kashmir Government Polytechnic College</h2>
        <h4>Gogji-bagh Srinagar</h4>
    </div>

    <!-- Welcome Section -->
    <div class="col-sm-3 col-md-3 text-center welcome-section">
        <h2><?php date_default_timezone_set("Asia/Kolkata");
    $today = date("d-m-Y");
    echo $today;
        ?></h2>
        <h4>
            <span class="glyphicon glyphicon-user"></span>
            <span style="color: red;">&nbsp;&nbsp;</span>
            
        </h4>
    </div>
</div>

