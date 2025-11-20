<?php include('include/dashboard-layout.php'); 

require '../db.php'; 
 // Ensure this file connects to your database

// Fetch count of departments
$sql = "SELECT COUNT(*) AS department_count FROM necn_dept";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$department_count = $row['department_count'];
$query2 = "SELECT COUNT(*) AS active_faculty FROM faculty_registration WHERE status = 'active'";
$result2 = mysqli_query($conn, $query2);
$row2 = mysqli_fetch_assoc($result2);
$active_faculty = $row2['active_faculty']; 
// Fetch the count of events
$query3 = "SELECT COUNT(*) AS event_count FROM institutional_activity";
$result3 = mysqli_query($conn, $query3);
$row3 = mysqli_fetch_assoc($result3);
$event_count = $row3['event_count']; 
?>
    <main class="leftside mt-5 pt-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 fw-bold mb-3">Dashboard</div>
                <div class="col-md-4">
                    <div class="card  mb-3 text-center card1">
                        <div class="card-header">No.Of Departments</div>
                        <div class="card-body">
                        <h5 class="card-title"><?php echo $department_count; ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card  mb-3 text-center card2">
                        <div class="card-header">Faculty</div>
                        <div class="card-body">
                        <h5 class="card-title"><?php echo $active_faculty; ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card  mb-3 text-center card3">
                        <div class="card-header">No.of Events</div>
                        <div class="card-body">
                        <h5 class="card-title"><?php echo $event_count; ?></h5>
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
        text: "Events Vs No.of students Vs Departments"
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
        name: "Department",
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