<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdminLogin();

// Best Selling Plants
$best_selling = $pdo->query("
    SELECT p.name, p.image, SUM(oi.qty) as total_sold
    FROM order_items oi
    JOIN plants p ON oi.plant_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status != 'Cancelled'
    GROUP BY p.id
    ORDER BY total_sold DESC
    LIMIT 5
")->fetchAll();

// Monthly Sales (Simplistic grouping by month)
$monthly_sales = $pdo->query("
    SELECT strftime('%Y-%m', created_at) as month, SUM(total_amount) as revenue
    FROM orders
    WHERE status = 'Delivered'
    GROUP BY month
    ORDER BY month DESC
    LIMIT 12
")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="flex-between mb-2 border-bottom pb-1">
    <h1>Business Reports</h1>
    <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Print Report</button>
</div>

<div class="grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <!-- Best Selling -->
    <div class="card" style="padding: 1.5rem;">
        <h3 class="mb-1 text-primary">Best Selling Plants <i class="fas fa-fire" style="color:var(--danger)"></i></h3>
        <ul style="list-style: none;">
            <?php foreach($best_selling as $idx => $b): ?>
            <li class="flex-between mb-1 py-1" style="border-bottom: 1px dotted var(--border);">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <span style="font-size: 1.2rem; font-weight: bold; color: var(--text-muted);">#<?php echo $idx+1; ?></span>
                    <img src="<?php echo getPlantImage($b['image']); ?>" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                    <span><?php echo htmlspecialchars($b['name']); ?></span>
                </div>
                <span class="btn btn-secondary" style="padding: 0.2rem 0.5rem; font-size: 0.9rem;">
                    <?php echo $b['total_sold']; ?> Sold
                </span>
            </li>
            <?php endforeach; ?>
            <?php if(!$best_selling) echo "<p class='mt-1 text-muted'>No sales data available yet.</p>"; ?>
        </ul>
    </div>

    <!-- Monthly Revenue -->
    <div class="card" style="padding: 1.5rem;">
        <h3 class="mb-1 text-primary">Monthly Revenue (Delivered)</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th style="text-align: right;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($monthly_sales as $m): ?>
                    <tr>
                        <td>
                            <?php 
                                $dateObj   = DateTime::createFromFormat('!Y-m', $m['month']);
                                echo $dateObj->format('F Y');
                            ?>
                        </td>
                        <td style="text-align: right; font-weight: bold; color: var(--primary);">₹<?php echo number_format($m['revenue'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(!$monthly_sales) echo "<tr><td colspan='2' class='text-center'>No revenue data available yet.</td></tr>"; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
