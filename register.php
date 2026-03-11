<?php
session_start();
include 'includes/db.php';

if(isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password_raw = $_POST['password']; 
    $hashed_password = password_hash($password_raw, PASSWORD_DEFAULT);

    $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    
    if(mysqli_num_rows($check_email) > 0) {
        $error = "البريد الإلكتروني مسجل مسبقاً!";
    } else {
        $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', 'user')";
        
        if(mysqli_query($conn, $sql)) {
            header("Location: login.php");
            exit();
        } else {
            $error = "خطأ في القاعدة: " . mysqli_error($conn);
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 450px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); direction: rtl;">
    <h2 style="text-align: center; color: #333;">إنشاء حساب جديد</h2>
    
    <?php if(isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div style="margin-bottom: 15px;">
            <label>اسم المستخدم:</label>
            <input type="text" name="username" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>البريد الإلكتروني:</label>
            <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label>كلمة المرور:</label>
            <input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>

        <button type="submit" name="register" style="width: 100%; background: #84bd33; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold;">سجل الآن</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>