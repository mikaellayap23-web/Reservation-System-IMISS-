<?php
require_once '../config/db.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') die("Login required");

$tab = $_GET['tab'] ?? 'dashboard';

// Dashboard counts
$total = $conn->query("SELECT COUNT(*) c FROM reservations")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) c FROM reservations WHERE status='pending'")->fetch_assoc()['c'];
$approved = $conn->query("SELECT COUNT(*) c FROM reservations WHERE status='approved'")->fetch_assoc()['c'];
$rejected = $conn->query("SELECT COUNT(*) c FROM reservations WHERE status='rejected'")->fetch_assoc()['c'];
$pencil = $conn->query("SELECT COUNT(*) c FROM reservations WHERE type='pencil'")->fetch_assoc()['c'];
$today = date('Y-m-d');

// Today's activities by venue (all users)
$exec_today_admin = $conn->query("SELECT r.*, u.name as user_name 
    FROM reservations r 
    LEFT JOIN users u ON r.user_id=u.id
    WHERE r.date='$today' AND r.venue='Executive Lounge'
    ORDER BY r.time_from ASC");

$aud_today_admin = $conn->query("SELECT r.*, u.name as user_name 
    FROM reservations r 
    LEFT JOIN users u ON r.user_id=u.id
    WHERE r.date='$today' AND r.venue='Auditorium'
    ORDER BY r.time_from ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    height: 100%;
    overflow: hidden;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    background: #ffffff;
    font-size: 14px;
    display: flex;
    flex-direction: column;
}

/* Navbar */
.navbar {
    background: linear-gradient(135deg, #5dade2 0%, #5499c7 100%) !important;
    border-bottom: none;
    padding: 0.75rem 1.5rem;
    box-shadow: 0 2px 8px rgba(93, 173, 226, 0.3);
    flex-shrink: 0;
}

.navbar-brand {
    font-size: 1.1rem;
    color: #ffffff !important;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.navbar .btn-danger {
    background: #ffffff;
    color: #e74c3c;
    border: none;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 0.4rem 0.85rem;
    border-radius: 6px;
}

.navbar .btn-danger:hover {
    background: #f8f9fa;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(255, 255, 255, 0.4);
}

.navbar .navbar-nav .nav-item {
    display: flex;
    align-items: center;
}

/* Content */
.content-wrapper {
    background: #f5f7fa;
    padding: 1.5rem !important;
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* Tab Content */
.tab-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.tab-pane {
    flex: 1;
    overflow-y: auto;
    display: none;
}

.tab-pane.active {
    display: block;
}

/* New Booking Tab - Compact styling for full page fit */
body.tab-newbooking .content-wrapper {
    padding: 0.5rem !important;
}

body.tab-newbooking .nav-tabs {
    margin-bottom: 0.5rem !important;
}

body.tab-newbooking .tab-content {
    height: calc(100vh - 110px);
    overflow: hidden;
}

body.tab-newbooking .tab-pane {
    height: 100%;
    overflow: hidden;
}

body.tab-newbooking .reservation-form h3 {
    font-size: 1rem;
    margin-bottom: 0.5rem;
}

body.tab-newbooking .reservation-form .form-group {
    margin-bottom: 0.5rem;
}

body.tab-newbooking .reservation-form .form-control {
    padding: 0.4rem 0.65rem;
    font-size: 0.82rem;
}

body.tab-newbooking .reservation-form .card-header {
    padding: 0.5rem 0.85rem;
    font-size: 0.85rem;
}

body.tab-newbooking .reservation-form .card-body {
    padding: 0.75rem;
    padding-bottom: 2rem;
}

body.tab-newbooking .reservation-form .btn {
    padding: 0.4rem 0.85rem;
    font-size: 0.78rem;
}

body.tab-newbooking .reservation-form label {
    font-size: 0.75rem;
    margin-bottom: 0.25rem;
}

body.tab-newbooking .reservation-form .alert {
    padding: 0.4rem 0.65rem;
    font-size: 0.75rem;
    margin-bottom: 0.4rem;
}

body.tab-newbooking .card {
    height: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border-radius: 8px;
    margin-bottom: 0;
}

body.tab-newbooking .card .card-body {
    overflow-y: auto;
    flex: 1;
}

/* Tabs - Compact for newbooking */
body.tab-newbooking .nav-tabs .nav-link {
    padding: 0.5rem 0.85rem;
    font-size: 0.82rem;
}

/* Tabs */
.nav-tabs {
    border-bottom: 2px solid #e9ecef;
    margin-bottom: 1.5rem;
}

.nav-tabs .nav-link {
    border: none;
    color: #718096;
    padding: 0.75rem 1.25rem;
    background: transparent;
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: 8px 8px 0 0;
    transition: all 0.2s ease;
}

.nav-tabs .nav-link:hover {
    color: #b19cd9;
    background: #f7fafc;
}

.nav-tabs .nav-link.active {
    background: linear-gradient(135deg, #c9a8e8 0%, #b19cd9 100%);
    color: #fff !important;
    border-radius: 8px 8px 0 0;
}

.nav-tabs .nav-link i {
    margin-right: 8px;
}

/* Headings */
h4 {
    font-size: 1.2rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1.5rem;
    letter-spacing: 0.3px;
}

/* Cards */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
    margin-bottom: 1.5rem;
    overflow: hidden;
    background: #fff;
}

.card-header {
    background: #fff;
    border-bottom: 1px solid #f0f0f0;
    border-radius: 10px 10px 0 0 !important;
    font-weight: 600;
    padding: 0.85rem 1.25rem;
    font-size: 0.9rem;
    color: #2c3e50;
}

.card-body {
    padding: 1.25rem;
}

/* Info Boxes - Compact */
.info-box {
    min-height: 48px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
}

.info-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.info-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 3px;
    height: 100%;
    background: rgba(255,255,255,0.2);
}

.info-box .info-box-icon {
    font-size: 1.1rem;
    opacity: 0.9;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    background: rgba(0,0,0,0.08);
}

.info-box .info-box-content { padding: 6px 10px; }

.info-box .info-box-text {
    font-size: 0.62rem;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    opacity: 0.85;
    font-weight: 600;
}

.info-box .info-box-number {
    font-size: 0.95rem;
    font-weight: 700;
    letter-spacing: 0.3px;
}

/* Info Box Colors - Solid, balanced tones */
.bg-info { background: #5dade2 !important; }
.bg-success { background: #58d68d !important; }
.bg-warning { background: #f5b041 !important; }
.bg-danger { background: #e74c3c !important; }
.bg-primary { background: #5499c7 !important; }
.bg-dark { background: #566573 !important; }

/* Buttons */
.btn {
    border-radius: 6px;
    padding: 0.45rem 1rem;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.25s ease;
    border: none;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

.btn-sm {
    padding: 0.35rem 0.85rem;
    font-size: 0.8rem;
}

/* Lists */
ul {
    margin: 0;
    padding-left: 1.25rem;
}

li {
    color: #5a6c7d;
    margin-bottom: 0.5rem;
    font-size: 0.85rem;
    line-height: 1.6;
}

/* Card Headers - Subtle colors */
.card-header.bg-info {
    background: #e8f6f8 !important;
    color: #17a2b8 !important;
}

.card-header.bg-success {
    background: #e8f8f0 !important;
    color: #27ae60 !important;
}

/* Responsive */
@media(max-width: 767px) {
    .navbar { padding: 0.6rem 1rem; }
    .content-wrapper { padding: 1rem !important; }
    .nav-tabs .nav-link { padding: 0.6rem 0.85rem; font-size: 0.85rem; }
    .info-box { min-height: 60px; padding: 0.75rem; }
    .card-body { padding: 1rem; }
}
</style>
</head>

<body class="hold-transition layout-top-nav tab-<?php echo htmlspecialchars($tab); ?>">

<div class="wrapper">

<!-- NAVBAR -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <span class="navbar-brand">Reservation Admin</span>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
        </li>
    </ul>
</nav>

<!-- CONTENT -->
<div class="content-wrapper p-3">

<!-- TABS -->
<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link <?php if($tab=='dashboard') echo 'active'; ?>" href="?tab=dashboard">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($tab=='newbooking') echo 'active'; ?>" href="?tab=newbooking">
            <i class="fas fa-plus"></i> New Booking
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($tab=='allbooking') echo 'active'; ?>" href="?tab=allbooking">
            <i class="fas fa-list"></i> All Bookings
        </a>
    </li>
</ul>

<!-- TAB CONTENT -->
<div class="tab-content">

<?php if($tab=='dashboard'): ?>

    <h4>Dashboard</h4>

    <div class="row" align-items-stretch>
        <?php
        $cards = [
            ['Total',$total,'dark','list'],
            ['Pending',$pending,'warning','hourglass-half'],
            ['Approved',$approved,'success','check'],
            ['Rejected',$rejected,'danger','times'],
            ['Pencil Booking',$pencil,'primary','pencil-alt']
        ];
        foreach($cards as $c): ?>
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="info-box bg-<?php echo $c[2]; ?>">
                <span class="info-box-icon"><i class="fas fa-<?php echo $c[3]; ?>"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text"><?php echo $c[0]; ?></span>
                    <span class="info-box-number"><?php echo $c[1]; ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="row mb-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">Executive Lounge - Today</div>
            <div class="card-body">
                <?php if($exec_today_admin->num_rows>0): ?>
                    <ul>
                        <?php while($row = $exec_today_admin->fetch_assoc()): ?>
                            <li>
                                <?php 
                                    echo htmlspecialchars($row['activity_type']." | ".$row['time_from']."-".$row['time_to']." | Manager: ".$row['program_manager']." | User: ".$row['user_name']); 
                                ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>No activity today.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">Auditorium - Today</div>
            <div class="card-body">
                <?php if($aud_today_admin->num_rows>0): ?>
                    <ul>
                        <?php while($row = $aud_today_admin->fetch_assoc()): ?>
                            <li>
                                <?php 
                                    echo htmlspecialchars($row['activity_type']." | ".$row['time_from']."-".$row['time_to']." | Manager: ".$row['program_manager']." | User: ".$row['user_name']); 
                                ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>No activity today.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php elseif($tab=='newbooking'): ?>

    <?php include(__DIR__ . '/../user/reservation.php'); ?>

<?php elseif($tab=='allbooking'): ?>

    <?php include(__DIR__ . '/approval.php'); ?>

<?php endif; ?>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>