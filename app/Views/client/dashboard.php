<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background: #f4f6fa; }

        .header {
            background: #000; padding: 15px 30px; border-bottom: 4px solid #880500;
            display: flex; align-items: center;
        }
        .header img { height: 55px; }

        .layout { display: flex; }

        .content { flex: 1; padding: 30px; }
        .content h1 { color: #880500; font-size: 28px; }

        .card {
            background: #fff; padding: 20px; border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png">
    </div>

    <div class="layout">
        <?php include APPPATH . 'Views/partials/sidebar.php'; ?>

        <div class="content">
            <!-- Use session to display logged-in user's name -->
            <h1>Welcome, <?= session()->get('full_name'); ?>!</h1>
            <p>You are successfully logged in.</p>

            <div class="card">
                <h2>Overview</h2>
                <p>From here, you can access all your reports, profile, and account settings.</p>
            </div>
        </div>
    </div>

<script src="<?= base_url('assets/js/login.js'); ?>"></script>

</body>
</html>
