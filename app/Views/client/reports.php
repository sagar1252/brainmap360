<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reports</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background: #f4f6fa; }
        .header { background: #000; padding: 15px 30px; border-bottom: 4px solid #880500; }
        .header img { height: 55px; }
        .layout { display: flex; }

        /* Sidebar */
        .sidebar {
            width: 240px; 
            background: #fff; 
            padding: 20px; 
            height: 100vh; 
            box-shadow: 2px 0 10px rgba(0,0,0,0.1); 
            position: sticky; 
            top: 0;
        }
        .sidebar h3 { margin-bottom: 25px; font-size: 20px; color: #333; }
        .sidebar a {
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
        .sidebar a:hover,
        .sidebar a.active { background: #880500; color: #fff; }

        /* Content */
        .content { flex: 1; padding: 30px; }

        table {
            width: 100%; 
            background: #fff; 
            border-collapse: collapse;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px; 
            border-bottom: 1px solid #eee; 
            text-align: left;
        }
        th { background: #880500; color: #fff; }
        a.btn {
            background: #880500; 
            padding: 8px 15px; 
            border-radius: 6px; 
            color: #fff; 
            text-decoration: none;
            margin-right: 5px;
        }
        a.btn:hover { opacity: 0.9; }
    </style>
</head>
<body>

<div class="header">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo">
</div>

<div class="layout">
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Dashboard Menu</h3>
        <a href="<?= base_url('client/dashboard'); ?>">Dashboard</a>
        <a href="<?= base_url('client/reports'); ?>" class="active">My Reports</a>
        <a href="<?= base_url('client/profile'); ?>">My Profile</a>
        <a href="<?= base_url('client/settings'); ?>">Settings</a>
        <a href="<?= base_url('client/logout'); ?>">Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h1>My Reports</h1>

        <table>
            <thead>
                <tr>
                    <th>Report Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reports)): ?>
                    <?php foreach ($reports as $report): ?>
                        <tr>
                            <td><?= $report['report_file']; ?></td>
                            <td>
                                <a class="btn" href="<?= base_url('uploads/reports/' . $report['report_file']); ?>" target="_blank">View</a>
                                <a class="btn" download href="<?= base_url('uploads/reports/' . $report['report_file']); ?>">Download</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">No reports available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
