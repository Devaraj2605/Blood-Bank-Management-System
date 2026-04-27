<?php 
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Blood Bank Donor Management System | Blood Donor List</title>
    <!-- Meta tag Keywords -->
    <script>
        addEventListener("load", function () {
            setTimeout(hideURLbar, 0);
        }, false);

        function hideURLbar() {
            window.scrollTo(0, 1);
        }
    </script>
    <!-- // Meta tag Keywords -->

    <!-- Custom-Files -->
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/fontawesome-all.css">
</head>

<body>
    <?php include('includes/header.php');?>

    <!-- Banner Section -->
    <div class="inner-banner-w3ls">
        <div class="container"></div>
    </div>

    <!-- Breadcrumb -->
    <div class="breadcrumb-agile">
        <div aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Blood Donor List</li>
            </ol>
        </div>
    </div>

    <!-- Search Form -->
    <div class="agileits-contact py-5">
        <div class="py-xl-5 py-lg-3">
            <form name="donar" method="post" style="padding-left: 30px;">
                <div class="row">
                    <!-- Blood Group -->
                    <div class="col-lg-4 mb-4">
                        <div class="font-italic">Blood Group<span style="color:red">*</span></div>
                        <div>
                            <select name="bloodgroup" class="form-control" required>
                                <?php 
                                $sql = "SELECT * FROM tblbloodgroup";
                                $query = $dbh->prepare($sql);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                if ($query->rowCount() > 0) {
                                    foreach ($results as $result) { ?>  
                                        <option value="<?php echo htmlentities($result->BloodGroup);?>"><?php echo htmlentities($result->BloodGroup);?></option>
                                    <?php }
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="col-lg-4 mb-4">
                        <div class="font-italic">Location</div>
                        <div><textarea class="form-control" name="location"></textarea></div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="row">
                    <div class="col-lg-4 mb-4">
                        <div><input type="submit" name="sub" class="btn btn-primary" value="submit" style="cursor:pointer"></div>
                    </div>
                </div>
            </form>

            <!-- Donor List Display -->
            <div class="agileits-contact py-5">
                <div class="py-xl-5 py-lg-3">
                    <div class="w3ls-titles text-center mb-5">
                        <h3 class="title">Blood Donor List</h3>
                        <span><i class="fas fa-user-md"></i></span>
                        <p class="mt-2">Search for blood donors based on your requirements.</p>
                    </div>
                    <div class="d-flex">
                        <div class="row package-grids mt-5" style="padding-left: 50px;">
                            <?php
                            if (isset($_POST['sub'])) {
                                $status = 1;
                                $bloodgroup = $_POST['bloodgroup'];
                                $location = $_POST['location'];

                                // Updated query to search by both BloodGroup and Location
                                $sql = "SELECT * FROM tblblooddonars WHERE status=:status AND BloodGroup=:bloodgroup AND Address=:location";
                                $query = $dbh->prepare($sql);
                                $query->bindParam(':status', $status, PDO::PARAM_STR);
                                $query->bindParam(':bloodgroup', $bloodgroup, PDO::PARAM_STR);
                                $query->bindParam(':location', $location, PDO::PARAM_STR);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                
                                if ($query->rowCount() > 0) {
                                    // Display selected Blood Group
                                    echo "<h4>Showing results for Blood Group: <b>" . htmlentities($bloodgroup) . "</b></h4>";
                                    
                                    foreach ($results as $result) { ?>
                                        <div class="col-md-4 pricing">
                                            <div class="price-top">
                                                <a href="single.html">
                                                    <img src="images/blood-donor.jpg" alt="" class="img-fluid" />
                                                </a>
                                                <h3><?php echo htmlentities($result->FullName); ?></h3>
                                            </div>
                                            <div class="price-bottom p-4">
                                                <h4 class="text-dark mb-3">Gender: <?php echo htmlentities($result->Gender);?></h4>
                                                <p class="card-text"><b>Blood Group:</b> <?php echo htmlentities($result->BloodGroup);?></p>
                                                <p class="card-text"><b>Mobile No:</b> <?php echo htmlentities($result->MobileNumber);?></p>
                                                <p class="card-text"><b>Email ID:</b> <?php echo htmlentities($result->EmailId);?></p>
                                                <p class="card-text"><b>Age:</b> <?php echo htmlentities($result->Age);?></p>
                                                <p class="card-text"><b>Address:</b> <?php echo htmlentities($result->Address);?></p>
                                                <p class="card-text"><b>Message:</b> <?php echo htmlentities($result->Message);?></p>
                                                <a class="w3ls-button-agile" href="contact-blood.php?cid=<?php echo $result->id;?>">Request</a>
                                            </div>
                                        </div>
                                    <?php }
                                } else {
                                    echo "No Record Found";
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php');?>

    <!-- Js files -->
    <script src="js/jquery-2.2.3.min.js"></script>
    <script src="js/bootstrap.js"></script>
</body>

</html>
