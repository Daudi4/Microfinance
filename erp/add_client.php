<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    if ($conn) {
        $stmt = erp_prepare($conn, "INSERT INTO erp_clients (first_name, last_name, email, phone, address) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $first_name, $last_name, $email, $phone, $address);

        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='alert alert-success'>Client added successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Database not connected. Client addition simulated.</div>";
    }
}
?>

<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Add New Client</h1>
</div>

<form method="post" action="">
  <div class="form-row">
    <div class="form-group col-md-6">
      <label>First Name</label>
      <input type="text" class="form-control" name="first_name" required>
    </div>
    <div class="form-group col-md-6">
      <label>Last Name</label>
      <input type="text" class="form-control" name="last_name" required>
    </div>
  </div>
  <div class="form-group">
    <label>Email</label>
    <input type="email" class="form-control" name="email">
  </div>
  <div class="form-group">
    <label>Phone</label>
    <input type="text" class="form-control" name="phone" required>
  </div>
  <div class="form-group">
    <label>Address</label>
    <textarea class="form-control" name="address"></textarea>
  </div>
  <button type="submit" name="submit" class="btn btn-primary">Save Client</button>
  <a href="clients.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
