<?php $search = $search ?? ''; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Client Reports - Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root { --primary: #880500; --primary-dark: #6b0400; }
    body { margin: 0; font-family: 'Inter', sans-serif; background: #f4f6fa; color: #333; }
    .header { background: #000; padding: 12px 30px; border-bottom: 4px solid var(--primary); display: flex; align-items: center; }
    .header img { height: 60px; }
    .layout { display: flex; min-height: 100vh; }
    .admin-sidebar { width: 240px; background: #fff; padding: 25px 20px; box-shadow: 2px 0 15px rgba(0,0,0,0.1); position: sticky; top: 0; height: 100vh; }
    .admin-sidebar h3 { margin: 0 0 30px; font-size: 21px; color: #333; }
    .admin-sidebar a { display: block; padding: 13px 16px; margin-bottom: 8px; background: #f8f8f8; color: #000; text-decoration: none; border-radius: 8px; font-weight: 500; transition: all 0.2s; }
    .admin-sidebar a:hover, .admin-sidebar a.active { background: var(--primary); color: white; transform: translateX(4px); }
    .content { flex: 1; padding: 35px; }
    .content h1 { color: var(--primary); margin: 0 0 8px; font-size: 30px; font-weight:700; }
    .page-desc { color:#666; margin-bottom:30px; font-size:15px; }
    .card { background:#fff; border-radius:14px; box-shadow:0 8px 30px rgba(0,0,0,0.08); overflow:hidden; }
    .card-header { padding:24px 30px; background:#f9f9f9; border-bottom:1px solid #eee; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; }
    .search-box { display:flex; gap:12px; max-width:420px; flex:1; }
    .search-input { padding:12px 18px; border:1px solid #ddd; border-radius:10px; font-size:15px; flex:1; }
    .search-input:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(136,5,0,0.1); }
    table { width:100%; border-collapse:collapse; }
    th { background:#fdf7f7; color:#444; font-weight:600; text-align:left; padding:18px 24px; font-size:13px; text-transform:uppercase; letter-spacing:0.8px; border-bottom:2px solid #eee; }
    td { padding:20px 24px; border-bottom:1px solid #f0f0f0; vertical-align:middle; }
    tr:hover { background:#fffafa; }
    .client-name { font-weight:600; font-size:15px; }
    .client-email { color:#666; font-size:14px; margin-top:4px; }

    .actions { display:flex; gap:10px; flex-wrap:wrap; justify-content:center; }
    .btn { padding:9px 16px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; transition:all 0.2s; }
    .btn-view { background:#880500; color:white; }
    .btn-view:hover { background:#c8e6c9; }

    .pending-badge {
        background: #880500;
        color: #fff;
        padding: 10px 18px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        display: inline-block;
        animation: pulse 1.3s infinite ease-in-out;
    }

    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(46,125,50,0.6); }
        50% { transform: scale(1.05); box-shadow: 0 0 10px 4px rgba(46,125,50,0.3); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(46,125,50,0.6); }
    }

    .no-results { text-align:center; padding:80px 20px; color:#999; font-size:16px; }
</style>
</head>
<body>

<div class="header">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo">
</div>

<div class="layout">

    <div class="admin-sidebar">
        <h3>Admin Panel</h3>
       
        <a href="<?= base_url('admin/dashboard'); ?>" >Admin Dashboard</a>
        <a href="<?= base_url('admin/users'); ?>" class="active" >View All Clients</a> 
        <a href="<?= base_url('admin/CreateClients'); ?>">Create Client</a>
        <a href="<?= base_url('admin/view-profile'); ?>">View Client Details</a>
        <a href="<?= base_url('admin/upload-report'); ?>">Upload Client Report</a>
        <a href="<?= base_url('admin/contact-user'); ?>">Contact Client</a>
        <a href="<?= base_url('admin/logout'); ?>">Logout</a>
    </div>

    <div class="content">
        <h1>All Client Reports</h1>
        <p class="page-desc">View client details and download their assessment reports.</p>

        <div class="card">
            <div class="card-header">
                <div class="search-box">
                    <input type="text" id="searchInput" value="<?= esc($search) ?>" placeholder="Search by name..." class="search-input">
                </div>
            </div>

            <div id="resultsContainer">
                <table>
                    <thead>
                        <tr>
                            <th>Sl. No</th>
                            <th>Client</th>
                            <th>Email</th>
                            <th style="text-align:center;">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="clientsTableBody">
                    <?php $i = 1; if (!empty($clients)): ?>
                        <?php foreach ($clients as $client): ?>

                            <?php
                                $reports = $client['reports'] ?? [];
                                $hasReport = false;
                                foreach ($reports as $r) {
                                    $filePath = FCPATH . 'uploads/reports/' . trim($r['report_file']);
                                    if (!empty($r['report_file']) && is_file($filePath)) {
                                        $hasReport = true;
                                        break;
                                    }
                                }

                                $clientId = $client['id'] ?? '';
                                $reportFolder = FCPATH . "uploads/reports/";
                                $reportFile = '';
                                $files = glob($reportFolder . $clientId . '_*.pdf');
                                if (!empty($files)) {
                                    $reportFile = base_url('uploads/reports/' . basename($files[0]));
                                }
                            ?>

                            <tr>
                                <td><?= $i++ ?></td>

                                <td>
                                    <div class="client-name"><?= esc($client['full_name'] ?? 'N/A') ?></div>
                                    <div class="client-email"><?= esc($client['email'] ?? '') ?></div>
                                </td>

                                <td><?= esc($client['email'] ?? 'N/A') ?></td>

                                <td class="actions">
                                    <?php if ($reportFile): ?>
                                        <a href="<?= $reportFile ?>" target="_blank" class="btn btn-view">Download</a>
                                    <?php else: ?>
                                        <span class="pending-badge">Report Pending</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="no-results">No clients found</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
// Live search on table
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#clientsTableBody tr');
    let visibleCount = 0;

    rows.forEach(row => {
        let name = row.querySelector('.client-name').textContent.toLowerCase();
        let email = row.querySelector('.client-email').textContent.toLowerCase();

        if (name.includes(filter) || email.includes(filter)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    let noResultsRow = document.querySelector('.no-results');
    if (noResultsRow) {
        noResultsRow.style.display = visibleCount === 0 ? 'table-cell' : 'none';
    }
});
</script>

</body>
</html>
