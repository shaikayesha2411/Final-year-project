<?php
// Database connection
require 'db.php';
// Function to fetch data for each type
function fetchPtoReferences($type) {
    global $conn;
    $sql = "SELECT pto_reference FROM necn_pto_reference WHERE pto_type = '$type'";
    $result = $conn->query($sql);
    if ($result === false) {
        die("Query failed: " . $conn->error);
    }

    $pto_references = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pto_references[] = $row['pto_reference'];
        }
    } else {
        echo "No data found for type: $type";
    }
    return $pto_references;
}

// Fetch references for each type
$type_1_references = fetchPtoReferences('1');
$type_2_references = fetchPtoReferences('2');
$type_3_references = fetchPtoReferences('3');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
    <header>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="image">
                        <img src="assets/img/images.png" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="image pt-4">
                        <img src="assets/img/logos.png" alt="" class="img-fluid">
                    </div>

                </div>
                <div class="col-lg-2">
                    <div class="button mt-4 ">
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    </div>

                </div>
            </div>
        </div>
    </header>
    <hr>
    <section class="myform">
        <div class="container">
            <div class="row">
                <div class="col-12  text-center pt-5 pb-5">

                    <h1>Institutional Activity Management Form</h1>
                </div>
            </div>
            <form action="">

                <div class="row ">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="department" class="form-label">Department/Cell</label>
                        <input type="text" class="form-control" id="department">
                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="coordinator" class="form-label">Name of the Coordinator</label>
                        <input type="text" class="form-control" id="coordinator">
                    </div>


                </div>

                <div class="row">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="title" class="form-label">Title of the Event</label>
                        <input type="text" class="form-control" id="title">
                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="type-1" class="form-label">Type :1(PTO for reference)</label>
                        <select name="type-1" id="type-1" class="form-select">
                            <?php foreach ($type_1_references as $pto_reference): ?>
                                <option value="<?= $pto_reference ?>"><?= $pto_reference ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row  ">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="type-2" class="form-label">Type :2(PTO for reference)</label>

                        <select name="type-2" id="type-2" class="form-select">
                            <?php foreach ($type_2_references as $pto_reference): ?>
                                <option value="<?= $pto_reference ?>"><?= $pto_reference ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="type-3" class="form-label">Type :3(PTO for reference)</label>
                        <select name="type-3" id="type-3" class="form-select">
                            <?php foreach ($type_3_references as $pto_reference): ?>
                                <option value="<?= $pto_reference ?>"><?= $pto_reference ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>
                <div class="row ">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="level" class="form-label">Level(PTO for reference)</label>
                        <select name="" id="level" class="form-select">
                            <option value="Department">DEPARTMENT</option>
                            <option value="Institutional">INTERNATIONAL</option>
                            <option value="Local Society">LOCAL SOCIETY</option>
                            <option value="District">DISTRICT</option>
                            <option value="University">UNIVERSITY</option>
                            <option value="State">STATE</option>
                            <option value="National International">NATIONAL INTERNATIONAL</option>
                        </select>
                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="" class="form-label">Date of Event</label>
                        <div class="box">
                            <div><label for="from" class="form-label">From</label>
                                <input type="date" name="" id="from" class="b-calender">
                            </div>
                            <div>
                                <label for="to" class="form-label">To</label>
                                <input type="date" name="" id="to" class="b-calender">
                            </div>

                        </div>


                    </div>
                </div>
                <div class="row ">

                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">

                        <label for="resource" class="form-label">Resource Person(If)</label>
                        <label for="" class="form-label">(a) Name</label>
                        <label for="" class="form-label">(b) Affiliation</label>
                        <input type="text" class="form-control" id="resource">

                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="target" class="form-label">Targeted Audience</label>
                        <div class="form-check">
                            <label for="" class="form-check-label">I</label>
                            <input type="radio" value="1st year" name="year" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="" class="form-check-label">II</label>
                            <input type="radio" value="2nd year" name="year" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="" class="form-check-label">III</label>
                            <input type="radio" value="3rd year" name="year" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="" class="form-check-label">IV</label>
                            <input type="radio" value="4th year" name="year" class="form-check-input">
                        </div>
                    </div>
                </div>
                <div class="row ">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="" class="form-label">Is Certificate Generation Required</label>
                        <div class="form-check">
                            <label for="yes" class="form-check-label">Yes</label>
                            <input type="radio" value="yes" name="certificate" class="form-check-input" id="yes">
                        </div>
                        <div class="form-check">
                            <label for="no" class="form-check-label">No</label>
                            <input type="radio" value="no" name="certificate" class="form-check-input" id="no">
                        </div>
                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="details" class="for-label">If Any Details</label>
                        <textarea name="" id="details" class="form-control"></textarea>

                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-lg-12 text-center">
                        <button class="btn btn-custom">Submit Iqac</button>
                    </div>
                </div>

            </form>
        </div>


    </section>
    <footer class="">  
        <div class="container">
            <div class="footer-text">
                &copy; 2024 Narayana Engineering College. All Rights Reserved
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>
</body>

</html>