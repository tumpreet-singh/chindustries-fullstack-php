<?php
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    die("Direct access is not allowed.");
}
?>
<style>
    .navbar {
        position: fixed; /* Fixes the navbar to the top */
        top: 0;
        width: 100%;
        z-index: 1000; /* Ensures it stays on top */
        background-color: #1A252F !important;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .nav-link {
        transition: background-color 0.3s, color 0.3s;
        color: #d3d3d3 !important;
    }

    .nav-link:hover {
        background-color: #34495E;
        color: #f8f9fa !important;
        border-radius: 5px;
    }

    .nav-link.text-danger {
        color: #dc3545 !important;
    }
</style>


<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #1A252F; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">CH Industries Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="overview.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-info" href="profile.php">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-info" href="settings.php">Settings</a>
                </li>
                <li class="nav-item">
                     <a href="../authorization/logout.php" class="nav-link text-danger " onclick="return confirm('Are you sure you want to logout?');">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
