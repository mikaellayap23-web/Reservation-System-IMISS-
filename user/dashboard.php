<?php
include '../config/db.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') die("Login required");

$uid = $_SESSION['user']['id'];
$today = date('Y-m-d');

// Dashboard counts
$today_count = $conn->query("SELECT COUNT(*) as cnt FROM reservations WHERE user_id=$uid AND date='$today'")->fetch_assoc()['cnt'];
$upcoming_count = $conn->query("SELECT COUNT(*) as cnt FROM reservations WHERE user_id=$uid AND date>'$today'")->fetch_assoc()['cnt'];
$pencil_count = $conn->query("SELECT COUNT(*) as cnt FROM reservations WHERE user_id=$uid AND type='pencil'")->fetch_assoc()['cnt'];
$confirmed_count = $conn->query("SELECT COUNT(*) as cnt FROM reservations WHERE user_id=$uid AND status='approved'")->fetch_assoc()['cnt'];
$pending_count = $conn->query("SELECT COUNT(*) as cnt FROM reservations WHERE user_id=$uid AND status='pending'")->fetch_assoc()['cnt'];
$total_count = $conn->query("SELECT COUNT(*) as cnt FROM reservations WHERE user_id=$uid")->fetch_assoc()['cnt'];

// Today's activities by venue
$exec_today = $conn->query("SELECT * FROM reservations WHERE user_id=$uid AND date='$today' AND venue='Executive Lounge' ORDER BY time_from ASC");
$aud_today = $conn->query("SELECT * FROM reservations WHERE user_id=$uid AND date='$today' AND venue='Auditorium' ORDER BY time_from ASC");

// All reservations for table
$reservations = $conn->query("SELECT * FROM reservations WHERE user_id=$uid ORDER BY date DESC, time_from ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

<style>
    body {
        font-size: 14px;
        background: #f5f7fa;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }

    /* Remove sidebar space */
    .main-sidebar { display: none !important; }
    .content-wrapper, .main-footer { margin-left: 0 !important; }
    .main-header { margin-left: 0 !important; }

    /* Navbar - Modern Clean Look */
    .main-header {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 0.75rem 1.5rem;
        background: #fff;
        border-bottom: 1px solid #e9ecef;
    }
    .main-header .navbar-brand {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2c3e50;
        letter-spacing: 0.3px;
    }
    .main-header .btn-danger {
        background: #e74c3c;
        border: none;
        font-weight: 500;
        box-shadow: 0 2px 5px rgba(231, 76, 60, 0.3);
    }
    .main-header .btn-danger:hover {
        background: #c0392b;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(231, 76, 60, 0.4);
    }

    /* Content */
    .content-wrapper { padding: 1.5rem !important; }
    .content-wrapper h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1.5rem;
        letter-spacing: 0.3px;
    }

    /* Info Boxes - Compact */
    .info-box {
        min-height: 48px;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        margin-bottom: 1rem;
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .info-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }
    .info-box .info-box-icon {
        font-size: 1.1rem;
        opacity: 0.9;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        background: rgba(255,255,255,0.25);
    }
    .info-box .info-box-content { padding: 6px 10px; }
    .info-box .info-box-text {
        font-size: 0.62rem;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        opacity: 0.95;
        font-weight: 600;
    }
    .info-box .info-box-number {
        font-size: 0.95rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    /* Refined color palette - Solid, balanced tones */
    .bg-info { background: #5dade2 !important; }
    .bg-warning { background: #f5b041 !important; }
    .bg-primary { background: #5499c7 !important; }
    .bg-secondary { background: #85929e !important; }
    .bg-success { background: #58d68d !important; }
    .bg-dark { background: #566573 !important; }

    /* Cards - Elevated Design */
    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        margin-bottom: 1.5rem;
        overflow: hidden;
        background: #fff;
    }
    .card-header {
        font-size: 0.9rem;
        font-weight: 600;
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid #f0f0f0;
        letter-spacing: 0.3px;
        background: #fff;
        color: #2c3e50;
    }
    .card-body { padding: 1.25rem; font-size: 0.9rem; }

    /* Cards for today's activities - Subtle headers */
    .card-header.bg-info {
        background: #e8f6f8 !important;
        color: #17a2b8 !important;
    }
    .card-header.bg-success {
        background: #e8f8f0 !important;
        color: #27ae60 !important;
    }

    .card ul { margin: 0; padding-left: 1.25rem; }
    .card li {
        margin-bottom: 0.5rem;
        color: #5a6c7d;
        line-height: 1.6;
    }

    /* Buttons - Modern Style */
    .btn {
        font-size: 0.85rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.25s ease;
        border: none;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }
    .btn i { margin-right: 6px; }
    .mb-3 .btn { margin-right: 0.5rem; }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 2px 5px rgba(102, 126, 234, 0.3);
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
    }
    .btn-info {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 2px 5px rgba(102, 126, 234, 0.3);
    }
    .btn-info:hover {
        background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
    }

    /* Table - Clean & Modern */
    .table { font-size: 0.85rem; margin-bottom: 0; }
    .table thead th {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: #f8f9fa;
        color: #718096;
        border-bottom: 2px solid #e9ecef;
        padding: 0.75rem 0.6rem;
    }
    .table tbody td {
        padding: 0.75rem 0.6rem;
        vertical-align: middle;
        color: #5a6c7d;
        border-color: #f0f0f0;
    }
    .table tbody tr {
        transition: all 0.2s ease;
    }
    .table tbody tr:hover {
        background: #f8f9fa;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    /* Badges - Refined */
    .badge {
        font-size: 0.7rem;
        padding: 0.35rem 0.6rem;
        font-weight: 600;
        letter-spacing: 0.3px;
        border-radius: 4px;
    }
    .badge-success {
        background: #58d68d;
    }
    .badge-warning {
        background: #f5b041;
        color: #fff;
    }
    .badge-danger {
        background: #e74c3c;
    }

    /* Buttons in table */
    .btn-sm { padding: 0.3rem 0.55rem; font-size: 0.78rem; }
    .btn-primary.btn-sm { box-shadow: 0 1px 3px rgba(84, 153, 199, 0.3); }
    .btn-danger.btn-sm {
        background: #e74c3c;
        box-shadow: 0 1px 3px rgba(231, 76, 60, 0.3);
    }

    /* Modal - Polished */
    .modal-content {
        border: none;
        border-radius: 10px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    }
    .modal-header {
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid #e9ecef;
        background: #f8f9fa;
        border-radius: 10px 10px 0 0;
    }
    .modal-title {
        font-size: 1rem;
        font-weight: 600;
        color: #2c3e50;
    }
    .modal-body { padding: 1.25rem; }
    .modal-footer {
        padding: 1.1rem 1.25rem;
        border-top: 1px solid #e9ecef;
        background: #f8f9fa;
        border-radius: 0 0 10px 10px;
    }

    /* Responsive */
    @media(max-width: 767px) {
        .info-box { margin-bottom: 0.75rem; }
        .content-wrapper h3 { font-size: 1.15rem; }
        .content-wrapper { padding: 1rem !important; }
    }
</style>

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

<!-- Navbar -->
<nav class="main-header navbar navbar-white navbar-light">
    <span class="navbar-brand">User Dashboard</span>
    <a href="../auth/logout.php" class="btn btn-danger ml-auto">Logout</a>
</nav>

<div class="content-wrapper p-3">
    <h3>Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></h3>

    <div class="row">
        <!-- Dashboard Cards -->
        <?php
        $cards = [
            ['text'=>'Today', 'count'=>$today_count, 'icon'=>'calendar-day', 'color'=>'info', 'tooltip'=>'Reservations today'],
            ['text'=>'Upcoming', 'count'=>$upcoming_count, 'icon'=>'calendar-alt', 'color'=>'warning', 'tooltip'=>'Future reservations'],
            ['text'=>'Pencil', 'count'=>$pencil_count, 'icon'=>'pencil-alt', 'color'=>'primary', 'tooltip'=>'Pencil bookings'],
            ['text'=>'Pending', 'count'=>$pending_count, 'icon'=>'hourglass-half', 'color'=>'secondary', 'tooltip'=>'Pending approvals'],
            ['text'=>'Confirmed', 'count'=>$confirmed_count, 'icon'=>'check', 'color'=>'success', 'tooltip'=>'Approved bookings'],
            ['text'=>'Total', 'count'=>$total_count, 'icon'=>'list', 'color'=>'dark', 'tooltip'=>'All reservations']
        ];
        foreach($cards as $c): ?>
        <div class="col-md-2 col-sm-6">
            <div class="info-box bg-<?php echo $c['color']; ?>" data-toggle="tooltip" title="<?php echo $c['tooltip']; ?>">
                <span class="info-box-icon"><i class="fas fa-<?php echo $c['icon']; ?>"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text"><?php echo $c['text']; ?></span>
                    <span class="info-box-number"><?php echo $c['count']; ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Today's Activities -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">Executive Lounge - Today</div>
                <div class="card-body">
                    <?php if($exec_today->num_rows>0): ?>
                        <ul>
                        <?php while($row = $exec_today->fetch_assoc()): ?>
                            <li><?php echo htmlspecialchars($row['activity_type'] . " | " . $row['time_from'] . "-" . $row['time_to'] . " | Manager: " . $row['program_manager']); ?></li>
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
                    <?php if($aud_today->num_rows>0): ?>
                        <ul>
                        <?php while($row = $aud_today->fetch_assoc()): ?>
                            <li><?php echo htmlspecialchars($row['activity_type'] . " | " . $row['time_from'] . "-" . $row['time_to'] . " | Manager: " . $row['program_manager']); ?></li>
                        <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p>No activity today.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-3">
        <a href="reservation.php" class="btn btn-primary">➕ Create New Reservation</a>
        <a href="calendar.php" class="btn btn-info">📅 View Calendar</a>
    </div>

    <!-- All Reservations Table -->
    <div class="card mt-3">
        <div class="card-header">Your Reservations</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-sm">
                <thead>
                    <tr>
                        <th>Venue</th>
                        <th>Activity Type</th>
                        <th>Program Manager</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $reservations->fetch_assoc()):
                        $status = $row['status'];
                        $badge_class = $status=='approved' ? 'success' : ($status=='pending' ? 'warning' : 'danger');
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['venue']); ?></td>
                        <td><?php echo htmlspecialchars($row['activity_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['program_manager']); ?></td>
                        <td><?php echo date("m/d/Y", strtotime($row['date'])); ?></td>
                        <td><?php echo date("h:i A", strtotime($row['time_from'])) . " - " . date("h:i A", strtotime($row['time_to'])); ?></td>
                        <td><span class="badge badge-<?php echo $badge_class; ?>"><?php echo ucfirst($status); ?></span></td>
                        <td><?php echo ucfirst($row['type']); ?></td>
                        <td>
                            <?php if($row['type']=='pencil' && $status=='pending'): ?>
                                <button class="btn btn-primary btn-sm uploadHOBtn" data-id="<?php echo $row['id']; ?>"><i class="fas fa-upload"></i></button>
                                <a href="cancel_reservation.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="fas fa-times"></i></a>
                            <?php else: ?>
                                <span class="text-success">Submitted</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Single Upload HO Modal -->
<div class="modal fade" id="uploadHO" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data" action="upload_ho.php">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Hospital Order</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="reservation_id" id="reservation_id">
                    <input type="file" name="file" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="upload_ho" class="btn btn-primary">Upload</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
$(function () {
    $('[data-toggle="tooltip"]').tooltip();

    // Open single modal for HO upload
    $('.uploadHOBtn').click(function(){
        var resId = $(this).data('id');
        $('#reservation_id').val(resId);
        $('#uploadHO').modal('show');
    });
});
</script>
</body>
</html>
