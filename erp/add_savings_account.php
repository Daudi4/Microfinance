<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (isset($_POST['submit'])) {
    $client_id = $_POST['client_id'];
    $account_type = $_POST['account_type'];

    if ($conn) {
        $stmt = erp_prepare($conn, "INSERT INTO erp_savings_accounts (client_id, account_type, balance) VALUES (?, ?, 0)");
        mysqli_stmt_bind_param($stmt, "is", $client_id, $account_type);

        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='alert alert-success'>Savings account opened successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Database not connected. Simulated success.</div>";
    }
}
?>

<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Open Savings Account</h1>
</div>

<form method="post" action="">
  <div class="form-group">
    <label>Client</label>
    <select name="client_id" class="form-control" required>
        <option value="">Select Client</option>
        <?php
        if ($conn) {
            $res = erp_query($conn, "SELECT id, first_name, last_name FROM erp_clients");
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<option value='{$row['id']}'>{$row['first_name']} {$row['last_name']} (ID: {$row['id']})</option>";
            }
        }
        ?>
    </select>
  </div>
  <div class="form-group">
    <label>Account Type</label>
    <select name="account_type" class="form-control" required>
        <option value="voluntary">Voluntary</option>
        <option value="box">Box</option>
        <option value="child">Child</option>
        <option value="rural">Rural</option>
    </select>
  </div>
  <button type="submit" name="submit" class="btn btn-primary">Open Account</button>
  <a href="savings.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
