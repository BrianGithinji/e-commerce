<?php
require 'auth_check.php';
require '../db.php';
$pageTitle = 'Manage Orders - Shopora';
$rootPath = '../';

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $pdo->prepare("UPDATE orders SET status=? WHERE id=?")
        ->execute([$_POST['status'], (int)$_POST['order_id']]);
    header('Location: orders.php?updated=1'); exit;
}

$orders = $pdo->query("SELECT o.*, u.full_name AS customer, u.email FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY o.order_date DESC")->fetchAll();
$statuses = ['pending','processing','shipped','delivered','cancelled'];
$colors   = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];

include '../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-bag"></i> Manage Orders</h3>
    <?php if (isset($_GET['updated'])): ?><div class="alert alert-success py-2">Order status updated.</div><?php endif; ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th>Update Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= $o['order_id'] ?></td>
                    <td>
                        <div class="fw-semibold"><?= htmlspecialchars($o['customer']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($o['email']) ?></small>
                    </td>
                    <td>KES <?= number_format($o['total_amount'], 2) ?></td>
                    <td><span class="badge bg-<?= $colors[strtolower($o['order_status'])] ?? 'secondary' ?>"><?= ucfirst($o['order_status']) ?></span></td>
                    <td><?= date('d M Y', strtotime($o['order_date'])) ?></td>
                    <td>
                        <form method="POST" class="d-flex gap-2">
                            <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                            <select name="status" class="form-select form-select-sm" style="width:140px">
                                <?php foreach ($statuses as $s): ?>
                                <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
