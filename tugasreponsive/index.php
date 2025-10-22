<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
   <html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">

      <!--=============== FAVICON ===============-->
      <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">

      <!--=============== REMIXICONS ===============-->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">

      <!--=============== SWIPER CSS ===============-->
      <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">

      <!--=============== CSS ===============-->
      <link rel="stylesheet" href="assets/css/styles.css">

      <title>StarCoffee - Coffee Shop</title>
   </head>
   <body>
      <!--==================== HEADER ====================-->
      <header class="header" id="header">
         <nav class="nav container">
            <a href="" class="nav__logo">STARCOFFEE</a>
            <div class="div nav__menu" id="nav-menu">
              <ul class="nav__list">
               <li>
                  <a href="#home" class="nav__link active-link">HOME</a>
               </li>

               <li>
                  <a href="#popular" class="nav__link">POPULAR</a>
               </li>

               <li>
                  <a href="#about" class="nav__link">ABOUT US</a>
               </li>

               <li>
                  <a href="#products" class="nav__link">PRODUCTS</a>
               </li>

               <li>
                  <a href="#contact" class="nav__link">CONTACT</a>
               </li>

              </ul>

              <!--close button-->
              <div class="nav__close" id="nav-close">
               <i class="ri-close-large-line"></i>
              </div>
            </div>
            <!-- Toggle button -->
             <div class="nav__toggle" id="nav-toggle">
              <i class="ri-apps-2-fill"></i> 
             </div>
             
            <!-- Cart Icon -->
            <a href="checkout.php" class="cart-icon">
               <i class="ri-shopping-cart-line"></i>
               <span id="cart-count" class="cart-count">0</span>
            </a>

            <!-- Member Menu -->
            <div class="member-menu">
               <?php if (isset($_SESSION['is_member']) && $_SESSION['is_member']): ?>
                  <div class="member-info">
                     <i class="ri-user-fill"></i>
                     <span><?php echo htmlspecialchars($_SESSION['member_name']); ?></span>
                     <div class="member-dropdown">
                        <div class="dropdown-header">
                           <i class="ri-vip-crown-fill"></i>
                           <span>Member Active</span>
                        </div>
                        <a href="logout.php"><i class="ri-logout-box-line"></i> Logout</a>
                     </div>
                  </div>
               <?php else: ?>
                  <a href="login.php" class="member-login-btn">
                     <i class="ri-user-line"></i> Login
                  </a>
               <?php endif; ?>
            </div>

         </nav>
      </header>

      <!--==================== MAIN ====================-->
      <main class="main">
         <!--==================== HOME ====================-->
         <section class="home section" id="home">
            <div class="home__container container grid">
               <h1 class="home__title">COLD COFFEE</h1>

               <div class="home__images">
                  <div class="home__shape"></div>
                  <img src="assets/img/home-splash.png" alt="image" class="home__splash">
                  <img src="assets/img/bean-img.png" alt="image" class="home__bean-2">
                  <img src="assets/img/home-coffee.png" alt="image" class="home__coffee">
                  <img src="assets/img/bean-img.png" alt="image" class="home__bean-1">
                  <img src="assets/img/ice-img.png" alt="image" class="home__ice-1">
                  <img src="assets/img/ice-img.png" alt="image" class="home__ice-2">
                  <img src="assets/img/leaf-img.png" alt="image" class="home__leaf">
               </div>

               <img src="assets/img/home-sticker.svg" alt="image" class="home__sticker">
               <div class="home__data">
                  <p class="home__description">
                     Find delicious hot and cold coffees with the 
                     best varieties, calm the pleasure and enjoy 
                     a good coffee, order now.
                  </p>

                  <a href="#about" class="button">Learn More</a>
               </div>
            </div>
         </section>

         <!--==================== POPULAR ====================-->
         <section class="popular section" id="popular">
            <div class="popular__container container">
               <h2 class="section__title">POPULAR <br> CREATIONS</h2>

               <div class="popular__swiper swiper">
                  <div class="swiper-wrapper">
                     <article class="popular__card swiper-slide">
                        <div class="popular__images">
                           <div class="popular__shape"></div>
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-1">
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-2">
                           <img src="assets/img/popular-coffee-1.png" alt="image" class="popular__coffee">
                        </div>

                        <div class="popular__data">
                           <h2 class="popular__name">VANILLA LATTE</h2>

                           <p class="popular__description">
                              Indulge in the simplicity of our delicious cold brew coffee.
                           </p>

                           <a href="#contact" class="button button-dark">Order now: Rp 25.000</a>
                        </div>
                     </article>

                     <article class="popular__card swiper-slide">
                        <div class="popular__images">
                           <div class="popular__shape"></div>
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-1">
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-2">
                           <img src="assets/img/popular-coffee-2.png" alt="image" class="popular__coffee">
                        </div>

                        <div class="popular__data">
                           <h2 class="popular__name">CLASSIC COFFEE</h2>

                           <p class="popular__description">
                              Indulge in the simplicity of our delicious cold brew coffee.
                           </p>

                           <a href="#contact" class="button button-dark">Order now: Rp 25.000</a>
                        </div>
                     </article>

                     <article class="popular__card swiper-slide">
                        <div class="popular__images">
                           <div class="popular__shape"></div>
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-1">
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-2">
                           <img src="assets/img/popular-coffee-3.png" alt="image" class="popular__coffee">
                        </div>

                        <div class="popular__data">
                           <h2 class="popular__name">MOCHA COFFEE</h2>

                           <p class="popular__description">
                              Indulge in the simplicity of our delicious cold brew coffee.
                           </p>

                           <a href="#contact" class="button button-dark">Order now: Rp 25.000</a>
                        </div>
                     </article>
                  </div> 
               </div>
            </div>
         </section>

         <!--==================== ABOUT ====================-->
         <section class="about section" id="about">
            <div class="about__container container grid">
               <div class="about__data">
                  <h2 class="section__title">LEARN MORE <br> ABOUT US</h2>

                  <p class="about__description">
                     Welcome to StarCoffee, where coffee is pure passion. 
                     From bean to cup, we are dedicated to delivering 
                     excellence in every sip. Join us on a journey of 
                     flavor and quality, crafted with love to create the 
                     ultimate coffee experience.
                  </p>

                  <a href="#popular" class="button">The Best Coffees</a>
               </div>

               <div class="about__images">
                  <div class="about__shape"></div>
                  <img src="assets/img/leaf-img.png" alt="image" class="about__leaf-1">
                  <img src="assets/img/leaf-img.png" alt="image" class="about__leaf-2">
                  <img src="assets/img/about-coffee.png" alt="image" class="about__coffee">
               </div>
            </div>
         </section>

         <!--==================== PRODUCTS ====================-->
         <section class="products section" id="products">
            <h2 class="section__title">THE MOST <br> REQUESTED</h2>

            <?php if (isset($_SESSION['is_member']) && $_SESSION['is_member']): ?>
               <div class="member-promo-banner">
                  <i class="ri-vip-crown-fill"></i>
                  <span>Selamat! Anda mendapat diskon 10% untuk semua produk</span>
               </div>
            <?php endif; ?>

         <!--koneksinya-->
            <?php include 'koneksi.php'; ?>

            <div class="products__container container grid">
               <?php
               $sql = "SELECT Id_produk, Nama_produk, Deskripsi, Harga, Kategori, foto FROM tb_produk";
               $result = $koneksi->query($sql);

               if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                     echo '<article class="products__card">
                     <div class="products__images">
                        <div class="products__shape"></div>
                        <img src="assets/img/ice-img.png" alt="image" class="products__ice-1">
                        <img src="assets/img/ice-img.png" alt="image" class="products__ice-2">
                        <img src="assets/img/' . htmlspecialchars($row["foto"]) . '" alt="' . htmlspecialchars($row["Nama_produk"]) . '" class="products__coffee">
                     </div>
                     <div class="products__data">
                        <h3 class="products__Nama_produk">' . htmlspecialchars($row["Nama_produk"]) . '</h3>
                        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
                        <div class="products__price-button">
                           <span class="products__price">Rp ' . number_format((float)$row["Harga"], 0, ',', '.') . '</span>
                           <i class="fa-solid fa-plus add-to-cart" data-id="' . $row["Id_produk"] . '"></i>
                        </div>
                     </div>
                     </article>';
                  }
               } else {
                  echo "<p>Tidak ada menu yang tersedia saat ini.</p>";
               }
               $koneksi->close();
               ?>
            </div>

            </section>
            

         <!--==================== CONTACT ====================-->
         <section class="contact section" id="contact">
            <h2 class="section__title">CONTACT US</h2>

            <div class="contact__container container grid">
               <div class="contact__info grid">
                  <div>
                     <h3 class="contact__title">Write Us</h3>

                     <div class="contact__social">
                        <a href="https://api.whatsapp.com/send?phone=51123456789&text=Hello" target="_blank" class="contact__social-link">
                           <i class="ri-whatsapp-fill"></i>
                        </a>

                        <a href="https://m.me/bedimcode" target="_blank" class="contact__social-link">
                           <i class="ri-messenger-fill"></i>
                        </a>

                        <a href="https://t.me/telegram" target="_blank" class="contact__social-link">
                           <i class="ri-telegram-2-fill"></i>
                        </a>
                     </div>
                  </div>

                  <div>
                     <h3 class="contact__title">Location</h3>

                     <address class="contact__address">
                        Lima - Sun City - Peru <br>
                        Av. Moon #4321
                     </address>

                     <a href="https://maps.app.goo.gl/MAmMDxUBFXBSUzLH7" class="contact__map">
                        <i class="ri-map-pin-fill"></i>
                        <span>View On Map</span>
                     </a>
                  </div>
               </div>

               <div class="contact__info grid">
                  <div>
                     <h3 class="contact__title">Delivery</h3>

                     <address class="contact__address">
                        +00-987-7654-321 <br>
                        +11-012345

                     </address>
                  </div>
                  
                  <div>
                     <h3 class="contact__title">Attention</h3>

                     <address class="contact__address">
                        Monday - Saturday <br> 
                        9AM - 10PM
                     </address>
                  </div>
               </div>

               <div class="contact__images">
                  <div class="contact__shape"></div>
                  <img src="assets/img/contact-delivery.png" alt="image" class="contact__delivery">
               </div>
            </div>
         </section>
      </main>

      <!--==================== FOOTER ====================-->
      <footer class="footer">
         <div class="footer__container container grid">
            <div>
               <h3 class="footer__title">Social</h3>

               <div class="footer__social">
                  <a href="https://www.facebook.com/" target="blank" class="footer__social-link">
                     <i class="ri-facebook-circle-fill"></i>
                  </a>

                  <a href="https://www.instagram.com/" target="blank" class="footer__social-link">
                     <i class="ri-instagram-fill"></i>
                  </a>

                  <a href="https://twitter.com/" target="blank" class="footer__social-link">
                     <i class="ri-twitter-fill"></i>
                  </a>
               </div>
            </div>

            <div>
               <h3 class="footer__title">Payment Methods</h3>

               <div class="footer__pay">
                  <img src="assets/img/footer-card-1.png" alt="image" class="footer__pay-card">
                  <img src="assets/img/footer-card-2.png" alt="image" class="footer__pay-card">
                  <img src="assets/img/footer-card-3.png" alt="image" class="footer__pay-card">
                  <img src="assets/img/footer-card-4.png" alt="image" class="footer__pay-card">
               </div>
            </div>

            <div>
               <h3 class="footer__title">Subscribe For Discounts</h3>

               <form action="" class="footer__form">
                  <input type="email" placeholder="email" class="footer__input">
                  <button type="submit" class="footer__button button">Subscribe</button>
               </form>
            </div>
         </div>

         <span class="footer__copy">
            &#169; All Rights Reserved By StarCoffee
         </span>
      </footer>
         
      <!--========== SCROLL UP ==========-->
      <a href="#" class="scrollup" id="scroll-up">
         <i class="ri-arrow-up-line"></i>
      </a>
      <!--=============== SCROLLREVEAL ===============-->
      <script src="assets/js/scrollreveal.min.js"></script>

      <!--=============== SWIPER JS ===============-->
      <script src="assets/js/swiper-bundle.min.js"></script>

      <!--=============== MAIN JS ===============-->
      <script src="assets/js/main.js"></script>

      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script>
$(document).ready(function() {
    console.log('Add to cart script loaded!');
    
    // Handle click pada icon plus
    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const productId = $(this).data('id');
        console.log('Product ID clicked:', productId);
        
        // Kirim ke add-to-cart.php
        $.ajax({
            url: 'add-to-cart.php',
            type: 'POST',
            data: {
                product_id: productId
            },
            dataType: 'json',
            success: function(response) {
                console.log('Success response:', response);
                
                if (response.success) {
                    // Update cart count
                    $('#cart-count').text(response.total_items);
                    
                    // Beri visual feedback (icon berubah warna)
                    $(this).addClass('success-add');
                    setTimeout(() => {
                        $(this).removeClass('success-add');
                    }, 1000);
                    
                    // Alert
                    alert('Produk berhasil ditambahkan! (' + response.total_items + ' item di keranjang)');
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.error('Response:', xhr.responseText);
                alert('Error: Gagal menambahkan ke keranjang');
            }
        });
    });
    
    // Update cart count saat halaman load
    updateCartCount();
});

function updateCartCount() {
    $.ajax({
        url: 'cart_count.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#cart-count').text(response.total_items);
                console.log('Cart count updated:', response.total_items);
            }
        }
    });
}
</script>

<style>
/* Optional: tambahkan CSS ini untuk visual feedback */
.add-to-cart {
    cursor: pointer;
    transition: color 0.3s ease;
}

.add-to-cart:hover {
    color: #d4a574;
}

.add-to-cart.success-add {
    color: #51cf66;
}
</style>
      
   </body>
      
   </html>