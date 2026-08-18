<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Assets/index.css">
    <link rel="stylesheet" href="../Assets/components.css">
    <link rel="stylesheet" href="../Assets/marketplace.css">

    <!-- Basic Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <!-- Filled Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons-filled.min.css" rel="stylesheet">
    <!-- Brand Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">
</head>

<body>

    <?php include 'navbar.php'; ?>


    <div class="container">
       
        <div class="market-container">

             <div class="search-bar">
               <input type="text" id="searchInput" placeholder="Search products...">
        </div>
     

        <div class="filters">
            <button class="filter-btn active" type="button">All</button>
            <button class="filter-btn" type="button"
                >Vegetables</button>
            <button class="filter-btn" type="button">Fruits</button>
                        <button class="filter-btn" type="button">Roots</button>

            <button class="filter-btn" type="button">Animals</button>
        </div>


        <div class="product-grid">
            <div class="product-card">
                <div class="product-img">
                    <img src="image-95.png" alt="Tomatoes">
                </div>
                <div class="product-name">Tomatoes</div>
                <div class="product-price">5000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="image-95.png" alt="Rice"></div>
                <div class="product-name">rice</div>
                <div class="product-price">25000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="image-95.png" alt="Cassava"></div>
                <div class="product-name">Cassava</div>
                <div class="product-price">10000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="image-95.png" alt="Beans"></div>
                <div class="product-name">beans</div>
                <div class="product-price">15000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="./images/ya.jpg" alt="Yams"></div>
                <div class="product-name">Yams</div>
                <div class="product-price">28000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="image-95.png" alt="Banana"></div>
                <div class="product-name">Banana</div>
                <div class="product-price">25000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="image-95.png" alt="Plantains"></div>
                <div class="product-name">Plantains</div>
                <div class="product-price">57000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="image-95.png" alt="Cocoyams"></div>
                <div class="product-name">Cocoyams</div>
                <div class="product-price">29000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class='product-img'><img src=image-95.png alt='Potatoes'></div>
                <div class='product-name'>Potatoes</div>
                <div class='product-price'>80000FCFA</div>
                <button class='contact-btn'>Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="image-95.png" alt="Garri"></div>
                <div class="product-name">Garri</div>
                <div class="product-price">75000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="image-95.png" alt="Sugarcanes"></div>
                <div class="product-name">Sugarcanes</div>
                <div class="product-price">40000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
            <div class="product-card">
                <div class="product-img"><img src="image-95.png" alt="Sweet yams"></div>
                <div class="product-name">Sweet yams</div>
                <div class="product-price">25000FCFA</div>
                <button class="contact-btn">Contact Seller</button>
            </div>
        </div>
        </div>
    </div>

     <script src="../scripts/marketplace.js"></script>
   

   <!-- FOOTER DESIGN -->

    <footer class="footer">

    <div class="footer-container">

        <!-- Brand -->
        <div class="footer-column brand-column">

            <div class="footer-logo">
                <i class="fas fa-seedling"></i>
                <span>AgriTech</span>
            </div>

            <p>
                Empowering agriculture through technology,
                collaboration, and innovation.
            </p>

            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>

        </div>


        <!-- Company -->
        <div class="footer-column">

            <h3>Company</h3>

            <a href="about.php">About Us</a>
            <a href="buyer-dashboard.php">Buyer</a>
            <a href="farm2.php">Farmer</a>
            <a href="contact.php">Contact Us</a>

        </div>


        <!-- Services -->
        <div class="footer-column">

            <h3>Services</h3>

            <a href="marketplace.php">Marketplace</a>
            <a href="experts.php">Experts</a>
            <a href="blog.php">Blog</a>

        </div>


        <!-- Support -->
        <div class="footer-column">

            <h3>Support</h3>

            <a href="../beckend/help.php">Help Center</a>
            <a href="../beckend/faq.php">FAQs</a>
            <a href="#">Privacy Policy</a>
            <a href="../beckend/terms.php">Terms & Conditions</a>

        </div>


        <!-- Newsletter -->
        <div class="footer-column newsletter">

            <h3>Stay Updated</h3>

            <p>
                Subscribe to receive agricultural news,
                expert tips, and platform updates.
            </p>

            <form>

                <input
                    type="email"
                    placeholder="Enter your email"
                    required
                >

                <button type="submit">
                    Subscribe
                </button>

            </form>

        </div>

    </div>


    <!-- Bottom Footer -->

    <div class="footer-bottom">

        <p>
            © 2026 Agri-Tech. All Rights Reserved.
        </p>

        <div>

            <a href="#">Privacy Policy</a>

            <span>|</span>

            <a href="../beckend/terms.php">Terms & Conditions</a>

        </div>

    </div>

</footer>
</body>

</html>