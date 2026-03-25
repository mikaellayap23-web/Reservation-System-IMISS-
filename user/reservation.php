<?php
require_once '../config/db.php';

if(!isset($_SESSION['user'])) die("Login required");

$uid = $_SESSION['user']['id'];
$isEdit = false;

// ================= EDIT LOAD =================
if(isset($_GET['edit_id'])){
    $id = $_GET['edit_id'];
    $isEdit = true;

    $edit = $conn->query("SELECT * FROM reservations WHERE id=$id")->fetch_assoc();

    // assign values
    $venue = $edit['venue'];
    $activity_type = $edit['activity_type'];
    $program_manager = $edit['program_manager'];
    $date = $edit['date'];
    $time_from = $edit['time_from'];
    $time_to = $edit['time_to'];
}

// ================= SAVE =================
if(isset($_POST['reserve'])){
    $venue = $_POST['venue'];
    $activity_type = $_POST['activity_type'];
    $program_manager = $_POST['program_manager'];
    $date = $_POST['date'];
    $time_from = $_POST['time_from'];
    $time_to = $_POST['time_to'];

    if(isAvailable($conn,$venue,$date,$time_from,$time_to)){

        // ===== UPDATE MODE =====
        if(isset($_POST['reservation_id'])){
            $id = $_POST['reservation_id'];

            $stmt = $conn->prepare("
                UPDATE reservations SET
                    venue=?, activity_type=?, program_manager=?,
                    date=?, time_from=?, time_to=?,
                    status='pending', type='pencil'
                WHERE id=?
            ");
            $stmt->bind_param(
                "ssssssi",
                $venue, $activity_type, $program_manager,
                $date, $time_from, $time_to, $id
            );
            $stmt->execute();

            logAction($conn,$uid,"Updated reservation ID $id");

            $success_msg = "Reservation updated successfully!";

        } else {
        // ===== CREATE MODE =====

            $type = 'pencil';
            $status = 'pending';

            $stmt = $conn->prepare("
                INSERT INTO reservations(
                    user_id, venue, activity_type, program_manager,
                    date, time_from, time_to, status, type
                ) VALUES(?,?,?,?,?,?,?,?,?)
            ");

            $stmt->bind_param(
                "issssssss",
                $uid, $venue, $activity_type, $program_manager,
                $date, $time_from, $time_to, $status, $type
            );
            $stmt->execute();

            logAction($conn,$uid,"Created reservation");

            $success_msg = "Reservation submitted successfully!";
        }

    } else {
        $error_msg = "Selected time slot is already taken!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $isEdit ? 'Edit Reservation' : 'Create Reservation'; ?></title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow: hidden;
    }
    body {
        font-size: 13px;
        background: #f5f7fa;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        display: flex;
        flex-direction: column;
    }

    /* Remove sidebar space */
    .main-sidebar { display: none !important; }
    .content-wrapper, .main-footer { margin-left: 0 !important; }
    .main-header { margin-left: 0 !important; }

    /* Navbar */
    .main-header {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 0.6rem 1.5rem;
        background: #fff;
        border-bottom: 1px solid #e9ecef;
        flex-shrink: 0;
    }
    .main-header .btn-secondary {
        background: #85929e;
        border: none;
        font-weight: 500;
        font-size: 0.8rem;
        padding: 0.4rem 0.85rem;
    }
    .main-header .btn-secondary:hover {
        background: #7a8892;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(133, 146, 158, 0.4);
    }

    /* Content */
    .content-wrapper {
        padding: 1rem 1.5rem !important;
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .content-wrapper h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1rem;
        letter-spacing: 0.3px;
        flex-shrink: 0;
    }

    /* Alerts */
    .alert {
        border: none;
        border-radius: 6px;
        padding: 0.6rem 0.85rem;
        margin-bottom: 0.75rem;
        font-size: 0.85rem;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
    }
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
    }

    /* Card */
    .card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.07);
        overflow: hidden;
        background: #fff;
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }
    .card-header {
        font-size: 0.88rem;
        font-weight: 600;
        padding: 0.65rem 1rem;
        border-bottom: 1px solid #f0f0f0;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        color: #2c3e50;
        letter-spacing: 0.3px;
        flex-shrink: 0;
    }
    .card-body {
        padding: 1rem;
        flex: 1;
        overflow-y: auto;
    }

    /* Form */
    .form-group { margin-bottom: 0.75rem; }
    .form-group label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.35rem;
        letter-spacing: 0.3px;
    }
    .form-control {
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        border: 1px solid #ced4da;
        transition: all 0.2s ease;
        line-height: 1.4;
        height: auto;
    }
    .form-control:focus {
        border-color: #5499c7;
        box-shadow: 0 0 0 2px rgba(84, 153, 199, 0.15);
        outline: none;
    }

    /* Button */
    .btn {
        font-size: 0.8rem;
        padding: 0.45rem 1rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.25s ease;
        border: none;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 2px 5px rgba(102, 126, 234, 0.3);
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
    }
    .btn-secondary {
        background: #85929e;
        box-shadow: 0 2px 5px rgba(133, 146, 158, 0.3);
    }

    /* Responsive */
    @media(max-width: 767px) {
        .content-wrapper h3 { font-size: 1rem; }
        .content-wrapper { padding: 0.75rem 1rem !important; }
        .card-body { padding: 0.75rem; }
    }
</style>
</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<nav class="main-header navbar navbar-white navbar-light">
    <a href="<?php echo $_SESSION['user']['role']=='admin' ? '../admin/admin_home.php' : 'dashboard.php'; ?>" class="btn btn-secondary">⬅ Back</a>
</nav>

<div class="content-wrapper p-3">

<h3><?php echo $isEdit ? 'Edit Reservation' : 'Create New Reservation'; ?></h3>

<?php if(isset($success_msg)) echo "<div class='alert alert-success'>$success_msg</div>"; ?>
<?php if(isset($error_msg)) echo "<div class='alert alert-danger'>$error_msg</div>"; ?>

<div class="card reservation-form">
<div class="card-header">Reservation Form</div>
<div class="card-body">

<form method="POST">

<?php if($isEdit): ?>
<input type="hidden" name="reservation_id" value="<?php echo $id; ?>">
<?php endif; ?>

<div class="form-group">
<label>Venue</label>
<select name="venue" class="form-control" required>
    <option value="Executive Lounge" <?php if(($venue??'')=='Executive Lounge') echo 'selected'; ?>>Executive Lounge</option>
    <option value="Auditorium" <?php if(($venue??'')=='Auditorium') echo 'selected'; ?>>Auditorium</option>
</select>
</div>

<div class="form-group">
<label>Activity Type</label>
<input type="text" name="activity_type" class="form-control" value="<?php echo $activity_type ?? ''; ?>" required>
</div>

<div class="form-group">
<label>Program Manager</label>
<input type="text" name="program_manager" class="form-control" value="<?php echo $program_manager ?? ''; ?>" required>
</div>

<div class="form-group">
<label>Date</label>
<input type="date" name="date" class="form-control" value="<?php echo $date ?? ''; ?>" required>
</div>

<div class="form-group">
<label>Time From</label>
<input type="time" name="time_from" class="form-control" value="<?php echo $time_from ?? ''; ?>" required>
</div>

<div class="form-group">
<label>Time To</label>
<input type="time" name="time_to" class="form-control" value="<?php echo $time_to ?? ''; ?>" required>
</div>

<button type="submit" name="reserve" class="btn btn-primary">
    <?php echo $isEdit ? 'Update Reservation' : 'Submit Reservation'; ?>
</button>

</form>

</div>
</div>

</div>
</div>

</body>
</html>