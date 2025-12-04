<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { margin: 0; background: #f4f6fa; font-family: 'Inter', sans-serif; }
        .header { background: #000; padding: 15px; border-bottom: 4px solid #880500; }
        .header img { height: 55px; }
        .layout { display: flex; }
        .content { padding: 30px; flex: 1; }

        .card {
            background: #fff; padding: 25px; border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        label { display: block; margin-top: 15px; font-weight: 600; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-top: 5px; }

        button {
            background: #880500; color: #fff; padding: 10px 18px; border: none;
            margin-top: 20px; border-radius: 6px; cursor: pointer;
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
        <h1>Account Settings</h1>

        <div class="card">
            <label>New Password</label>
            <input type="password">

            <label>Confirm Password</label>
            <input type="password">

            <button>Update Password</button>
        </div>

    </div>
</div>

</body>
</html>
