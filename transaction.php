<?php
include 'config.php';

$id = $_POST['id'];
$transaction_id = $_POST['transaction_id'];

$sql = "UPDATE requests SET transaction_id='$transaction_id' WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ طلبك قيد المراجعة</h2>";
    echo "<p>سيتم التواصل معك قريبًا عبر البريد أو الهاتف.</p>";
} else {
    echo "خطأ: " . $conn->error;
}
$conn->close();
?>