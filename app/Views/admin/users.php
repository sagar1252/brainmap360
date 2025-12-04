<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Client Reports</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body { margin: 0; font-family: 'Inter', sans-serif; background: #f4f6fa; }
.header { background: #000; padding: 12px 30px; border-bottom: 3px solid #880500; display: flex; align-items: center; }
.header img { height: 60px; }
.layout { display: flex; min-height: 100vh; }
.admin-sidebar { width: 240px; background: #fff; padding: 20px; height: 100vh; box-shadow: 2px 0 10px rgba(0,0,0,0.1); position: sticky; top: 0; }
.admin-sidebar h3 { margin-bottom: 25px; font-size: 20px; color: #333; }
.admin-sidebar a { display: block; padding: 12px 15px; margin-bottom: 10px; background: #f1f1f1; text-decoration: none; color: #000; border-radius: 6px; font-weight: 500; transition: .2s; }
.admin-sidebar a:hover, .admin-sidebar a.active { background: #880500; color: #fff; }
.content { flex: 1; padding: 30px; }
.content h1 { color: #880500; font-size: 28px; margin-bottom: 20px; }
.card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.07); margin-top: 20px; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
table th, table td { padding: 12px 15px; border: 1px solid #ddd; text-align: left; }
table th { background: #880500; color: #fff; }
.btn { padding: 6px 12px; background: #880500; color: #fff; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 14px; margin-right: 5px; }
.btn:hover { background: #a11515; }
.actions a { margin-right: 8px; display: inline-block; margin-bottom: 4px; }
</style>
</head>
<body>

<div class="header">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo">
</div>

<div class="layout">
    <div class="admin-sidebar">
        <h3>Admin Panel</h3>
      

 

 <a href="<?= base_url('admin/dashboard'); ?>" class="active">Admin Dashboard</a>
         <a href="<?= base_url('admin/all-client-reports'); ?>" class="active">All Client Reports</a>

    
       <a href="<?= base_url('admin/CreateClients'); ?>">Create Client</a>
             <a href="<?= base_url('admin/view-profile'); ?>">View Client Details</a>
    <a href="<?= base_url('admin/upload-report'); ?>">Upload Client Report</a>
    <a href="<?= base_url('admin/contact-user'); ?>">Contact Client</a>
   
    <a href="<?= base_url('admin/logout'); ?>">Logout</a>

        
    </div>

    <div class="content">
        <h1>All Client Reports</h1>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Reports</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($clients) && is_array($clients)): ?>
                        <?php foreach($clients as $client): ?>
                            <tr>
                                <td><?= $client['id']; ?></td>
                                <td><?= $client['full_name']; ?></td>
                                <td><?= $client['email']; ?></td>
                                <td><?= $client['phone']; ?></td>
                                <td>
                                    <?php if(!empty($client['reports'])): ?>
                                        <?php foreach($client['reports'] as $report): ?>
                                            <a class="btn" target="_blank" href="<?= base_url('admin/all-client-reports/view/'.$report['id']); ?>">View</a>
                                            <a class="btn" href="<?= base_url('admin/all-client-reports/download/'.$report['id']); ?>">Download</a>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        No reports
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No clients found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
