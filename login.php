<?php 
session_start();
include 'includes/db.php'; 

if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit();
        } else {
            $error = "بريد إلكتروني أو كلمة مرور خاطئة!";
        }
    } else {
        $error = "بريد إلكتروني أو كلمة مرور خاطئة!";
    }
}

include 'includes/header.php'; 
?>

<div class="container" style="max-width: 400px; margin: 100px auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); font-family: 'Tajawal', sans-serif;">
    <h2 style="text-align: center; margin-bottom: 30px; color: #333;">تسجيل الدخول</h2>
    
    <?php if(isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div style="margin-bottom: 15px;">
            <input type="email" name="email" placeholder="البريد الإلكتروني" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; box-sizing: border-box;">
        </div>
        <div style="margin-bottom: 20px;">
            <input type="password" name="password" placeholder="كلمة المرور" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; box-sizing: border-box;">
        </div>
        <button type="submit" name="login" style="width:100%; background:#84bd33; color:white; border:none; padding:12px; border-radius:8px; cursor:pointer; font-weight:bold; font-size: 16px;">دخول</button>
    </form>
    
    <p style="text-align:center; margin-top:20px; color: #666;">
        ليس لديك حساب؟ <a href="register.php" style="color:#84bd33; text-decoration: none; font-weight: bold;">سجل الآن</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>