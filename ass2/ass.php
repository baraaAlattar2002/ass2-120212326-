<?php
// متغير لتخزين الهاش
$hashed_password = "";
$result = "";

// دالة لتجزئة كلمة المرور
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// دالة للتحقق من كلمة المرور
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// عند الضغط على زر التجزئة
if (isset($_POST['hash'])) {
    $password = $_POST['password'];          // قراءة النص المدخل
    $hashed_password = hash_password($password); // تجزئة النص
}

// عند الضغط على زر التحقق
if (isset($_POST['verify'])) {
    $password = $_POST['password']; // قراءة كلمة المرور
    $hashed_password = $_POST['stored_hash']; // قراءة الهاش المخزن

    if (verify_password($password, $hashed_password)) {
        $result = "✔ Match (كلمة المرور صحيحة)";
    } else {
        $result = "✖ No Match (كلمة المرور غير صحيحة)";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>اختبار كلمة المرور</title>
</head>
<body>

<h2>نموذج اختبار كلمة المرور</h2>

<form method="post">
    <!-- حقل إدخال كلمة المرور -->
    <label>أدخل كلمة المرور:</label><br>
    <input type="password" name="password" required><br><br>

    <!-- زر التجزئة -->
    <input type="submit" name="hash" value="تجزئة كلمة المرور"><br><br>

    <?php if (!empty($hashed_password)) { ?>
        <!-- عرض الهاش -->
        <strong>الناتج بعد التجزئة (Hash):</strong><br>
        <input type="text" name="stored_hash" value="<?php echo $hashed_password; ?>" readonly size="80"><br><br>

        <!-- زر التحقق -->
        <input type="submit" name="verify" value="التحقق من كلمة المرور"><br><br>
    <?php } ?>

    <!-- عرض نتيجة التحقق -->
    <strong><?php echo $result; ?></strong>
</form>

</body>
</html>
