<?php
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    die("Direct access is not allowed.");
}
?>
<<style>
    .sidebar {
        background-color: #000000;
        color: white;
        width: 250px;
        height: 100vh;
        position: fixed; /* Stick sidebar next to fixed header */
        top: 56px; /* Height of the fixed header */
        left: 0;
        padding-top: 20px;
    }

    .sidebar-link {
        color: white !important;
        transition: background-color 0.3s, color 0.3s;
    }

    .sidebar-link:hover {
        background-color: #34495E;
        border-radius: 5px;
    }

    /* Adjust main content to avoid overlapping */
    .main-content {
        margin-left: 250px; /* Match sidebar width */
        margin-top: 56px; /* Match header height */
        padding: 20px;
    }
</style>

</style>
<div class="sidebar p-3" style="width: 250px; height: 100vh; position: fixed; background-color: #000000; color: white;">
    <h4>Admin Panel</h4>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="overview.php" class="nav-link sidebar-link">Overview</a>
        </li>
        <li class="nav-item">
            <a href="products.php" class="nav-link sidebar-link">Products</a>
        </li>
        <li class="nav-item">
            <a href="orders.php" class="nav-link sidebar-link">Orders</a>
        </li>
        <li class="nav-item">
            <a href="users.php" class="nav-link sidebar-link">Users</a>
        </li>
        <li class="nav-item">
            <a href="Reports.php" class="nav-link sidebar-link">Reports</a>
        </li>
        <li class="nav-item">
            <a href="../authorization/logout.php" class="nav-link text-danger sidebar-link" onclick="return confirm('Are you sure you want to logout?');">Logout</a>

        </li>
    </ul>
</div>
