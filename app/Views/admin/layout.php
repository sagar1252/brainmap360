<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel' ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* your full CSS from dashboard */
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">
        <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo">
    </div>

    <div class="layout">

        <!-- Sidebar -->
        <div class="admin-sidebar">
            <h3>Admin Panel</h3>

            <a href="<?= base_url('admin/dashboard'); ?>">Admin Dashboard</a>
            <a href="<?= base_url('admin/users'); ?>">View All Clients</a>
            <a href="<?= base_url('admin/reports'); ?>">Create Client</a>
            <a href="<?= base_url('admin/upload-report'); ?>">Upload Client Report</a>
            <a href="<?= base_url('admin/contact-user'); ?>">Contact Client</a>
            <a href="<?= base_url('admin/settings'); ?>">Email Settings</a>
            <a href="<?= base_url('admin/change-password'); ?>">Change Password</a>
            <a href="<?= base_url('admin/logout'); ?>">Logout</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="content">
            <?= $this->renderSection('content'); ?>
        </div>

    </div>
</body>
</html>
