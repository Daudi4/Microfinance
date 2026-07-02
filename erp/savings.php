<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (isset($_POST['deposit'])) {
    $account_id = $_POST['account_id'];
    $amount = $_POST['amount'];

    if ($conn) {
        mysqli_begin_transaction($conn);
        try {
            $stmt1 = erp_prepare($conn, "UPDATE erp_savings_accounts SET balance = balance + ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt1, "di", $amount, $account_id);
            mysqli_stmt_execute($stmt1);

            $stmt2 = erp_prepare($conn, "INSERT INTO erp_transactions (client_id, account_id, type, amount)
                     SELECT client_id, ?, 'deposit', ? FROM erp_savings_accounts WHERE id = ?");
            mysqli_stmt_bind_param($stmt2, "idi", $account_id, $amount, $account_id);
            mysqli_stmt_execute($stmt2);

            mysqli_commit($conn);
            echo "<div class='alert alert-success'>Deposit successful!</div>";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Database not connected. Deposit simulated.</div>";
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Savings Management</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="add_savings_account.php" class="btn btn-sm btn-outline-primary">Open New Account</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <h3>Savings Accounts</h3>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Account ID</th>
                    <th>Client Name</th>
                    <th>Type</th>
                    <th>Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($conn) {
                    $sql = "SELECT sa.*, c.first_name, c.last_name FROM erp_savings_accounts sa JOIN erp_clients c ON sa.client_id = c.id";
                    $result = erp_query($conn, $sql);
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                            echo "<td>" . ucfirst($row['account_type']) . "</td>";
                            echo "<td>" . number_format($row['balance'], 2) . " ETB</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No accounts found.</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Database not connected.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <div class="col-md-6">
        <h3>Quick Deposit</h3>
        <form method="post" action="">
            <div class="form-group">
                <label>Account ID</label>
                <input type="number" name="account_id" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Amount (ETB)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
            <button type="submit" name="deposit" class="btn btn-success">Deposit</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
