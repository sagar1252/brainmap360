<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Client</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Inter', sans-serif; background: #f4f6fa; margin: 0; }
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
form label { display: block; margin-bottom: 8px; font-weight: 500; }
form input, form select, form textarea { width: 100%; padding: 10px 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }
textarea { min-height: 150px; }
.btn { padding: 10px 20px; background: #880500; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
.btn:hover { background: #a11515; }
.alert { padding: 12px 15px; margin-bottom: 20px; border-radius: 6px; }
.alert-success { background: #d4edda; color: #155724; }
.alert-error { background: #f8d7da; color: #721c24; }
</style>
</head>
<body>

<div class="header">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo">
</div>

<div class="layout">

    <div class="admin-sidebar">
        <h3>Admin Panel</h3>




     <a href="<?= base_url('admin/dashboard'); ?>">Admin Dashboard</a>
    <a href="<?= base_url('admin/users'); ?>" >View All Clients</a> 
       <a href="<?= base_url('admin/CreateClients'); ?>">Create Client</a>
            <a href="<?= base_url('admin/view-profile'); ?>">View Client Details</a>
    <a href="<?= base_url('admin/upload-report'); ?>">Upload Client Report</a>
     <a href="<?= base_url('admin/contact-user'); ?>" class="active">Contact Client</a>
   
    <a href="<?= base_url('admin/logout'); ?>">Logout</a>


    </div>

    <div class="content">
        <h1>Contact Client</h1>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= session()->getFlashdata('error'); ?></div>
        <?php endif; ?>

        <div class="card">
            <form action="<?= base_url('admin/contact-user/send'); ?>" method="post">
                <label for="client_id">Select Client</label>
                <select name="client_id" id="client_id" required>
                    <option value="">-- Select Client --</option>
                    <?php foreach($clients as $client): ?>
                        <option value="<?= $client['id']; ?>"><?= $client['full_name']; ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="email">Email</label>
                <input type="text" id="email" readonly>

                <label for="phone">Phone</label>
                <input type="text" id="phone" readonly>

                <label for="message">Message</label>
                <textarea name="message" id="message" placeholder="Type your message here..." required></textarea>

                <button type="submit" class="btn">Send Email</button>
            </form>
        </div>
    </div>

</div>

<!-- Base URL for JS -->
<script>
    const baseUrl = "<?= base_url('/') ?>";
</script>

<!-- External JS -->
<script src="<?= base_url('assets/js/admin-contactuser.js') ?>"></script>

</body>
</html>
