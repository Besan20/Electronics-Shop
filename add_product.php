<?php 
include 'includes/db.php'; 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    include 'includes/header.php';
    echo "<div style='text-align:center; margin-top:50px; font-family: Tajawal, sans-serif;'>
            <i class='fa-solid fa-lock' style='font-size: 50px; color: #e74c3c;'></i>
            <h2 style='color: #333; margin-top: 20px;'>عذراً! هذه الصفحة مخصصة للمسؤول فقط.</h2>
            <p>ليس لديك الصلاحيات الكافية للوصول إلى هذه المنطقة.</p>
            <a href='index.php' style='color: #84bd33; text-decoration: none; font-weight: bold;'>العودة للرئيسية</a>
          </div>";
    include 'includes/footer.php';
    exit(); 
}

include 'includes/header.php'; 
?>

<div class="container" style="margin-top: 50px; margin-bottom: 50px; max-width: 600px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); direction: rtl;">
    <h2 style="text-align: center; color: #333; margin-bottom: 25px;">
        <i class="fa-solid fa-plus-circle" style="color: #84bd33;"></i> إضافة منتج جديد
    </h2>
    
    <form action="add_product.php" method="POST">
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">اسم المنتج:</label>
            <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">وصف مختصر للمنتج:</label>
            <textarea name="description" rows="2" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;" placeholder="مثلاً: Pro Max - 512GB"></textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">السعر ($):</label>
            <input type="number" step="0.01" name="price" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">اسم ملف الصورة (يجب أن يكون في مجلد image):</label>
            <input type="text" name="image" placeholder="مثال: 10.jpg" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">قسم العرض في الموقع:</label>
            <select name="type" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-family: Tajawal;">
                <option value="featured">المنتجات المقترحة (الرئيسية)</option>
                <option value="offer">قسم العروض (Flash Sale)</option>
                <option value="best_seller">الأفضل مبيعاً</option>
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">تصنيف المنتج:</label>
            <select name="category" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-family: Tajawal;">
                <option value="جوالات">جوالات</option>
                <option value="سماعات">سماعات</option>
                <option value="أجهزة منزلية">أجهزة منزلية</option>
                <option value="كاميرات">كاميرات</option>
                <option value="ساعات ذكية">ساعات ذكية</option>
                <option value="مايكروفونات">مايكروفونات</option>
            </select>
        </div>

        <button type="submit" name="add" style="width: 100%; background: #84bd33; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s;">
            حفظ المنتج في المتجر
        </button>
    </form>

    <?php
    if (isset($_POST['add'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $desc = mysqli_real_escape_string($conn, $_POST['description']);
        $price = $_POST['price'];
        $image = $_POST['image'];
        $category = $_POST['category'];
        $type = $_POST['type']; 

        $query = "INSERT INTO products (name, description, price, image, category, type) 
                  VALUES ('$name', '$desc', '$price', '$image', '$category', '$type')";
        
        if (mysqli_query($conn, $query)) {
            echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; text-align: center; margin-top: 20px;'>
                    ✅ تم إضافة المنتج بنجاح في قسم <b>[$type]</b>
                  </div>";
        } else {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; text-align: center; margin-top: 20px;'>
                    ❌ خطأ في قاعدة البيانات: " . mysqli_error($conn) . "
                  </div>";
        }
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>