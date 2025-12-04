<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>
    
        <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css'); ?>">

</head>
<body>

<div class="cd-container">

    <!-- Sidebar -->
    <aside class="cd-sidebar">
        <div class="cd-logo">FINGERPRINT<br><span>DASHBOARD</span></div>

        <ul class="cd-menu">
            <li class="cd-menu-item active">Dashboard</li>
            <li class="cd-menu-item">My Reports</li>
            <li class="cd-menu-item">My Profile</li>
            <li class="cd-menu-item">Settings</li>
            <li class="cd-menu-item">Logout</li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="cd-main">

        <!-- Header -->
        <header class="cd-header">
            <h2>Welcome, User</h2>
            <div class="cd-user-box">
                <img src="https://i.pravatar.cc/40" alt="User">
                <span>John Doe</span>
            </div>
        </header>

        <!-- Summary Cards -->
        <section class="cd-cards">
            <div class="cd-card">
                <h3>Fingerprint Reports</h3>
                <p>04 Available</p>
            </div>

            <div class="cd-card">
                <h3>Last Login</h3>
                <p>2 Hours Ago</p>
            </div>

            <div class="cd-card">
                <h3>Downloads</h3>
                <p>12 Files</p>
            </div>
        </section>

        <!-- Report Section -->
        <section class="cd-report-section">
            <h3>Your Latest Report</h3>

            <div class="cd-report-box">
                <p>Your fingerprint report is ready for viewing and downloading.</p>

                <button class="cd-btn-view" onclick="openReport()">View Report</button>
                <button class="cd-btn-download">Download PDF</button>
            </div>

            <!-- PDF Viewer -->
            <iframe id="cd-pdf-viewer" class="cd-pdf-viewer" src="" style="display:none;"></iframe>
        </section>

    </main>
</div>

<script>
function openReport() {
    document.getElementById("cd-pdf-viewer").style.display = "block";
    document.getElementById("cd-pdf-viewer").src = "your-report.pdf"; // Replace with report file path
}
</script>

</body>
</html>
