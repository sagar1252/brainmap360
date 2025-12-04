<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Client Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background: #f4f6fa; }

        .header { background: #000; padding: 12px 30px; border-bottom: 3px solid #880500; display: flex; align-items: center; }
        .header img { height: 60px; }

        .layout { display: flex; min-height: 100vh; }

        .admin-sidebar {
            width: 240px; background: #fff; padding: 20px; height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1); position: sticky; top: 0;
        }
        .admin-sidebar h3 { margin-bottom: 25px; font-size: 20px; color: #333; }
        .admin-sidebar a {
            display: block; padding: 12px 15px; margin-bottom: 10px; background: #f1f1f1;
            text-decoration: none; color: #000; border-radius: 6px; font-weight: 500; transition: .2s;
        }
        .admin-sidebar a:hover,
        .admin-sidebar a.active { background: #880500; color: #fff; }

        .content { flex: 1; padding: 30px; }
        .content h1 { color: #880500; font-size: 28px; margin-bottom: 20px; }

        .card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.07); margin-top: 20px; }

        input, select { padding: 10px 14px; font-size: 16px; border-radius: 6px; border: 1px solid #ccc; margin-bottom: 20px; width: 100%; max-width: 300px; }

        .profile-info { display: flex; align-items: flex-start; gap: 30px; margin-top: 30px; flex-wrap: wrap; }
        .profile-photo { flex: 0 0 180px; text-align: center; }
        .profile-photo img {
            width: 180px; height: 180px; object-fit: cover; border-radius: 50%;
            border: 4px solid #880500; box-shadow: 0 4px 20px rgba(0,0,0,0.1); transition: transform 0.3s ease;
        }
        .profile-photo img:hover { transform: scale(1.05); }

        .profile-details {
            flex: 1; background: #fff3f3; padding: 25px; border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            display: grid; grid-template-columns: 1fr 1fr; gap: 15px 30px;
        }
        .profile-details p { font-size: 16px; margin: 8px 0; display: flex; align-items: center; gap: 8px; }
        .profile-details p strong { min-width: 120px; color: #880500; }
        .profile-details p i { color: #880500; }

        @media(max-width: 768px) {
            .profile-info { flex-direction: column; align-items: center; }
            .profile-details { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo">
    </div>

    <div class="layout">

        <!-- Sidebar -->
        <div class="admin-sidebar">
            <h3>Admin Panel</h3>

 <a href="<?= base_url('admin/dashboard'); ?>">Admin Dashboard</a>
    <a href="<?= base_url('admin/users'); ?>" >View All Clients</a> 
       <a href="<?= base_url('admin/CreateClients'); ?>">Create Client</a>
            <a href="<?= base_url('admin/view-profile'); ?>" class="active">View Client Details</a>
    <a href="<?= base_url('admin/upload-report'); ?>">Upload Client Report</a>
    <a href="<?= base_url('admin/contact-user'); ?>">Contact Client</a>
   
    <a href="<?= base_url('admin/logout'); ?>">Logout</a>




            
            
        </div>

        <!-- Main Content -->
        <div class="content">
            <h1>View Client Profile</h1>

            <div class="card">
                <!-- Dropdown -->
                <label for="clientDropdown"><strong>Select Client:</strong></label>
                <form method="get" action="">
                    <select name="client_id" id="clientDropdown" onchange="this.form.submit()">
                        <option value="">-- Select Client --</option>
                        <?php if(!empty($clients)): ?>
                            <?php foreach($clients as $client): ?>
                                <option value="<?= $client['id']; ?>" <?= isset($selectedClient) && $selectedClient['id'] == $client['id'] ? 'selected' : ''; ?>>
                                    <?= $client['full_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </form>

                <!-- Client Profile Details -->
                <?php if(!empty($selectedClient)): ?>
                    <div class="profile-info">
                        <div class="profile-photo">
                            <img src="<?= base_url('uploads/profile/'.($selectedClient['profile_photo'] ?: 'default.png')); ?>" alt="Profile Photo">
                        </div>
                        <div class="profile-details">
                            <p><i class="fas fa-user"></i> <strong>Full Name:</strong> <?= $selectedClient['full_name']; ?></p>
                            <p><i class="fas fa-envelope"></i> <strong>Email:</strong> <?= $selectedClient['email']; ?></p>
                            <p><i class="fas fa-phone"></i> <strong>Phone:</strong> <?= $selectedClient['phone']; ?></p>
                            <p><i class="fas fa-calendar-alt"></i> <strong>Date of Birth:</strong> <?= date('d M Y', strtotime($selectedClient['dob'])); ?></p>
                            <p><i class="fas fa-briefcase"></i> <strong>Occupation:</strong> <?= $selectedClient['occupation']; ?></p>
                            <p><i class="fas fa-map-marker-alt"></i> <strong>Location:</strong> <?= $selectedClient['location']; ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

</body>
</html>
