<style>
.sidebar {
    width: 240px; background: #fff; padding: 20px; height: 100vh;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar h3 {
    margin-bottom: 25px; font-size: 20px; color: #333;
}

.sidebar a {
    display: block; padding: 12px 15px; margin-bottom: 10px;
    background: #f1f1f1; text-decoration: none; color: #000;
    border-radius: 6px; font-weight: 500; transition: .2s;
}

.sidebar a:hover {
    background: #880500; color: #fff;
}
</style>

<div class="sidebar">
    <h3>Dashboard Menu</h3>

    <a href="<?= base_url('client/dashboard'); ?>">Dashboard</a>
    <a href="<?= base_url('client/reports'); ?>">My Reports</a>
    <a href="<?= base_url('client/profile'); ?>">My Profile</a>
    <a href="<?= base_url('client/settings'); ?>">Settings</a>
    <a href="<?= base_url('client/logout'); ?>">Logout</a>
</div>
