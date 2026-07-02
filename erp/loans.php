<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (isset($_POST['apply'])) {
    $client_id = $_POST['client_id'];
    $amount = $_POST['amount'];
    $interest = $_POST['interest_rate'];
    $term = $_POST['term_months'];

    if ($conn) {
        $stmt = erp_prepare($conn, "INSERT INTO erp_loans (client_id, amount, interest_rate, term_months, status)
                VALUES (?, ?, ?, ?, 'pending')");
        mysqli_stmt_bind_param($stmt, "iddi", $client_id, $amount, $interest, $term);

        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='alert alert-success'>Loan application submitted!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Database not connected. Loan application simulated.</div>";
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Loan Management</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <h3>Current Loans</h3>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Loan ID</th>
                    <th>Client</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($conn) {
                    $sql = "SELECT l.*, c.first_name, c.last_name FROM erp_loans l JOIN erp_clients c ON l.client_id = c.id";
                    $result = erp_query($conn, $sql);
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                            echo "<td>" . number_format($row['amount'], 2) . " ETB</td>";
                            echo "<td><span class='badge badge-info'>" . ucfirst($row['status']) . "</span></td>";
                            echo "<td>" . $row['created_at'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No loans found.</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Database not connected.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <div class="col-md-4">
        <h3>New Loan Application</h3>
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
                <label>Loan Amount (ETB)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Interest Rate (%)</label>
                <input type="number" step="0.01" name="interest_rate" class="form-control" value="15.00" required>
            </div>
            <div class="form-group">
                <label>Term (Months)</label>
                <input type="number" name="term_months" class="form-control" value="12" required>
            </div>
            <button type="submit" name="apply" class="btn btn-primary">Apply for Loan</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
