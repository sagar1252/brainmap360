<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f4f6fa;
        }

        /* Header */
        .header {
            background: #000;
            padding: 12px 30px;
            border-bottom: 3px solid #880500;
            display: flex;
            align-items: center;
        }

        .header img {
            height: 60px;
        }

        /* Layout wrapper */
        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-sidebar {
            width: 240px;
            background: #fff;
            padding: 20px;
            height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
        }

        .admin-sidebar h3 {
            margin-bottom: 25px;
            font-size: 20px;
            color: #333;
        }

        .admin-sidebar a {
            display: block;
            padding: 12px 15px;
            margin-bottom: 10px;
            background: #f1f1f1;
            text-decoration: none;
            color: #000;
            border-radius: 6px;
            font-weight: 500;
            transition: .2s;
        }

        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background: #880500;
            color: #fff;
        }

        /* Content */
        .content {
            flex: 1;
            padding: 30px;
        }

        .content h1 {
            color: #880500;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">
        <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo">
    </div>

    <div class="layout">

     <div class="admin-sidebar">
    <h3>Admin Panel</h3>

    <a href="<?= base_url('admin/dashboard'); ?>" class="active">Admin Dashboard</a>
    <a href="<?= base_url('admin/users'); ?>" >View All Clients</a> 
       <a href="<?= base_url('admin/CreateClients'); ?>">Create Client</a>
             <a href="<?= base_url('admin/view-profile'); ?>">View Client Details</a>
    <a href="<?= base_url('admin/upload-report'); ?>">Upload Client Report</a>
    <a href="<?= base_url('admin/contact-user'); ?>">Contact Client</a>
   
    <a href="<?= base_url('admin/logout'); ?>">Logout</a>
</div>

        <!-- MAIN CONTENT -->
        <div class="content">
            <h1>Welcome, <?= session()->get('full_name'); ?>!</h1>
            <p>You are successfully logged in as an Admin.</p>

            <div class="card">
                <h2>Overview</h2>
                <p>This dashboard allows you to manage clients, upload fingerprint reports, send communications, and update system settings.</p>
            </div>
        </div>

    </div>

</body>
</html>
