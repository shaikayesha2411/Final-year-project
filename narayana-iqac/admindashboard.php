<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/login.css">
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
                        <a href="#" class="nav-link px-3 active">
                            <span class="me-2">
                               

                            </span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="my-4">
                        <hr class="dropdown-divider" />
                        <li>
                        <div class="text-muted small fw-bold text-uppercase px-3">
                            PTO
                        </div>
                    </li>

                    </li>
                </ul>
            </nav>
            <div class="nav flex-column " id="v-pills-tab" role="tablist" aria-orientation="vertical">
  <a class="nav-link active text-light" id="v-pills-home-tab" data-toggle="pill" href="types.php" role="tab" aria-controls="v-pills-home" aria-selected="true">Types of PTO</a>
  <a class="nav-link text-light" id="v-pills-profile-tab" data-toggle="pill" href="manage.php" role="tab" aria-controls="v-pills-profile" aria-selected="false">Manage </a>
  <a class="nav-link text-light" id="v-pills-messages-tab" data-toggle="pill" href="logout.php" role="tab" aria-controls="v-pills-messages" aria-selected="false">Logout</a>
</div>
</div>
</div>


        </div>
    </div>
    <main class="leftside mt-5 pt-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 fw-bold mb-3">Dashboard</div>
            
                <div class="col-md-4">
                    <div class="card  mb-3 text-center card1">
                        <div class="card-header">No.Of students</div>
                        <div class="card-body">
                            <h5 class="card-title">213</h5>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-4">
                    <div class="card  mb-3 text-center card2">
                        <div class="card-header">Types of references</div>
                        <div class="card-body">
                            <h5 class="card-title">3</h5>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-4">
                    <div class="card  mb-3 text-center card3">
                        <div class="card-header">No.of Events</div>
                        <div class="card-body">
                            <h5 class="card-title">6</h5>
                        </div>
                    </div>
                </div>
            
                <!-- Add other cards similarly -->
            </div>
            <div class="row justify-content-center mt-5">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">Graphical View</div>
                        <div class="card-body">
                        <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                            
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        


    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
        <script src="https://canvasjs.com/assets/script/jquery-1.11.1.min.js"></script>
        <script src="https://cdn.canvasjs.com/jquery.canvasjs.min.js"></script>


        <script src="/assets/js/chart.js"></script>
        <script>
            window.onload = function () {

var options = {
    animationEnabled: true,
    theme: "light2",
    title:{
        text: "Events Vs No.of students Vs Type of references"
    },
    axisX:{
        valueFormatString: "DD MMM"
    },
    axisY: {
        title: "Number of Students",
        suffix: "",
        minimum: 30
    },
    toolTip:{
        shared:true
    },  
    legend:{
        cursor:"pointer",
        verticalAlign: "bottom",
        horizontalAlign: "left",
        dockInsidePlotArea: true,
        itemclick: toogleDataSeries
    },
    data: [
        {
        type: "line",
        showInLegend: true,
        name: "Projected Events",
        markerType: "square",
        xValueFormatString: "DD MMM, YYYY",
        color: "#FF781F",
        yValueFormatString: "#,##0K",
        dataPoints: [
            { x: new Date(2017, 10, 1), y: 63 },
            { x: new Date(2017, 10, 2), y: 69 },
            { x: new Date(2017, 10, 3), y: 65 },
            { x: new Date(2017, 10, 4), y: 70 },
            { x: new Date(2017, 10, 5), y: 71 },
            { x: new Date(2017, 10, 6), y: 65 },
            { x: new Date(2017, 10, 7), y: 73 },
            { x: new Date(2017, 10, 8), y: 96 },
            { x: new Date(2017, 10, 9), y: 84 },
            { x: new Date(2017, 10, 10), y: 85 },
            { x: new Date(2017, 10, 11), y: 86 },
            { x: new Date(2017, 10, 12), y: 94 },
            { x: new Date(2017, 10, 13), y: 97 },
            { x: new Date(2017, 10, 14), y: 86 },
            { x: new Date(2017, 10, 15), y: 89 }
        ]
    },
    {
        type: "line",
        showInLegend: true,
        name: "Type of references",
        lineDashType: "dash",
        color:"#134174",
        yValueFormatString: "#,##0K",
        dataPoints: [
            { x: new Date(2017, 10, 1), y: 53 },
            { x: new Date(2017, 10, 2), y: 44 },
            { x: new Date(2017, 10, 3), y: 39 },
            { x: new Date(2017, 10, 4), y: 37 },
            { x: new Date(2017, 10, 5), y: 55 },
            { x: new Date(2017, 10, 6), y: 50 },
            { x: new Date(2017, 10, 7), y: 65 },
            { x: new Date(2017, 10, 8), y: 60 },
            { x: new Date(2017, 10, 9), y: 77 },
            { x: new Date(2017, 10, 10), y: 80 },
            { x: new Date(2017, 10, 11), y: 44 },
            { x: new Date(2017, 10, 12), y: 67 },
            { x: new Date(2017, 10, 13), y: 66 },
            { x: new Date(2017, 10, 14), y: 68 },
            { x: new Date(2017, 10, 15), y: 70 }
        ]
    },
    {
        type: "line",
        showInLegend: true,
        name: "Students",
        lineDashType: "dash",
        color:"#DD0426",
        yValueFormatString: "#,##0K",
        dataPoints: [
            { x: new Date(2017, 10, 1), y: 60 },
            { x: new Date(2017, 10, 2), y: 57 },
            { x: new Date(2017, 10, 3), y: 51 },
            { x: new Date(2017, 10, 4), y: 56 },
            { x: new Date(2017, 10, 5), y: 54 },
            { x: new Date(2017, 10, 6), y: 55 },
            { x: new Date(2017, 10, 7), y: 54 },
            { x: new Date(2017, 10, 8), y: 69 },
            { x: new Date(2017, 10, 9), y: 65 },
            { x: new Date(2017, 10, 10), y: 66 },
            { x: new Date(2017, 10, 11), y: 63 },
            { x: new Date(2017, 10, 12), y: 67 },
            { x: new Date(2017, 10, 13), y: 66 },
            { x: new Date(2017, 10, 14), y: 56 },
            { x: new Date(2017, 10, 15), y: 64 }
        ]
        
    },
]
};
$("#chartContainer").CanvasJSChart(options);

function toogleDataSeries(e){
    if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
        e.dataSeries.visible = false;
    } else{
        e.dataSeries.visible = true;
    }
    e.chart.render();
}

}
        </script>

</body>

</html>