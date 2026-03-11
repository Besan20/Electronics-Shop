<?php 
include 'includes/db.php'; 
include 'includes/header.php'; 
?>

    <section class="hero-section container">
        <div class="hero-grid">
            <div class="side-banners">
                <div class="banner-box green-banner">
                    <div class="text">
                        <h3>حماية كاملة <br> لبيتك</h3>
                        <button>اطلب الآن</button>
                    </div>
                    <img src="image/14.jpg" alt="Security Camera">
                </div>
                <div class="banner-box grey-banner">
                    <div class="text">
                        <h3>تنظيف سهل وفعال مع xiaomi</h3>
                        <button>تسوق الآن</button>
                    </div>
                    <img src="image/15.jpg" alt="Xiaomi Vacuum">
                </div>
            </div>
            <div class="main-banner">
                <div class="main-text">
                    <h1>عطر فوّاح <br> طول اليوم</h1>
                    <button class="hero-btn">اطلب الآن</button>
                </div>
                <img src="image/10.jpg" alt="Aesthetic Diffuser" class="main-banner-img">
            </div>
        </div>
    </section>

    <section class="products-section container">
        <h2 class="section-title">مقترحة لك</h2>
        <div class="products-grid">
            <?php
            $query = "SELECT * FROM products ORDER BY id DESC";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="product-card">
                        <i class="fa-regular fa-heart wishlist-icon"></i>
                        <img src="image/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        <h3><?php echo $row['name']; ?></h3>
                        <p><?php echo isset($row['description']) ? $row['description'] : $row['category']; ?></p> 
                        <span class="price">$<?php echo number_format($row['price'], 2); ?></span>
                        
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="add-to-cart" style="text-decoration:none; display:flex; justify-content:center; align-items:center;">
                                <i class="fa-solid fa-cart-plus"></i> أضف إلى السلة
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="add-to-cart" style="text-decoration:none; display:flex; justify-content:center; align-items:center; background:#84bd33; color:white;">
                                سجل دخول للإضافة
                            </a>
                        <?php endif; ?>
                    </div>
                    <?php
                }
            } else {
                echo "<p>لا توجد منتجات حالياً.</p>";
            }
            ?>
        </div>
    </section>

    <section class="categories-section container">
        <div class="categories-grid">
            <div class="cat-card">
                <div class="cat-text"><h3>اكسسوارات الكترونية</h3><a href="#">عرض الجميع &gt;</a></div>
                <img src="image/11.jpg" alt="Electronics">
            </div>
            <div class="cat-card">
                <div class="cat-text"><h3>أجهزة التدليك والاسترخاء</h3><a href="#">عرض الجميع &gt;</a></div>
                <img src="image/12.jpg" alt="Massage">
            </div>
            <div class="cat-card">
                <div class="cat-text"><h3>اكسسوارات اللعب</h3><a href="#">عرض الجميع &gt;</a></div>
                <img src="image/13.jpg" alt="Gaming">
            </div>
        </div>
    </section>

    <div class="white-section-wrapper">
        <section class="top-offers-section container">
            <div class="offers-wrapper">
                <div class="flash-sale-card">
                    <div class="flash-content">
                        <img src="image/14.png" alt="Flash Sale" class="flash-logo"> 
                        <button class="view-all-btn">عرض جميع العروض</button>
                    </div>
                </div>

                <?php
                $offer_query = "SELECT * FROM products LIMIT 2 OFFSET 6"; 
                $offer_result = mysqli_query($conn, $offer_query);

                while($row = mysqli_fetch_assoc($offer_result)) { ?>
                    <div class="offer-product-card">
                        <span class="discount-tag">خصم</span>
                        <i class="fa-regular fa-heart wishlist-icon"></i>
                        <img src="image/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        <h3><?php echo $row['name']; ?></h3>
                        <p><?php echo $row['category']; ?></p>
                        <span class="offer-price">$<?php echo number_format($row['price'], 2); ?></span>
                        
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="add-to-cart-small" style="text-decoration:none; display:flex; justify-content:center; align-items:center;">
                                <i class="fa-solid fa-cart-plus"></i> أضف إلى السلة
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="add-to-cart-small" style="text-decoration:none; display:flex; justify-content:center; align-items:center;">دخول</a>
                        <?php endif; ?>
                    </div>
                <?php } ?>
            </div>
        </section>
    </div>

    <div class="features-grid">
        <div class="feature-item">
            <div class="feature-icon-circle">
                <i class="fa-solid fa-star"></i> 
            </div>
            <h4>منتجات أصلية</h4>
            <a href="#">تفاصيل أكثر</a>
        </div>

        <div class="feature-item">
            <div class="feature-icon-circle">
                <i class="fa-solid fa-award"></i>
            </div>
            <h4>كفالة سنوية</h4>
            <a href="#">تفاصيل أكثر</a>
        </div>

        <div class="feature-item">
            <div class="feature-icon-circle">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h4>طرق دفع آمنة</h4>
            <a href="#">تفاصيل أكثر</a>
        </div>

        <div class="feature-text-info">
            <p>منصة تسوق إلكتروني رائدة محلياً توفر مجموعة متنوعة من المنتجات للتسوق بسهولة وأمان.</p>
        </div>
    </div>  

    <section class="best-seller-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">المنتجات الأفضل مبيعاً</h2>
                <a href="#" class="view-all-link">عرض الجميع <i class="fa-solid fa-chevron-left"></i></a>
            </div>

            <div class="products-grid">
                <?php
                $best_query = "SELECT * FROM products LIMIT 6"; 
                $best_result = mysqli_query($conn, $best_query);

                while($row = mysqli_fetch_assoc($best_result)) { ?>
                    <div class="product-card">
                        <i class="fa-regular fa-heart wishlist-icon"></i>
                        <img src="image/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        <h3><?php echo $row['name']; ?></h3>
                        <p><?php echo $row['category']; ?></p>
                        <span class="price">$<?php echo number_format($row['price'], 2); ?></span>
                        
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="add-to-cart" style="text-decoration:none; display:flex; justify-content:center; align-items:center;">
                                <i class="fa-solid fa-cart-plus"></i> أضف إلى السلة
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="add-to-cart" style="text-decoration:none; display:flex; justify-content:center; align-items:center;">سجل دخول للإضافة</a>
                        <?php endif; ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <div class="white-section-wrapper">
        <section class="testimonials-section container">
            <div class="section-header">
                <h2 class="section-title"><span style="color: red;">❤</span> ماذا يقول عملاؤنا</h2>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="user-info">
                            <div class="user-avatar color-b">B</div>
                            <div class="user-details">
                                <span class="user-name">باسم</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                        <p class="testimonial-text">روعة</p>
                        <div class="testimonial-date"><i class="fa-regular fa-calendar-days"></i> 2025,Feb Sat</div>
                    </div>
                    <div class="testimonial-image"><img src="image/1.jpg" alt="product"></div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="user-info">
                            <div class="user-avatar color-a">A</div>
                            <div class="user-details">
                                <span class="user-name">أحمد</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                        <p class="testimonial-text">رائع جداً</p>
                        <div class="testimonial-date"><i class="fa-regular fa-calendar-days"></i> 2025,Feb Sat</div>
                    </div>
                    <div class="testimonial-image"><img src="image/7.jpg" alt="product"></div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="user-info">
                            <div class="user-avatar color-a">A</div>
                            <div class="user-details">
                                <span class="user-name">أيهم</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                        <p class="testimonial-text">عملي جداً</p>
                        <div class="testimonial-date"><i class="fa-regular fa-calendar-days"></i> 2025,Feb Sat</div>
                    </div>
                    <div class="testimonial-image"><img src="image/4.jpg" alt="product"></div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="user-info">
                            <div class="user-avatar color-n">N</div>
                            <div class="user-details">
                                <span class="user-name">ندى</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                        <p class="testimonial-text">عن تجربه الجهاز ممتاز</p>
                        <div class="testimonial-date"><i class="fa-regular fa-calendar-days"></i> 2025,Feb Sat</div>
                    </div>
                    <div class="testimonial-image"><img src="image/9.jpg" alt="product"></div>
                </div>
            </div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
