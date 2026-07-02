<?php
include 'includes/db_connect.php';
include 'includes/header.php';

// Fetch statistics
$total_clients = 0;
$total_savings = 0;
$active_loans = 0;

if ($conn) {
    $res = erp_query($conn, "SELECT COUNT(*) as count FROM erp_clients");
    if ($res) {
        $row = mysqli_fetch_assoc($res);
        $total_clients = $row['count'];
    }

    $res = erp_query($conn, "SELECT SUM(balance) as total FROM erp_savings_accounts");
    if ($res) {
        $row = mysqli_fetch_assoc($res);
        $total_savings = $row['total'] ?? 0;
    }

    $res = erp_query($conn, "SELECT COUNT(*) as count FROM erp_loans WHERE status != 'repaid' AND status != 'defaulted'");
    if ($res) {
        $row = mysqli_fetch_assoc($res);
        $active_loans = $row['count'];
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Total Clients</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo $total_clients; ?></h5>
                <p class="card-text">Total registered clients.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Total Savings</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo number_format($total_savings, 2); ?> ETB</h5>
                <p class="card-text">Total balance across all accounts.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-header">Active Loans</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo $active_loans; ?></h5>
                <p class="card-text">Number of active loans.</p>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info">
    Welcome to Harbu Microfinance ERP. Use the sidebar to manage clients, savings, and loans.
</div>

<?php include 'includes/footer.php'; ?>
