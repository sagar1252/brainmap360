<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { margin: 0; background: #f4f6fa; font-family: 'Inter', sans-serif; }

        .header {
            background: #000; padding: 15px; border-bottom: 4px solid #880500;
        }
        .header img { height: 55px; }

        .layout { display: flex; }

        /* SIDEBAR COMES DIRECTLY FROM sidebar.php */
        
        .content {
            flex: 1; padding: 30px;
        }

        .card {
            width: 100%; background: #fff; padding: 25px; border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        label { font-weight: 600; display: block; margin-top: 15px; }
        input {
            width: 100%; padding: 10px; margin-top: 5px;
            border-radius: 5px; border: 1px solid #ccc;
        }
        button {
            background: #880500; color: #fff; border: none; cursor: pointer;
            padding: 12px 20px; margin-top: 20px; border-radius: 6px;
        }
        input[type="file"] { padding: 5px; }
        img { margin-top: 10px; border-radius: 5px; }
    </style>
</head>

<body>

<div class="header">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png">
</div>

<div class="layout">

    <!-- FIXED: Sidebar included directly (no outer wrapper) -->
    <?php include APPPATH . 'Views/partials/sidebar.php'; ?>

    <div class="content">
        <h1>My Profile</h1>

        <div class="card">
            <form action="<?= site_url('client/saveProfile') ?>" method="post" enctype="multipart/form-data">

                <label>Name</label>
                <input type="text" name="full_name" value="<?= $profile['full_name'] ?>" readonly>

                <label>Email</label>
                <input type="email" name="email" value="<?= $profile['email'] ?>" readonly>

                <label>Phone</label>
                <input type="text" name="phone" value="<?= $profile['phone'] ?>" readonly>

                <label>Date of Birth</label>
                <input type="date" name="dob" value="<?= isset($profile['dob']) ? $profile['dob'] : '' ?>">

                <label>Occupation</label>
                <input type="text" name="occupation" placeholder="Enter occupation"
                       value="<?= isset($profile['occupation']) ? $profile['occupation'] : '' ?>">

                <label>Location</label>
                <input type="text" name="location" placeholder="Enter location"
                       value="<?= isset($profile['location']) ? $profile['location'] : '' ?>">

                <label>Profile Photo</label>
                <input type="file" name="profile_photo">

                <?php if(isset($profile['profile_photo']) && $profile['profile_photo']): ?>
                    <img src="<?= base_url('uploads/profile/'.$profile['profile_photo']) ?>" alt="Profile Photo" width="100">
                <?php endif; ?>

                <button type="submit">Update Profile</button>
            </form>
        </div>

    </div>
</div>

</body>
</html>
