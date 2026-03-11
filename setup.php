<?php
$host = "localhost";
$user = "root";
$pass = "";

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS my_store CHARACTER SET utf8mb4");
mysqli_select_db($conn, "my_store");

mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
mysqli_query($conn, "DROP TABLE IF EXISTS cart");
mysqli_query($conn, "DROP TABLE IF EXISTS products");
mysqli_query($conn, "DROP TABLE IF EXISTS users");
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

$sql_users = "CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_users);

$sql_products = "CREATE TABLE products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    category VARCHAR(100) DEFAULT NULL,
    type ENUM('featured', 'offer', 'best_seller') DEFAULT 'featured',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_products);

$sql_cart = "CREATE TABLE cart (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";
mysqli_query($conn, $sql_cart);

mysqli_query($conn, "INSERT INTO products (name, description, price, image, category, type) VALUES 
('ايفون 17', 'Pro Max - 512GB', 1780.00, '1.jpg', 'Smartphones', 'best_seller'),
('عالم آبل المتكامل', 'iPad & iPhone Bundle', 1780.00, '2.jpg', 'Bundles', 'best_seller'),
('آيباد إير (الجيل الخامس)', 'شريحة M1 - لون بنفسجي خلاب', 1780.00, '6.jpg', 'Tablets', 'best_seller'),
('samsung Galaxy S225', 'Ultra 256 GB - تصميم تيتانيوم', 1780.00, '7.jpg', 'Smartphones', 'best_seller'),
('سامسونج جالكسي زد فليب', 'قابل للطي - تصميم عصري وأنيق', 1780.00, '8.jpg', 'Smartphones', 'best_seller'),
('آيباد انيق', 'قابل للطي - معه كيبورد', 1780.00, '9.jpg', 'Tablets', 'best_seller'),
('ساعة ذكية', 'أحدث إصدار - تدعم جميع الأنظمة', 250.00, '3.jpg', 'Accessories', 'offer'),
('مجموعة ميكرونات لاسلكية', 'صوت نقي للمؤتمرات', 450.00, '4.jpg', 'Audio', 'offer'),
('مايكروفون تصوير لاسلكي', 'احترافي لصناعة المحتوى', 320.00, '5.jpg', 'Audio', 'offer')");

$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$insert_admin = "INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@gmail.com', '$admin_pass', 'admin')";

if(mysqli_query($conn, $insert_admin)) {
    echo "<h1>Setup Successful!</h1>";
    echo "<p>Database, Tables, and 6 Products created.</p>";
    echo "<p>Admin Account Created: <b>admin@gmail.com</b> | Pass: <b>admin123</b></p>";
    echo "<p>Go to <a href='login.php'>Login</a></p>";
} else {
    echo "Error creating admin: " . mysqli_error($conn);
}

mysqli_close($conn);
?>