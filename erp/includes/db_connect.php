<?php
// ERP Database Connection
@include_once __DIR__ . '/../../db.php';

// If $conn is not set by db.php or is invalid, initialize it safely
if (!isset($conn) || !($conn instanceof mysqli)) {
    $conn = null;
}

/**
 * Safe query function to handle cases where $conn might be null
 */
function erp_query($conn, $sql) {
    if (!$conn) return false;
    return mysqli_query($conn, $sql);
}

function erp_prepare($conn, $sql) {
    if (!$conn) return false;
    return mysqli_prepare($conn, $sql);
}
?>
