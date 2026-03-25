<?php
include '../config/db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') die("Login required");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reservation Calendar</title>

<!-- AdminLTE -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

<!-- FullCalendar -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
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
    .main-header .btn-danger {
        background: #e74c3c;
        border: none;
        font-weight: 500;
        font-size: 0.8rem;
        padding: 0.4rem 0.85rem;
    }
    .main-header .btn-danger:hover {
        background: #c0392b;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(231, 76, 60, 0.4);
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

    /* Calendar Container */
    #calendar {
        flex: 1;
        max-width: 100%;
        margin: 0;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.07);
        padding: 1rem;
        overflow: hidden;
    }

    /* FullCalendar Custom Styling */
    .fc {
        font-size: 0.85rem;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    .fc-toolbar-title {
        font-size: 1rem !important;
        font-weight: 600;
        color: #2c3e50;
    }
    .fc-toolbar {
        margin-bottom: 1rem !important;
    }
    .fc-toolbar-chunk {
        gap: 0.5rem !important;
    }
    .fc-button {
        font-size: 0.8rem !important;
        padding: 0.45rem 0.85rem !important;
        border-radius: 6px !important;
        border: none !important;
        background: #5499c7 !important;
        text-transform: capitalize;
        margin-left: 0.25rem !important;
        margin-right: 0.25rem !important;
    }
    .fc-button:hover {
        background: #4a8fb8 !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(84, 153, 199, 0.3);
    }
    .fc-button-active {
        background: #3d84a8 !important;
    }
    .fc-button-primary:not(:disabled).fc-button-active:focus,
    .fc-button-primary:not(:disabled):active:focus {
        box-shadow: 0 0 0 2px rgba(84, 153, 199, 0.3) !important;
    }
    .fc-col-header-cell {
        background: #f8f9fa;
        padding: 0.5rem !important;
        font-weight: 600;
        color: #495057;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .fc-daygrid-day {
        border-color: #e9ecef !important;
    }
    .fc-daygrid-day-number {
        font-size: 0.8rem;
        color: #2c3e50;
        padding: 0.4rem !important;
    }
    .fc-daygrid-event {
        border: none;
        border-radius: 4px;
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;
        margin: 1px 0;
    }
    .fc-event-title {
        font-weight: 600;
    }
    .fc-daygrid-event-dot {
        border: none;
        margin-right: 4px;
    }
    .fc-popover {
        border: none;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    .fc-popover-header {
        background: #f8f9fa;
        padding: 0.5rem 0.75rem;
        border-radius: 8px 8px 0 0;
    }
    .fc-popover-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: #2c3e50;
    }
    .fc-popover-body {
        font-size: 0.8rem;
        color: #495057;
    }

    /* Responsive */
    @media(max-width: 767px) {
        .content-wrapper h3 { font-size: 1rem; }
        .content-wrapper { padding: 0.75rem 1rem !important; }
        #calendar { padding: 0.5rem; }
        .fc-toolbar-title { font-size: 0.9rem !important; }
        .fc-button { font-size: 0.75rem !important; padding: 0.35rem 0.6rem !important; }
    }
</style>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

<!-- Navbar -->
<nav class="main-header navbar navbar-white navbar-light">
    <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
    <a href="../auth/logout.php" class="btn btn-danger ml-2">Logout</a>
</nav>

<!-- Content -->
<div class="content-wrapper p-3">
    <h3>Reservation Calendar</h3>
    <div id="calendar"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 650,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: '../user/load_events.php',
        eventDidMount: function(info) {
            // Add tooltip using title attribute
            info.el.setAttribute('title', info.event.extendedProps.description);
        },
        eventClick: function(info) {
            alert(
                "Activity: " + info.event.title +
                "\nTime: " + info.event.start.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) +
                " - " + info.event.end.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) +
                "\n" + info.event.extendedProps.description
            );
        }
    });

    calendar.render();
});
</script>

</body>
</html>