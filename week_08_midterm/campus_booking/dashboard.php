<?php
require_once 'db.php';

$message = '';
$message_type = '';

// =========================
// CREATE
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    $action = $_POST['action'];

    try {

        // CREATE
        if ($action === 'create') {

            $resource_code = trim($_POST['resource_code'] ?? '');
            $resource_name = trim($_POST['resource_name'] ?? '');
            $resource_type = trim($_POST['resource_type'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $capacity = trim($_POST['capacity'] ?? '');
            $hourly_rate = trim($_POST['hourly_rate'] ?? '');
            $status = trim($_POST['status'] ?? '');

            if (
                $resource_code === '' ||
                $resource_name === '' ||
                $resource_type === '' ||
                $location === '' ||
                $capacity === '' ||
                $hourly_rate === '' ||
                $status === ''
            ) {
                throw new Exception('Please fill in all required fields.');
            }

            if (!is_numeric($capacity) || $capacity <= 0) {
                throw new Exception('Capacity must be a positive number.');
            }

            if (!is_numeric($hourly_rate) || $hourly_rate < 0) {
                throw new Exception('Hourly rate must be a valid number.');
            }

            // Check duplicate code
            $check = $pdo->prepare(
                "SELECT id FROM resources WHERE resource_code = ?"
            );
            $check->execute([$resource_code]);

            if ($check->fetch()) {
                throw new Exception('Resource code already exists.');
            }

            $stmt = $pdo->prepare("
                INSERT INTO resources
                (resource_code, resource_name, resource_type, location, capacity, hourly_rate, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $resource_code,
                $resource_name,
                $resource_type,
                $location,
                $capacity,
                $hourly_rate,
                $status
            ]);

            $message = 'Resource created successfully.';
            $message_type = 'success';
        }

        // UPDATE
        elseif ($action === 'update') {

            $id = intval($_POST['id'] ?? 0);
            $resource_code = trim($_POST['resource_code'] ?? '');
            $resource_name = trim($_POST['resource_name'] ?? '');
            $resource_type = trim($_POST['resource_type'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $capacity = trim($_POST['capacity'] ?? '');
            $hourly_rate = trim($_POST['hourly_rate'] ?? '');
            $status = trim($_POST['status'] ?? '');

            if ($id <= 0) {
                throw new Exception('Invalid resource ID.');
            }

            if (
                $resource_code === '' ||
                $resource_name === '' ||
                $resource_type === '' ||
                $location === '' ||
                $capacity === '' ||
                $hourly_rate === '' ||
                $status === ''
            ) {
                throw new Exception('Please fill in all required fields.');
            }

            if (!is_numeric($capacity) || $capacity <= 0) {
                throw new Exception('Capacity must be a positive number.');
            }

            if (!is_numeric($hourly_rate) || $hourly_rate < 0) {
                throw new Exception('Hourly rate must be a valid number.');
            }

            // Check duplicate code except current record
            $check = $pdo->prepare("
                SELECT id
                FROM resources
                WHERE resource_code = ?
                AND id != ?
            ");

            $check->execute([
                $resource_code,
                $id
            ]);

            if ($check->fetch()) {
                throw new Exception('Resource code already exists.');
            }

            $stmt = $pdo->prepare("
                UPDATE resources
                SET
                    resource_code = ?,
                    resource_name = ?,
                    resource_type = ?,
                    location = ?,
                    capacity = ?,
                    hourly_rate = ?,
                    status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $resource_code,
                $resource_name,
                $resource_type,
                $location,
                $capacity,
                $hourly_rate,
                $status,
                $id
            ]);

            $message = 'Resource updated successfully.';
            $message_type = 'success';
        }

        // DELETE
        elseif ($action === 'delete') {

            $id = intval($_POST['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception('Invalid resource ID.');
            }

            $stmt = $pdo->prepare("
                DELETE FROM resources
                WHERE id = ?
            ");

            $stmt->execute([$id]);

            $message = 'Resource deleted successfully.';
            $message_type = 'success';
        }

    } catch (PDOException $e) {

        // Foreign key error
        if ($e->getCode() === '23000') {
            $message = 'Cannot delete this resource because it is being used by a booking.';
        } else {
            $message = 'Database error. Please try again.';
        }

        $message_type = 'error';

    } catch (Exception $e) {

        $message = $e->getMessage();
        $message_type = 'error';
    }
}


// =========================
// READ
// =========================

try {

    $stmt = $pdo->query("
        SELECT *
        FROM resources
        ORDER BY id DESC
    ");

    $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Statistics
    $total_resources = count($resources);

    $available_count = 0;
    $maintenance_count = 0;
    $inactive_count = 0;

    foreach ($resources as $resource) {

        if ($resource['status'] === 'Available') {
            $available_count++;
        }

        if ($resource['status'] === 'Maintenance') {
            $maintenance_count++;
        }

        if ($resource['status'] === 'Inactive') {
            $inactive_count++;
        }
    }

} catch (PDOException $e) {

    $resources = [];
    $total_resources = 0;
    $available_count = 0;
    $maintenance_count = 0;
    $inactive_count = 0;

    $message = 'Unable to load resources.';
    $message_type = 'error';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Campus Booking | Resource Management</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --navy: #172554;
            --blue: #2563eb;
            --blue-light: #eff6ff;
            --indigo: #4f46e5;

            --green: #059669;
            --green-bg: #ecfdf5;

            --orange: #d97706;
            --orange-bg: #fffbeb;

            --red: #dc2626;
            --red-bg: #fef2f2;

            --text: #172033;
            --muted: #64748b;

            --border: #e2e8f0;
            --background: #f5f7fb;
            --white: #ffffff;

            --shadow:
                0 10px 30px rgba(15, 23, 42, 0.07);
        }

        body {
            font-family:
                Inter,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                Arial,
                sans-serif;

            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        button,
        input,
        select {
            font-family: inherit;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            width: 250px;

            background:
                linear-gradient(
                    180deg,
                    #172554 0%,
                    #1e3a8a 100%
                );

            color: white;

            padding: 28px 18px;

            z-index: 20;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 0 12px;
            margin-bottom: 40px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: rgba(255,255,255,0.14);

            font-size: 21px;
            font-weight: 800;
        }

        .brand-title {
            font-size: 17px;
            font-weight: 750;
            letter-spacing: -0.3px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: rgba(255,255,255,0.6);
            margin-top: 2px;
        }

        .menu-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;

            color: rgba(255,255,255,0.45);

            padding: 0 12px;
            margin-bottom: 10px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 12px;

            margin-bottom: 5px;

            color: rgba(255,255,255,0.75);

            border-radius: 10px;

            font-size: 14px;
            font-weight: 600;

            transition: 0.2s;
        }

        .menu-item.active {
            color: white;
            background: rgba(255,255,255,0.14);
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            position: absolute;
            left: 18px;
            right: 18px;
            bottom: 24px;

            padding: 16px;

            border-radius: 14px;

            background: rgba(255,255,255,0.08);
        }

        .sidebar-bottom-title {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .sidebar-bottom-text {
            font-size: 11px;
            line-height: 1.5;
            color: rgba(255,255,255,0.55);
        }

        /* =========================
           MAIN
        ========================= */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 72px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 38px;

            background: white;

            border-bottom: 1px solid var(--border);
        }

        .breadcrumb {
            font-size: 13px;
            color: var(--muted);
        }

        .breadcrumb strong {
            color: var(--text);
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-avatar {
            width: 36px;
            height: 36px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #dbeafe;
            color: var(--blue);

            font-weight: 800;
            font-size: 13px;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
        }

        .profile-info span {
            font-size: 10px;
            color: var(--muted);
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            max-width: 1500px;
            margin: auto;
            padding: 34px 38px 60px;
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;

            background:
                linear-gradient(
                    120deg,
                    #172554,
                    #1d4ed8
                );

            border-radius: 20px;

            padding: 32px 34px;

            color: white;

            margin-bottom: 26px;

            box-shadow: 0 18px 45px rgba(30, 64, 175, 0.18);
        }

        .hero::after {
            content: "";

            position: absolute;

            width: 240px;
            height: 240px;

            right: -60px;
            top: -100px;

            border-radius: 50%;

            background: rgba(255,255,255,0.07);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            padding: 5px 10px;

            border-radius: 20px;

            background: rgba(255,255,255,0.12);

            font-size: 10px;
            font-weight: 700;

            text-transform: uppercase;
            letter-spacing: 1px;

            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 28px;
            letter-spacing: -0.8px;
            margin-bottom: 7px;
        }

        .hero p {
            color: rgba(255,255,255,0.72);
            font-size: 13px;
            max-width: 600px;
            line-height: 1.6;
        }

        /* =========================
           STATS
        ========================= */

        .stats {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 16px;

            margin-bottom: 26px;
        }

        .stat-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 15px;

            padding: 20px;

            box-shadow: var(--shadow);

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;

            margin-bottom: 7px;
        }

        .stat-number {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 18px;
        }

        .icon-blue {
            background: var(--blue-light);
            color: var(--blue);
        }

        .icon-green {
            background: var(--green-bg);
            color: var(--green);
        }

        .icon-orange {
            background: var(--orange-bg);
            color: var(--orange);
        }

        .icon-red {
            background: var(--red-bg);
            color: var(--red);
        }

        /* =========================
           GRID
        ========================= */

        .dashboard-grid {
            display: grid;

            grid-template-columns:
                330px
                minmax(0, 1fr);

            gap: 22px;

            align-items: start;
        }

        .card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 16px;

            box-shadow: var(--shadow);

            overflow: hidden;
        }

        .card-header {
            padding: 20px 21px;

            border-bottom: 1px solid var(--border);
        }

        .card-title {
            font-size: 15px;
            font-weight: 750;
        }

        .card-description {
            margin-top: 4px;

            color: var(--muted);

            font-size: 11px;
            line-height: 1.5;
        }

        .card-body {
            padding: 21px;
        }

        /* =========================
           FORM
        ========================= */

        .form-group {
            margin-bottom: 15px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        label {
            display: block;

            font-size: 11px;
            font-weight: 700;

            color: #334155;

            margin-bottom: 6px;
        }

        .required {
            color: var(--red);
        }

        input,
        select {
            width: 100%;

            border: 1px solid #dbe1ea;

            border-radius: 9px;

            padding: 10px 11px;

            font-size: 12px;

            color: var(--text);

            background: #fbfcfe;

            outline: none;

            transition: 0.2s;
        }

        input:focus,
        select:focus {
            border-color: #93c5fd;

            background: white;

            box-shadow:
                0 0 0 3px
                rgba(37,99,235,0.08);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .btn {
            border: 0;
            border-radius: 9px;

            padding: 10px 14px;

            font-size: 12px;
            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;
        }

        .btn-primary {
            width: 100%;

            background: var(--blue);
            color: white;

            margin-top: 18px;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;

            margin-top: 8px;

            width: 100%;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .edit-mode {
            border: 2px solid #93c5fd;
        }

        /* =========================
           TABLE HEADER
        ========================= */

        .resource-header {
            padding: 19px 21px;

            border-bottom: 1px solid var(--border);

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 15px;
        }

        .search-box {
            position: relative;
            width: 220px;
        }

        .search-box input {
            padding-left: 34px;
        }

        .search-icon {
            position: absolute;

            left: 11px;
            top: 50%;

            transform: translateY(-50%);

            color: #94a3b8;

            font-size: 13px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;

            border-collapse: collapse;

            min-width: 850px;
        }

        th {
            text-align: left;

            padding: 12px 15px;

            background: #f8fafc;

            color: #64748b;

            font-size: 10px;

            text-transform: uppercase;

            letter-spacing: 0.6px;

            font-weight: 750;

            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 14px 15px;

            border-bottom: 1px solid #eef2f7;

            font-size: 12px;

            vertical-align: middle;
        }

        tbody tr {
            transition: 0.15s;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        .code {
            display: inline-block;

            padding: 5px 8px;

            border-radius: 6px;

            background: #eff6ff;

            color: #2563eb;

            font-size: 10px;

            font-weight: 800;
        }

        .resource-name {
            font-weight: 700;
            color: #1e293b;
        }

        .resource-type {
            font-size: 10px;
            color: #94a3b8;

            margin-top: 3px;
        }

        .location {
            color: #475569;
        }

        .capacity {
            font-weight: 700;
        }

        .rate {
            font-weight: 750;
            color: #1e293b;
        }

        /* =========================
           STATUS
        ========================= */

        .status {
            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 5px 8px;

            border-radius: 20px;

            font-size: 10px;

            font-weight: 750;
        }

        .status::before {
            content: "";

            width: 5px;
            height: 5px;

            border-radius: 50%;

            background: currentColor;
        }

        .status-available {
            color: #059669;
            background: #ecfdf5;
        }

        .status-maintenance {
            color: #d97706;
            background: #fffbeb;
        }

        .status-inactive {
            color: #64748b;
            background: #f1f5f9;
        }

        /* =========================
           ACTIONS
        ========================= */

        .actions {
            display: flex;
            gap: 6px;
        }

        .action-btn {
            border: 0;

            border-radius: 7px;

            padding: 7px 9px;

            font-size: 10px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;
        }

        .edit-btn {
            color: #2563eb;
            background: #eff6ff;
        }

        .edit-btn:hover {
            background: #dbeafe;
        }

        .delete-btn {
            color: #dc2626;
            background: #fef2f2;
        }

        .delete-btn:hover {
            background: #fee2e2;
        }

        /* =========================
           ALERT
        ========================= */

        .alert {
            margin-bottom: 20px;

            padding: 12px 15px;

            border-radius: 10px;

            font-size: 12px;

            font-weight: 600;

            display: flex;
            align-items: center;

            gap: 9px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        /* =========================
           EMPTY STATE
        ========================= */

        .empty {
            text-align: center;

            padding: 55px 20px;

            color: var(--muted);
        }

        .empty-icon {
            width: 48px;
            height: 48px;

            margin: 0 auto 12px;

            border-radius: 50%;

            background: #f1f5f9;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 20px;
        }

        .empty strong {
            display: block;

            color: #334155;

            font-size: 13px;

            margin-bottom: 5px;
        }

        .empty span {
            font-size: 11px;
        }

        /* =========================
           FOOTER
        ========================= */

        .footer {
            text-align: center;

            color: #94a3b8;

            font-size: 10px;

            margin-top: 28px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1100px) {

            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns:
                    repeat(2, 1fr);
            }
        }

        @media (max-width: 750px) {

            .sidebar {
                position: relative;

                width: 100%;
                height: auto;

                padding: 16px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .menu-label,
            .sidebar-bottom {
                display: none;
            }

            .menu-item {
                display: inline-flex;
                margin-right: 5px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 22px 15px 40px;
            }

            .hero {
                padding: 25px;
            }

            .hero h1 {
                font-size: 23px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            .resource-header {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                width: 100%;
            }

            .profile-info {
                display: none;
            }
        }

        @media (max-width: 480px) {

            .stats {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .hero {
                border-radius: 14px;
            }
        }

    </style>

</head>

<body>


<!-- =========================
     SIDEBAR
========================= -->

<aside class="sidebar">

    <div class="brand">

        <div class="brand-logo">
            CB
        </div>

        <div>
            <div class="brand-title">
                Campus Booking
            </div>

            <div class="brand-subtitle">
                Resource Management
            </div>
        </div>

    </div>


    <div class="menu-label">
        Management
    </div>


    <div class="menu-item active">

        <span class="menu-icon">▦</span>

        <span>Resources</span>

    </div>


    <div class="menu-item">

        <span class="menu-icon">◷</span>

        <span>Bookings</span>

    </div>


    <div class="menu-item">

        <span class="menu-icon">⌁</span>

        <span>Reports</span>

    </div>


    <div class="sidebar-bottom">

        <div class="sidebar-bottom-title">
            Campus Services
        </div>

        <div class="sidebar-bottom-text">
            Manage rooms, facilities and other
            campus resources efficiently.
        </div>

    </div>

</aside>


<!-- =========================
     MAIN
========================= -->

<main class="main">


    <!-- TOPBAR -->

    <header class="topbar">

        <div class="breadcrumb">

            Campus Services
            <span> / </span>
            <strong>Resources</strong>

        </div>


        <div class="profile">

            <div class="profile-avatar">
                AD
            </div>

            <div class="profile-info">

                <strong>Administrator</strong>

                <span>Resource Manager</span>

            </div>

        </div>

    </header>


    <!-- CONTENT -->

    <section class="content">


        <!-- HERO -->

        <div class="hero">

            <div class="hero-content">

                <div class="hero-tag">
                    ● Campus Management
                </div>

                <h1>
                    Resource Management
                </h1>

                <p>
                    Manage campus rooms, facilities and
                    services from one central dashboard.
                    Create, update and monitor resources
                    easily.
                </p>

            </div>

        </div>


        <!-- ALERT -->

        <?php if ($message !== ''): ?>

            <div
                class="alert
                <?php echo $message_type === 'success'
                    ? 'alert-success'
                    : 'alert-error'; ?>"
            >

                <?php if ($message_type === 'success'): ?>

                    ✓

                <?php else: ?>

                    !

                <?php endif; ?>

                <span>
                    <?php echo htmlspecialchars($message); ?>
                </span>

            </div>

        <?php endif; ?>


        <!-- STATISTICS -->

        <div class="stats">


            <div class="stat-card">

                <div>

                    <div class="stat-label">
                        TOTAL RESOURCES
                    </div>

                    <div class="stat-number">
                        <?php echo $total_resources; ?>
                    </div>

                </div>

                <div class="stat-icon icon-blue">
                    ▦
                </div>

            </div>


            <div class="stat-card">

                <div>

                    <div class="stat-label">
                        AVAILABLE
                    </div>

                    <div class="stat-number">
                        <?php echo $available_count; ?>
                    </div>

                </div>

                <div class="stat-icon icon-green">
                    ✓
                </div>

            </div>


            <div class="stat-card">

                <div>

                    <div class="stat-label">
                        MAINTENANCE
                    </div>

                    <div class="stat-number">
                        <?php echo $maintenance_count; ?>
                    </div>

                </div>

                <div class="stat-icon icon-orange">
                    ⚙
                </div>

            </div>


            <div class="stat-card">

                <div>

                    <div class="stat-label">
                        INACTIVE
                    </div>

                    <div class="stat-number">
                        <?php echo $inactive_count; ?>
                    </div>

                </div>

                <div class="stat-icon icon-red">
                    ×
                </div>

            </div>


        </div>


        <!-- MAIN GRID -->

        <div class="dashboard-grid">


            <!-- =========================
                 CREATE / EDIT FORM
            ========================= -->

            <div
                class="card"
                id="formCard"
            >

                <div class="card-header">

                    <div class="card-title" id="formTitle">
                        Add New Resource
                    </div>

                    <div class="card-description">
                        Enter the information below
                        to create a campus resource.
                    </div>

                </div>


                <div class="card-body">


                    <form
                        method="POST"
                        id="resourceForm"
                    >


                        <input
                            type="hidden"
                            name="action"
                            id="formAction"
                            value="create"
                        >


                        <input
                            type="hidden"
                            name="id"
                            id="resourceId"
                            value=""
                        >


                        <!-- CODE -->

                        <div class="form-group">

                            <label>
                                Resource Code
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="resource_code"
                                id="resourceCode"
                                placeholder="e.g. RM-101"
                                required
                            >

                        </div>


                        <!-- NAME -->

                        <div class="form-group">

                            <label>
                                Resource Name
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="resource_name"
                                id="resourceName"
                                placeholder="e.g. Computer Lab A"
                                required
                            >

                        </div>


                        <!-- TYPE -->

                        <div class="form-group">

                            <label>
                                Resource Type
                                <span class="required">*</span>
                            </label>

                            <select
                                name="resource_type"
                                id="resourceType"
                                required
                            >

                                <option value="">
                                    Select type
                                </option>

                                <option value="Classroom">
                                    Classroom
                                </option>

                                <option value="Laboratory">
                                    Laboratory
                                </option>

                                <option value="Meeting Room">
                                    Meeting Room
                                </option>

                                <option value="Auditorium">
                                    Auditorium
                                </option>

                                <option value="Sports Facility">
                                    Sports Facility
                                </option>

                            </select>

                        </div>


                        <!-- LOCATION -->

                        <div class="form-group">

                            <label>
                                Location
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="location"
                                id="resourceLocation"
                                placeholder="e.g. Building A, Floor 1"
                                required
                            >

                        </div>


                        <!-- CAPACITY + RATE -->

                        <div class="form-row">


                            <div class="form-group">

                                <label>
                                    Capacity
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="capacity"
                                    id="resourceCapacity"
                                    min="1"
                                    placeholder="50"
                                    required
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Hourly Rate
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="hourly_rate"
                                    id="resourceRate"
                                    min="0"
                                    step="0.01"
                                    placeholder="100000"
                                    required
                                >

                            </div>


                        </div>


                        <!-- STATUS -->

                        <div class="form-group">

                            <label>
                                Status
                                <span class="required">*</span>
                            </label>

                            <select
                                name="status"
                                id="resourceStatus"
                                required
                            >

                                <option value="">
                                    Select status
                                </option>

                                <option value="Available">
                                    Available
                                </option>

                                <option value="Maintenance">
                                    Maintenance
                                </option>

                                <option value="Inactive">
                                    Inactive
                                </option>

                            </select>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary"
                            id="submitButton"
                        >
                            + Add Resource
                        </button>


                        <button
                            type="button"
                            class="btn btn-secondary"
                            id="cancelButton"
                            style="display:none;"
                            onclick="cancelEdit()"
                        >
                            Cancel Edit
                        </button>


                    </form>

                </div>

            </div>


            <!-- =========================
                 RESOURCE TABLE
            ========================= -->

            <div class="card">


                <div class="resource-header">


                    <div>

                        <div class="card-title">
                            Campus Resources
                        </div>

                        <div class="card-description">
                            All registered resources
                            in the system.
                        </div>

                    </div>


                    <div class="search-box">

                        <span class="search-icon">
                            ⌕
                        </span>

                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Search resources..."
                        >

                    </div>


                </div>


                <div class="table-wrapper">


                    <?php if (count($resources) > 0): ?>


                        <table>

                            <thead>

                                <tr>

                                    <th>
                                        Code
                                    </th>

                                    <th>
                                        Resource
                                    </th>

                                    <th>
                                        Location
                                    </th>

                                    <th>
                                        Capacity
                                    </th>

                                    <th>
                                        Rate / Hour
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th>
                                        Actions
                                    </th>

                                </tr>

                            </thead>


                            <tbody id="resourceTable">


                                <?php foreach ($resources as $resource): ?>


                                    <tr
                                        class="resource-row"
                                        data-search="<?php
                                            echo htmlspecialchars(
                                                strtolower(
                                                    $resource['resource_code']
                                                    . ' '
                                                    . $resource['resource_name']
                                                    . ' '
                                                    . $resource['resource_type']
                                                    . ' '
                                                    . $resource['location']
                                                )
                                            );
                                        ?>"
                                    >


                                        <!-- CODE -->

                                        <td>

                                            <span class="code">

                                                <?php
                                                echo htmlspecialchars(
                                                    $resource['resource_code']
                                                );
                                                ?>

                                            </span>

                                        </td>


                                        <!-- RESOURCE -->

                                        <td>

                                            <div class="resource-name">

                                                <?php
                                                echo htmlspecialchars(
                                                    $resource['resource_name']
                                                );
                                                ?>

                                            </div>

                                            <div class="resource-type">

                                                <?php
                                                echo htmlspecialchars(
                                                    $resource['resource_type']
                                                );
                                                ?>

                                            </div>

                                        </td>


                                        <!-- LOCATION -->

                                        <td>

                                            <span class="location">

                                                <?php
                                                echo htmlspecialchars(
                                                    $resource['location']
                                                );
                                                ?>

                                            </span>

                                        </td>


                                        <!-- CAPACITY -->

                                        <td>

                                            <span class="capacity">

                                                <?php
                                                echo htmlspecialchars(
                                                    $resource['capacity']
                                                );
                                                ?>

                                            </span>

                                            <span
                                                style="
                                                    color:#94a3b8;
                                                    font-size:10px;
                                                "
                                            >
                                                people
                                            </span>

                                        </td>


                                        <!-- RATE -->

                                        <td>

                                            <span class="rate">

                                                <?php
                                                echo number_format(
                                                    (float)$resource['hourly_rate'],
                                                    0
                                                );
                                                ?>

                                            </span>

                                            <span
                                                style="
                                                    color:#94a3b8;
                                                    font-size:10px;
                                                "
                                            >
                                                VND
                                            </span>

                                        </td>


                                        <!-- STATUS -->

                                        <td>

                                            <?php

                                            $statusClass =
                                                'status-inactive';

                                            if (
                                                $resource['status']
                                                === 'Available'
                                            ) {
                                                $statusClass =
                                                    'status-available';
                                            }

                                            elseif (
                                                $resource['status']
                                                === 'Maintenance'
                                            ) {
                                                $statusClass =
                                                    'status-maintenance';
                                            }

                                            ?>

                                            <span
                                                class="
                                                    status
                                                    <?php
                                                    echo $statusClass;
                                                    ?>
                                                "
                                            >

                                                <?php
                                                echo htmlspecialchars(
                                                    $resource['status']
                                                );
                                                ?>

                                            </span>

                                        </td>


                                        <!-- ACTIONS -->

                                        <td>

                                            <div class="actions">


                                                <button
                                                    type="button"
                                                    class="
                                                        action-btn
                                                        edit-btn
                                                    "
                                                    onclick='editResource(
                                                        <?php
                                                        echo json_encode(
                                                            $resource
                                                        );
                                                        ?>
                                                    )'
                                                >
                                                    Edit
                                                </button>


                                                <form
                                                    method="POST"
                                                    style="display:inline;"
                                                    onsubmit="
                                                        return confirm(
                                                            'Are you sure you want to delete this resource?'
                                                        );
                                                    "
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="action"
                                                        value="delete"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?php
                                                        echo (int)
                                                            $resource['id'];
                                                        ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="
                                                            action-btn
                                                            delete-btn
                                                        "
                                                    >
                                                        Delete
                                                    </button>

                                                </form>


                                            </div>

                                        </td>


                                    </tr>


                                <?php endforeach; ?>


                            </tbody>

                        </table>


                        <div
                            id="noSearchResults"
                            class="empty"
                            style="display:none;"
                        >

                            <div class="empty-icon">
                                ⌕
                            </div>

                            <strong>
                                No resources found
                            </strong>

                            <span>
                                Try another search keyword.
                            </span>

                        </div>


                    <?php else: ?>


                        <div class="empty">

                            <div class="empty-icon">
                                ▦
                            </div>

                            <strong>
                                No resources yet
                            </strong>

                            <span>
                                Create your first campus resource
                                using the form.
                            </span>

                        </div>


                    <?php endif; ?>


                </div>


            </div>


        </div>


        <div class="footer">

            Campus Booking System
            · Resource Management Dashboard

        </div>


    </section>


</main>


<script>

    // =========================
    // SEARCH
    // =========================

    const searchInput =
        document.getElementById('searchInput');

    const rows =
        document.querySelectorAll('.resource-row');

    const noSearchResults =
        document.getElementById('noSearchResults');


    if (searchInput) {

        searchInput.addEventListener('input', function () {

            const keyword =
                this.value
                    .toLowerCase()
                    .trim();

            let visibleCount = 0;


            rows.forEach(function (row) {

                const searchText =
                    row.dataset.search;

                if (searchText.includes(keyword)) {

                    row.style.display = '';

                    visibleCount++;

                } else {

                    row.style.display = 'none';

                }

            });


            if (noSearchResults) {

                if (
                    keyword !== ''
                    && visibleCount === 0
                ) {

                    noSearchResults.style.display =
                        'block';

                } else {

                    noSearchResults.style.display =
                        'none';

                }

            }

        });

    }


    // =========================
    // EDIT RESOURCE
    // =========================

    function editResource(resource) {

        document.getElementById('formAction').value =
            'update';

        document.getElementById('resourceId').value =
            resource.id;

        document.getElementById('resourceCode').value =
            resource.resource_code;

        document.getElementById('resourceName').value =
            resource.resource_name;

        document.getElementById('resourceType').value =
            resource.resource_type;

        document.getElementById('resourceLocation').value =
            resource.location;

        document.getElementById('resourceCapacity').value =
            resource.capacity;

        document.getElementById('resourceRate').value =
            resource.hourly_rate;

        document.getElementById('resourceStatus').value =
            resource.status;


        document.getElementById('formTitle').innerText =
            'Edit Resource';

        document.getElementById('submitButton').innerText =
            'Save Changes';

        document.getElementById('cancelButton').style.display =
            'block';

        document.getElementById('formCard').classList.add(
            'edit-mode'
        );


        // Scroll to form on mobile
        document.getElementById('formCard')
            .scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

    }


    // =========================
    // CANCEL EDIT
    // =========================

    function cancelEdit() {

        document.getElementById('formAction').value =
            'create';

        document.getElementById('resourceId').value =
            '';

        document.getElementById('resourceForm').reset();

        document.getElementById('formTitle').innerText =
            'Add New Resource';

        document.getElementById('submitButton').innerText =
            '+ Add Resource';

        document.getElementById('cancelButton').style.display =
            'none';

        document.getElementById('formCard').classList.remove(
            'edit-mode'
        );

    }

</script>


</body>
</html>