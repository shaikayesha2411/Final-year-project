<?php
// Database connection
require '../db.php';
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

// Fetch all activities (only names and IDs)
function fetchActivities() {
    global $conn;
    $sql = "SELECT id, title FROM institutional_activity ORDER BY title ASC"; 
    $result = $conn->query($sql);
    
    if ($result === false) {
        die("Query failed: " . $conn->error);
    }

    $activities = [];
    while ($row = $result->fetch_assoc()) {
        $activities[] = $row;
    }
    return $activities;
}

$activities = fetchActivities();
?>

<?php include('include/dashboard-layout.php'); ?>

<main class="container d-flex justify-content-center align-items-center mt-5 pt-5">
    <div class="col-lg-12 col-md-10 col-sm-12">
        <h3 class="text-center mb-4">Institutional Activities</h3>

        <div class="row mb-4 d-flex justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="input-group">
                    <input type="text" id="search-bar" class="form-control" placeholder="Search Activities" />
                    <button class="btn btn-primary" type="button" id="search-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="row justify-content-center" id="activity-container">
            <?php foreach ($activities as $activity): ?>
                <div class="col-md-4 mb-4 d-flex justify-content-center">
                    <div class="card activity-card shadow-sm text-center" data-id="<?php echo $activity['id']; ?>">
                        <div class="card-body">
                            <h5 class="card-title activity-title" style="cursor:pointer;" data-id="<?php echo $activity['id']; ?>">
                                <?php echo htmlspecialchars($activity['title']); ?>
                            </h5>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<!-- Modal for Displaying Activity Details -->
<div class="modal fade" id="activityModal" tabindex="-1" aria-labelledby="activityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="activityModalLabel">Activity Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="activity-details">
                <!-- Activity details will be loaded here via AJAX -->
            </div>
        </div>
    </div>
</div>

<footer id="footer" class="fixed-bottom">  
    <div class="container">
        <div class="footer-text">&copy; 2025 Narayana Engineering College. All Rights Reserved</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchBar = document.getElementById("search-bar");
    const searchBtn = document.getElementById("search-btn");
    const activityTitles = document.querySelectorAll(".activity-title");

    function filterActivities() {
        const searchQuery = searchBar.value.toLowerCase();
        document.querySelectorAll(".activity-card").forEach(card => {
            const title = card.querySelector(".card-title").textContent.toLowerCase();
            card.style.display = title.includes(searchQuery) ? "block" : "none";
        });
    }

    searchBar.addEventListener("input", filterActivities);
    searchBtn.addEventListener("click", filterActivities);

    activityTitles.forEach(title => {
        title.addEventListener("click", function () {
            const activityId = this.getAttribute("data-id");

            // Fetch activity details using AJAX
            fetch(`fetch_activity.php?id=${activityId}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById("activity-details").innerHTML = data;
                    new bootstrap.Modal(document.getElementById("activityModal")).show();
                })
                .catch(error => console.error("Error fetching activity details:", error));
        });
    });
});
</script>

<style>
.activity-card {
    transition: transform 0.3s ease-in-out;
    cursor: pointer;
    width: 18rem;
}

.activity-card:hover {
    transform: scale(1.05);
    background-color: #f8f9fa;
}

#activity-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
}
</style>
