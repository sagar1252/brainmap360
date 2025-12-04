<style>
.admin-sidebar {
    width: 240px;
    background: #fff;
    padding: 20px;
    height: 100vh;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.admin-sidebar h3 {
    margin-bottom: 25px;
    font-size: 20px;
    color: #333;
}

.admin-sidebar a {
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

.admin-sidebar a:hover {
    background: #880500;
    color: #fff;
}
</style>

<div class="admin-sidebar">
    <h3>Admin Panel</h3>

    <a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a>
    <a href="<?= base_url('admin/users'); ?>">Manage Users</a>
    <a href="<?= base_url('admin/reports'); ?>">Manage Reports</a>
    <a href="<?= base_url('admin/settings'); ?>">Settings</a>
    <a href="<?= base_url('admin/logout'); ?>">Logout</a>
</div>
