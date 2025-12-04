<?php
$client = $client ?? [];
$reports = $client['reports'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Details - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background:#f4f6fa; margin:0; }
        .header { background:#000; padding:12px 30px; border-bottom:4px solid #880500; color:#fff; display:flex; align-items:center; }
        .header img { height:60px; }
        .layout { display:flex; min-height:100vh; }
        .content { flex:1; padding:35px; }
        .card { background:#fff; border-radius:14px; box-shadow:0 8px 30px rgba(0,0,0,0.08); overflow:hidden; margin-top:20px; }
        table { width:100%; border-collapse:collapse; }
        th { background:#fdf7f7; padding:18px 24px; text-align:left; border-bottom:2px solid #eee; }
        td { padding:20px 24px; border-bottom:1px solid #f0f0f0; }
        .btn-download { background:#880500; color:#fff; padding:9px 16px; border-radius:8px; text-decoration:none; display:inline-block; margin-top:10px; }
        .btn-download:hover { background:#6b0400; }
    </style>
</head>
<body>
<div class="header">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo">
</div>
<div class="layout">
    <div class="content">
        <h1><?= esc($client['full_name'] ?? 'N/A') ?></h1>
        <p>Email: <?= esc($client['email'] ?? '') ?></p>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Report File</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reports)): ?>
                        <?php foreach ($reports as $r): ?>
                            <tr>
                                <td><?= esc($r['report_file'] ?? 'N/A') ?></td>
                                <td>
                                    <?php if (!empty($r['report_file'])): ?>
                                        Completed
                                    <?php else: ?>
                                        Pending
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($r['report_file'])): ?>
                                        <a href="<?= base_url('public/uploads/reports/' . $r['report_file']) ?>" class="btn-download" target="_blank">View / Download</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">No reports found for this client.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
