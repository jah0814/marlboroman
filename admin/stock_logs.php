<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Remove the JOIN with admin_users - just get stock logs
$logs = $conn->query("
    SELECT sl.*, p.type 
    FROM stock_logs sl 
    JOIN products p ON sl.product_id = p.id 
    ORDER BY sl.created_at DESC 
    LIMIT 100
");
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="col-md-10">
            <div class="p-4">
                <h2><i class="fas fa-history"></i> Stock Transaction Logs</h2>
                
                <div class="card mt-4">
                    <div class="card-body table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-danger text-white">
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Product</th>
                                    <th>Action</th>
                                    <th>Quantity</th>
                                    <th>Previous Qty</th>
                                    <th>New Qty</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($logs && $logs->num_rows > 0): ?>
                                    <?php while($log = $logs->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo date('Y-m-d H:i:s', strtotime($log['created_at'])); ?></td>
                                            <td>Marlboro <?php echo htmlspecialchars($log['type']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $log['action'] == 'add' ? 'success' : ($log['action'] == 'remove' ? 'warning' : 'info'); 
                                                ?>">
                                                    <?php echo ucfirst($log['action']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $log['quantity']; ?></td>
                                            <td><?php echo $log['previous_quantity']; ?></td>
                                            <td><?php echo $log['new_quantity']; ?></td>
                                            <td><?php echo $log['notes'] ? htmlspecialchars($log['notes']) : '-'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No stock logs found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>