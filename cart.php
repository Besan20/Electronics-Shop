<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

$user_id = $_SESSION['user_id'];

$query = "SELECT cart.id as cart_id, products.name, products.price, products.image, cart.quantity 
          FROM cart 
          JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = '$user_id'";
$result = mysqli_query($conn, $query);
?>

<div class="container" style="margin-top: 50px; min-height: 600px; font-family: 'Tajawal', sans-serif;">
    <h2 style="margin-bottom: 30px; border-right: 5px solid #84bd33; padding-right: 15px;">سلة التسوق الخاصة بك</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div style="overflow-x: auto;">
            <table class="cart-table" style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-radius: 10px;">
                <thead>
                    <tr style="background: #f8f9fa; text-align: right; border-bottom: 2px solid #eee;">
                        <th style="padding: 20px;">المنتج</th>
                        <th style="padding: 20px;">السعر</th>
                        <th style="padding: 20px;">الكمية</th>
                        <th style="padding: 20px;">الإجمالي</th>
                        <th style="padding: 20px;">إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grand_total = 0;
                    while($row = mysqli_fetch_assoc($result)): 
                        $subtotal = $row['price'] * $row['quantity'];
                        $grand_total += $subtotal;
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; display: flex; align-items: center;">
                            <img src="image/<?php echo $row['image']; ?>" width="70" style="border-radius: 8px; margin-left: 15px; border: 1px solid #eee;">
                            <span style="font-weight: bold;"><?php echo $row['name']; ?></span>
                        </td>
                        <td style="padding: 15px;">$<?php echo number_format($row['price'], 2); ?></td>
                        <td style="padding: 15px;">
                            <span style="background: #eee; padding: 5px 15px; border-radius: 20px;"><?php echo $row['quantity']; ?></span>
                        </td>
                        <td style="padding: 15px; font-weight: bold; color: #333;">$<?php echo number_format($subtotal, 2); ?></td>
                        <td style="padding: 15px;">
                            <a href="remove_from_cart.php?id=<?php echo $row['cart_id']; ?>" style="color: #e74c3c; text-decoration: none; font-size: 14px;">
                                <i class="fa-solid fa-trash-can"></i> حذف
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 40px; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">
            <a href="index.php" style="text-decoration: none; color: #666; padding: 12px 20px; border: 1px solid #ddd; border-radius: 8px;">
                <i class="fa-solid fa-arrow-right"></i> متابعة التسوق
            </a>
            
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); min-width: 300px; border-top: 4px solid #84bd33;">
                <h3 style="margin-top: 0; display: flex; justify-content: space-between;">
                    <span>المجموع الكلي:</span>
                    <span style="color: #84bd33;">$<?php echo number_format($grand_total, 2); ?></span>
                </h3>
                <p style="color: #777; font-size: 14px; margin-bottom: 20px;">الشحن والضرائب تُحسب عند الدفع</p>
                <button style="width: 100%; background: #84bd33; color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; font-size: 18px; font-weight: bold; box-shadow: 0 4px 10px rgba(132, 189, 51, 0.3);">إتمام عملية الشراء</button>
            </div>
        </div>

    <?php else: ?>
        <div style="text-align: center; padding: 100px 20px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <div style="background: #f9f9f9; width: 100px; height: 100px; line-height: 100px; border-radius: 50%; margin: 0 auto 20px;">
                <i class="fa-solid fa-basket-shopping" style="font-size: 40px; color: #ccc;"></i>
            </div>
            <h3 style="color: #333;">سلتك فارغة حالياً</h3>
            <p style="color: #777; margin-bottom: 30px;">يبدو أنك لم تضف أي منتجات إلى سلتك بعد.</p>
            <a href="index.php" style="display: inline-block; background: #84bd33; color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: bold;">ابدأ التسوق الآن</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>