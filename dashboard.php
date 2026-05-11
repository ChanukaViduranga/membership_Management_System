<?php
$page_title = "Dashboard";
require_once 'includes/auth_check.php';
require_once 'includes/header.php';
require_once 'includes/db_connection.php';

// Get member statistics
$total_members = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$active_members = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'active'")->fetchColumn();
$new_members = $pdo->query("SELECT COUNT(*) FROM members WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();

// Get recent members
$stmt = $pdo->query("SELECT * FROM members ORDER BY created_at DESC LIMIT 5");
$recent_members = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-lg-3 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Navigation</h5>
                <div class="list-group list-group-flush">
                    <a href="dashboard.php" class="list-group-item list-group-item-action active">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="members/list.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-users me-2"></i>Members
                    </a>
                    <a href="profile.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-user me-2"></i>Profile
                    </a>
                    <a href="settings.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-cog me-2"></i>Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard</h2>
            <a href="members/add.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Member
            </a>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Total Members</h5>
                                <h2 class="mb-0"><?php echo $total_members; ?></h2>
                            </div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="card-footer bg-primary-dark">
                        <a href="members/list.php" class="text-white stretched-link">View all members</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Active Members</h5>
                                <h2 class="mb-0"><?php echo $active_members; ?></h2>
                            </div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="card-footer bg-success-dark">
                        <a href="members/list.php?status=active" class="text-white stretched-link">View active members</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">New Members</h5>
                                <h2 class="mb-0"><?php echo $new_members; ?></h2>
                            </div>
                            <i class="fas fa-star fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="card-footer bg-info-dark">
                        <a href="members/list.php?filter=new" class="text-white stretched-link">View new members</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Recent Members</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Joined</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_members as $member): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($member['first_name'] . ' ' . htmlspecialchars($member['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($member['email']); ?></td>
                                    <td><?php echo htmlspecialchars($member['phone']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($member['created_at'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $member['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($member['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="members/view.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="members/edit.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>