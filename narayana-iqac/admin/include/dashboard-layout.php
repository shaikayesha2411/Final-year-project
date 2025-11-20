<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>


<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-light text-uppercase" href="admindashboard.php">Admin Dashboard</a>
         
        </div>

    </nav>
    

    <div class="offcanvas offcanvas-start sidebar-nav bg-dark text-light" tabindex="-1" id="offcanvasExample"
        aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header">

            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <nav class="navbar-dark">
                <ul class="navbar-nav">
                    <li>
                        <div class="text-muted small fw-bold text-uppercase px-3">
                            ADMIN
                        </div>
                    </li>
                    <li>
                        <a href="admindashboard.php" class="nav-link px-3 active">
                            <span class="me-2">
                               

                            </span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="my-4">
                        <hr class="dropdown-divider" />
                        <li>
                        <div class="text-muted small fw-bold text-uppercase px-3">
                            Action
                        </div>
                    </li>

                    </li>
                </ul>
            </nav>
            <div class="nav flex-column " id="v-pills-tab" role="tablist" aria-orientation="vertical">
  <a class="nav-link active text-light" id="v-pills-home-tab" data-toggle="pill" href="types.php" role="tab" aria-controls="v-pills-home" aria-selected="true">Types </a>
  <a class="nav-link text-light" id="v-pills-profile-tab" data-toggle="pill" href="manage.php" role="tab" aria-controls="v-pills-profile" aria-selected="false">Manage </a>
  <a class="nav-link text-light" id="v-pills-messages-tab" data-toggle="pill" href="department.php" role="tab" aria-controls="v-pills-messages" aria-selected="false">Department</a>
  <a class="nav-link text-light" id="v-pills-messages-tab" data-toggle="pill" href="cells.php" role="tab" aria-controls="v-pills-messages" aria-selected="false">Cells</a>
  <a class="nav-link text-light" id="v-pills-messages-tab" data-toggle="pill" href="faculty-details.php" role="tab" aria-controls="v-pills-messages" aria-selected="false">Faculty</a>
  <a class="nav-link text-light" id="v-pills-messages-tab" data-toggle="pill" href="activities.php" role="tab" aria-controls="v-pills-messages" aria-selected="false">Activities</a>
  <a class="nav-link text-light" id="v-pills-messages-tab" data-toggle="pill" href="approved_activities.php" role="tab" aria-controls="v-pills-messages" aria-selected="false">Approved Activities</a>
  <a class="nav-link text-light" id="v-pills-messages-tab" data-toggle="pill" href="declined_activities.php" role="tab" aria-controls="v-pills-messages" aria-selected="false">Declined Activities</a>

  <a class="nav-link text-light" id="v-pills-messages-tab" data-toggle="pill" href="exportData.php" role="tab" aria-controls="v-pills-messages" aria-selected="false">Export Data </a>


  <a class="nav-link text-light" id="v-pills-messages-tab" data-toggle="pill" href="../logout.php" role="tab" aria-controls="v-pills-messages" aria-selected="false">Logout</a>
</div>
</div>
</div>


        </div>
    </div>