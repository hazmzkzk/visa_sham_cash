<?php
include 'config.php';

if(isset($_POST['status'])){
    $id = $_POST['id'];
    $status = $_POST['status'];
    $conn->query("UPDATE requests SET status='$status' WHERE id=$id");
}

$result = $conn->query("SELECT * FROM requests ORDER BY created_at DESC");
echo "<h2>📋 لوحة الطلبات</h2><table border='1' cellpadding='10'><tr>
<th>ID</th><th>نوع الفيزا</th><th>الهاتف</th><th>الاسم</th><th>المدينة</th><th>العنوان</th><th>المعاملة</th><th>الحالة</th><th>تحديث</th></tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>".$row['id']."</td>
    <td>".$row['visa_type']."</td>
    <td>".$row['phone']."</td>
    <td>".$row['fullname']."</td>
    <td>".$row['city']."</td>
    <td>".$row['address']."</td>
    <td>".$row['transaction_id']."</td>
    <td>".$row['status']."</td>
    <td>
      <form method='POST'>
        <input type='hidden' name='id' value='".$row['id']."'>
        <select name='status'>
          <option value='قيد المراجعة'>قيد المراجعة</option>
          <option value='مقبول'>مقبول</option>
          <option value='مرفوض'>مرفوض</option>
        </select>
        <button type='submit'>تحديث</button>
      </form>
    </td>
    </tr>";
}
echo "</table>";
$conn->close();
?>