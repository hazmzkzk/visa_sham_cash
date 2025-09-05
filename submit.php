<?php
// استقبال نوع الفيزا
$visa_type = isset($_POST['visa_type']) ? $_POST['visa_type'] : "";

// إذا أدخل المستخدم رقم المعاملة → رسالة تم الاستلام
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['transaction_id'])) {
    $transaction_id = $_POST['transaction_id'];

    echo "<div style='
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
        font-family:Arial;
        text-align:center;
    '>
        <div style='background:#fff;padding:30px;border-radius:12px;box-shadow:0 0 10px rgba(0,0,0,0.1);max-width:500px;'>
            <h2>✅ تم استلام طلبك</h2>
            <p>طلبك الآن <strong>قيد المراجعة</strong>.</p>
            <p>سيتم التواصل معك قريبًا بعد التحقق من بياناتك ورقم المعاملة.</p>
        </div>
    </div>";
    exit;
}

// إذا المستخدم أدخل (الهاتف، الاسم، المدينة، العنوان) → إظهار الدفع
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['phone'])) {
    $phone    = $_POST['phone'];
    $fullname = $_POST['fullname'];
    $city     = $_POST['city'];
    $address  = $_POST['address'];

    echo "<div style='
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
        font-family:Arial;
        text-align:center;
    '>
        <div style='background:#fff;padding:30px;border-radius:12px;box-shadow:0 0 10px rgba(0,0,0,0.1);max-width:500px;'>
            <h2>💳 الدفع عبر شام كاش</h2>
            <p>يرجى تحويل المبلغ إلى هذا الرقم المرجعي:</p>
            <div style='background:#f1f1f1;padding:10px;border-radius:8px;margin:10px 0;font-size:18px;'>
                caacbf3cf13a41539864cd5ccfb3b1d0
            </div>
            <button onclick=\"navigator.clipboard.writeText('caacbf3cf13a41539864cd5ccfb3b1d0')\" 
                style='padding:10px 20px;background:#007bff;color:#fff;border:none;border-radius:6px;cursor:pointer;'>
                نسخ الكود
            </button>
            <form method='POST' style='margin-top:20px;'>
                <input type='hidden' name='visa_type' value='$visa_type'>
                <label>ادخل رقم معاملة التحويل:</label><br>
                <input type='text' name='transaction_id' required style='padding:8px;width:100%;margin:10px 0;'><br>
                <button type='submit' style='padding:10px 20px;background:green;color:#fff;border:none;border-radius:6px;cursor:pointer;'>
                    تقديم
                </button>
            </form>
        </div>
    </div>";
    exit;
}

// أول مرة يفتح → عرض نموذج إدخال البيانات
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تقديم الطلب</title>
<style>
  body {margin:0; font-family:Arial; background:#f7f7f7;}
  .centered-container {
    display:flex; justify-content:center; align-items:center; height:100vh;
  }
  .box {
    background:#fff; padding:30px; border-radius:12px;
    box-shadow:0 0 15px rgba(0,0,0,0.1); width:400px;
  }
  input, button {
    width:100%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #ccc;
  }
  button {
    background:#007bff; color:white; border:none; cursor:pointer;
  }
</style>
</head>
<body>

<div class="centered-container">
  <div class="box">
    <h2>📝 تقديم طلب فيزا <?php echo htmlspecialchars($visa_type); ?></h2>
    <form method="POST">
      <input type="hidden" name="visa_type" value="<?php echo htmlspecialchars($visa_type); ?>">
      <label>📱 رقم الهاتف:</label>
      <input type="text" name="phone" required>

      <label>👤 الاسم الكامل:</label>
      <input type="text" name="fullname" required>

      <label>🏙 المدينة:</label>
      <input type="text" name="city" required>

      <label>🏠 عنوان السكن:</label>
      <input type="text" name="address" required>

      <button type="submit">تقديم</button>
    </form>
  </div>
</div>

</body>
</html>
