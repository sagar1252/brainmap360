<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f4f6fa;
        }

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

        .layout {
            display: flex;
            min-height: 100vh;
        }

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

        .admin-sidebar a.active,
        .admin-sidebar a:hover {
            background: #880500;
            color: #fff;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        .content h1 {
            color: #880500;
            font-size: 28px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            margin-top: 20px;
            max-width: 500px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #880500;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #660400;
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .alert-success {
            background: #c8f7c5;
            color: #2e7d32;
        }

        .alert-error {
            background: #ffcdd2;
            color: #b71c1c;
        }
    </style>
</head>

<body>

<div class="header">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png">
</div>

<div class="layout">

    <div class="admin-sidebar">
        <h3>Admin Panel</h3>

        <a href="<?= base_url('admin/dashboard'); ?>">Admin Dashboard</a>
        <a href="<?= base_url('admin/users'); ?>">View All Clients</a>
        <a href="<?= base_url('admin/reports'); ?>">Create Client</a>
         <a href="<?= base_url('admin/all-clients'); ?>">View Client Details</a>
        <a href="<?= base_url('admin/upload-report'); ?>">Upload Client Report</a>
        <a href="<?= base_url('admin/contact-user'); ?>">Contact Client</a>
        <a href="<?= base_url('admin/settings'); ?>">Email Settings</a>
        <a href="<?= base_url('admin/change-password'); ?>" class="active">Change Password</a>
        <a href="<?= base_url('admin/logout'); ?>">Logout</a>
    </div>

    <div class="content">
        <h1>Change Password</h1>

        <div class="card">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error"><?= session()->getFlashdata('error'); ?></div>
            <?php endif; ?>

            <form action="<?= base_url('admin/change-password/save'); ?>" method="post">

                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>

                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                </div>

                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required>
                </div>

                <button type="submit">Update Password</button>

            </form>
        </div>

    </div>

</div>

</body>
</html>
