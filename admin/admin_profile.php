<?php
include 'db.php';
include 'includes/auth_session.php';
requireAdmin();
include 'includes/headeradmin.php';

// Fetch admins list
$admins = $conn->query("SELECT id, username, email, created_at FROM admins");
?>

<div class="container py-5 mt-5">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="section-title mb-4">Admin Management</h2>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Change Password -->
        <div class="col-md-6">
            <div class="card bg-dark text-light border-secondary">
                <div class="card-header border-secondary">
                    <h5 class="mb-0">Change My Password</h5>
                </div>
                <div class="card-body">
                    <form action="../auth_action.php" method="POST">
                        <input type="hidden" name="action" value="change_password">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required
                            autocomplete="off" readonly 
                            onfocus="this.removeAttribute('readonly');"> <!-- Remove auto fill of random pass -->
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-warning">Update Password</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Add New Admin -->
        <div class="col-md-6">
            <div class="card bg-dark text-light border-secondary">
                <div class="card-header border-secondary">
                    <h5 class="mb-0">Add New Admin</h5>
                </div>
                <div class="card-body">
                    <form action="../auth_action.php" method="POST">
                        <input type="hidden" name="action" value="add_admin">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required
                            autocomplete="off" readonly 
                            onfocus="this.removeAttribute('readonly');"> <!-- Remove auto fill of random pass -->
                        </div>
                        <button type="submit" class="btn btn-primary">Add Admin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin List -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-dark text-light border-secondary">
                <div class="card-header border-secondary">
                    <h5 class="mb-0">Current Admins</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $admins->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <?php echo $row['id']; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['username']; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['email']; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['created_at']; ?>
                                        </td>
                                        <td>
                                            <!-- Cannot Edit Others logic -->
                                            <?php if ($row['id'] == $_SESSION['admin_id']): ?>
                                                <span class="badge bg-success">You</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Read Only</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>