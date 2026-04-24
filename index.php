<?php
session_start();

// 1. INISIALISASI KERANJANG
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 2. LOGIKA TAMBAH KE KERANJANG
if (isset($_POST['add_to_cart'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    
    $_SESSION['cart'][] = [
        'name' => $product_name,
        'price' => $product_price
    ];
    header("Location: index.php?page=shop&status=success");
    exit();
}

// 3. LOGIKA HAPUS ITEM
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: index.php?page=cart");
    exit();
}

// 4. PENENTUAN HALAMAN
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LVN WORLD | Modern Streetwear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');

        /* RESET & GENERAL STYLE */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: #fff; color: #000; overflow-x: hidden; }
        a { text-decoration: none; color: inherit; }

        /* HEADER PERBAIKAN POSISI */
        header {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            padding: 0 5%; 
            background: #fff; 
            position: sticky; 
            top: 0; 
            z-index: 1000;
            border-bottom: 1px solid #f0f0f0;
            height: 80px; /* Tinggi tetap agar sejajar sempurna */
        }
        
        /* Membagi header jadi 3 bagian sama besar untuk memastikan Nav benar-benar di tengah */
        .header-left, .header-right {
            flex: 1;
            display: flex;
            align-items: center;
        }
        .header-right { justify-content: flex-end; }
        .header-center { flex: 2; display: flex; justify-content: center; }

        .logo { font-weight: 900; font-size: 24px; letter-spacing: -1px; white-space: nowrap; }
        
        nav a { 
            margin: 0 20px; 
            font-weight: 700; 
            text-transform: uppercase; 
            font-size: 13px; 
            color: #000; 
            transition: 0.3s; 
            position: relative;
        }
        
        nav a:hover, nav a.active { color: #ff4500; }
        
        /* Indikator Aktif (Opsional: Garis bawah) */
        nav a.active::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            background: #ff4500;
            bottom: -5px;
            left: 0;
        }

        .cart-icon { position: relative; font-size: 20px; }
        .cart-count { 
            position: absolute; top: -10px; right: -12px; 
            background: #ff4500; color: #fff; font-size: 10px; 
            padding: 2px 6px; border-radius: 50%; font-weight: 900;
        }

        /* HERO PREMIUM */
        .hero-premium {
            height: 85vh; width: 100%; 
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            text-align: center; background-color: #fff;
        }
        .hero-tagline { font-size: 14px; font-weight: 800; letter-spacing: 5px; text-transform: uppercase; margin-bottom: 15px; color: #ff4500; }
        .hero-premium h1 { font-size: clamp(3rem, 10vw, 8rem); font-weight: 900; line-height: 0.8; text-transform: uppercase; letter-spacing: -4px; margin-bottom: 30px; }
        .hero-premium h1 span { display: block; -webkit-text-stroke: 2px #000; color: transparent; }
        .btn-cta { display: inline-block; background: #000; color: #fff; padding: 18px 45px; font-size: 14px; font-weight: 900; text-transform: uppercase; border: 2px solid #000; transition: 0.4s; }
        .btn-cta:hover { background: transparent; color: #000; }

        /* SHOP SECTION */
        .shop-header { text-align: center; padding: 80px 0 50px; }
        .shop-header h2 { font-size: 45px; font-weight: 900; text-transform: uppercase; margin-top: 10px; }
        
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
            gap: 50px; 
            padding: 0 10% 100px; 
            max-width: 1400px; 
            margin: 0 auto; 
        }

        .product-card { width: 100%; max-width: 350px; background: #fff; transition: 0.3s; text-align: left; }
        
        .image-container { 
            width: 100%; 
            aspect-ratio: 1 / 1; 
            background: #f9f9f9; 
            overflow: hidden; 
            border-radius: 8px; 
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .image-container img { width: 90%; height: 90%; object-fit: contain; transition: 0.5s; }
        .product-card:hover .image-container img { transform: scale(1.05); }

        .product-info h3 { font-size: 16px; font-weight: 800; margin: 10px 0 5px; text-transform: uppercase; }
        .price { font-weight: 400; color: #555; margin-bottom: 20px; font-size: 14px; }

        .btn-add-bag { 
            width: 100%; background: #000; color: #fff; border: 1px solid #000; 
            padding: 15px; font-weight: 900; text-transform: uppercase; 
            font-size: 12px; cursor: pointer; transition: 0.3s; 
        }
        .btn-add-bag:hover { background: #333; }

        /* CONTACT SECTION */
        .contact-section-wrapper { padding: 80px 5%; background-color: #fafafa; min-height: 85vh; display: flex; justify-content: center; align-items: center; }
        .contact-card-premium { display: flex; flex-wrap: wrap; width: 100%; max-width: 1100px; background: #fff; border-radius: 30px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1); }
        .info-panel-black { flex: 1; background: #0b0b0b; color: #fff; padding: 60px; min-width: 350px; display: flex; flex-direction: column; justify-content: center; }
        .info-panel-black h2 { font-size: 50px; font-weight: 900; line-height: 1.0; text-transform: uppercase; margin-bottom: 20px; }
        .info-panel-black p { margin-bottom: 40px; opacity: 0.7; font-size: 14px; }
        .contact-detail-item { display: flex; align-items: center; margin-bottom: 20px; }
        .icon-box { width: 40px; height: 40px; background: rgba(255, 255, 255, 0.1); border-radius: 10px; display: flex; justify-content: center; align-items: center; margin-right: 15px; }
        .form-panel-white { flex: 1.3; padding: 60px; min-width: 350px; }
        .input-box { margin-bottom: 25px; }
        .input-box label { display: block; font-size: 11px; font-weight: 800; text-transform: uppercase; color: #999; margin-bottom: 8px; }
        .input-box input, .input-box textarea { width: 100%; padding: 12px 0; border: none; border-bottom: 2px solid #f0f0f0; outline: none; transition: 0.3s; }
        .input-box input:focus { border-bottom-color: #000; }
        .btn-send { width: 100%; padding: 18px; background: #000; color: #fff; border: none; border-radius: 12px; font-weight: 900; text-transform: uppercase; cursor: pointer; }
        .social-row { display: flex; gap: 15px; margin-top: 30px; }
        .social-icon { width: 45px; height: 45px; border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: #fff; transition: 0.3s; }
        .social-icon:hover { background: #fff; color: #000; }

        /* CART PAGE */
        .cart-container { max-width: 800px; margin: 50px auto; padding: 0 5%; min-height: 60vh; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid #eee; }
        .btn-wa-checkout { display: block; width: 100%; background: #25D366; color: #fff; text-align: center; padding: 20px; font-weight: 900; margin-top: 30px; border-radius: 10px; }

        footer { text-align: center; padding: 40px; background: #000; color: #fff; font-size: 12px; }

        @media (max-width: 768px) {
            header { height: auto; padding: 20px 5%; flex-direction: column; gap: 15px; }
            .header-left, .header-center, .header-right { flex: none; width: 100%; justify-content: center; }
            nav a { margin: 0 10px; font-size: 11px; }
            .hero-premium h1 { font-size: 4rem; letter-spacing: -2px; }
        }
    </style>
</head>
<body>

    <header>
        <div class="header-left">
            <div class="logo">LVN WORLD</div>
        </div>
        
        <div class="header-center">
            <nav>
                <a href="index.php?page=home" class="<?= $page == 'home' ? 'active' : '' ?>">Home</a>
                <a href="index.php?page=shop" class="<?= $page == 'shop' ? 'active' : '' ?>">Shop</a>
                <a href="index.php?page=contact" class="<?= $page == 'contact' ? 'active' : '' ?>">Contact</a>
            </nav>
        </div>

        <div class="header-right">
            <a href="index.php?page=cart" class="cart-icon">
                <i class="fa-solid fa-cart-shopping"></i>
                <?php if(count($_SESSION['cart']) > 0): ?>
                    <span class="cart-count"><?= count($_SESSION['cart']) ?></span>
                <?php endif; ?>
            </a>
        </div>
    </header>

    <main>
        <?php if ($page == 'home'): ?>
            <section class="hero-premium">
                <div class="hero-content">
                    <p class="hero-tagline">Established 2026</p>
                    <h1>LVN<span>WORLD</span></h1>
                    <p style="max-width: 600px; margin: -10px auto 40px; opacity: 0.6; font-weight: 500;">
                        Redefining modern streetwear through minimalist design and premium quality garments.
                    </p>
                    <a href="index.php?page=shop" class="btn-cta">Explore Collection</a>
                </div>
            </section>

        <?php elseif ($page == 'shop'): ?>
            <div class="shop-header">
                <p style="color:#ff4500; font-weight:800; letter-spacing:2px;">NEW SEASON 2026</p>
                <h2>Catalogue</h2>
            </div>

            <div class="product-grid">
                <?php
                $products = [
                    ['name' => 'LVN Bubble Tee Black/Pink', 'price' => '125.000', 'cat' => 'T-Shirt', 'img' => 'WhatsApp Image 2026-04-24 at 12.48.09.jpeg'],
                ];

                foreach ($products as $p): ?>
                    <div class="product-card">
                        <div class="image-container">
                            <img src="<?= $p['img'] ?>" alt="<?= $p['name'] ?>">
                        </div>
                        <div class="product-info">
                            <span style="font-size:10px; color:#888; font-weight:800;"><?= $p['cat'] ?></span>
                            <h3><?= $p['name'] ?></h3>
                            <p class="price">Rp <?= $p['price'] ?></p>
                            
                            <form method="POST">
                                <input type="hidden" name="product_name" value="<?= $p['name'] ?>">
                                <input type="hidden" name="product_price" value="<?= $p['price'] ?>">
                                <button type="submit" name="add_to_cart" class="btn-add-bag">Add To Bag</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php elseif ($page == 'cart'): ?>
            <div class="cart-container">
                <h2 style="font-weight: 900; text-transform: uppercase; margin-bottom: 30px;">Shopping Bag</h2>
                
                <?php if (empty($_SESSION['cart'])): ?>
                    <p>Tas belanja Anda kosong. <a href="index.php?page=shop" style="color: #ff4500;">Belanja sekarang.</a></p>
                <?php else: 
                    $total = 0;
                    $wa_text = "Halo LVN WORLD, saya ingin memesan:\n\n";
                    
                    foreach ($_SESSION['cart'] as $index => $item): 
                        $total += (int)str_replace('.', '', $item['price']);
                        $wa_text .= "- " . $item['name'] . " (Rp " . $item['price'] . ")\n";
                    ?>
                        <div class="cart-item">
                            <div>
                                <h4><?= $item['name'] ?></h4>
                                <p style="font-weight: 900;">Rp <?= $item['price'] ?></p>
                            </div>
                            <a href="index.php?remove=<?= $index ?>" style="color: red; font-size: 12px; font-weight: 800;">REMOVE</a>
                        </div>
                    <?php endforeach; 
                    
                    $wa_text .= "\nTotal: Rp " . number_format($total, 0, ',', '.') . "\n\nMohon info detail pembayarannya.";
                    $wa_link = "https://wa.me/6281234567890?text=" . urlencode($wa_text);
                    ?>
                    
                    <div style="margin-top: 40px; border-top: 2px solid #000; padding-top: 20px;">
                        <h3 style="display: flex; justify-content: space-between;">
                            <span>TOTAL</span>
                            <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                        </h3>
                        <a href="<?= $wa_link ?>" target="_blank" class="btn-wa-checkout">
                            <i class="fa-brands fa-whatsapp"></i> CHECKOUT VIA WHATSAPP
                        </a>
                    </div>
                <?php endif; ?>
            </div>

        <?php elseif ($page == 'contact'): ?>
            <div class="contact-section-wrapper">
                <div class="contact-card-premium">
                    <div class="info-panel-black">
                        <h2>Get In<br>Touch.</h2>
                        <p>Butuh bantuan? Hubungi kami melalui kontak di bawah ini.</p>
                        
                        <div class="contact-details">
                            <div class="contact-detail-item">
                                <div class="icon-box"><i class="fa-solid fa-location-dot"></i></div>
                                <span>Kota Tasikmalaya, Indonesia</span>
                            </div>
                            <div class="contact-detail-item">
                                <div class="icon-box"><i class="fa-solid fa-envelope"></i></div>
                                <span>care@lvnworld.com</span>
                            </div>
                            <div class="contact-detail-item">
                                <div class="icon-box"><i class="fa-solid fa-phone"></i></div>
                                <span>+6287737687886</span>
                            </div>
                        </div>

                         <div class="social-row">
                    <a href="https://www.instagram.com/official_lvnworld" target="_blank" class="social-icon">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://www.facebook.com/lvnworld.id" target="_blank" class="social-icon">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.tiktok.com/@lvnworld" target="_blank" class="social-icon">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                </div>
                    </div>

                    <div class="form-panel-white">
                        <form action="" method="POST">
                            <div class="input-box">
                                <label>Full Name</label>
                                <input type="text" placeholder="Nama Lengkap" required>
                            </div>
                            <div class="input-box">
                                <label>Email Address</label>
                                <input type="email" placeholder="email@toko.com" required>
                            </div>
                            <div class="input-box">
                                <label>Message</label>
                                <textarea rows="4" placeholder="Apa yang ingin Anda tanyakan?"></textarea>
                            </div>
                            <button type="submit" class="btn-send">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>© 2026 LVN WORLD OFFICIAL. DESIGNED FOR THE NEXT GEN.</p>
    </footer>

</body>
</html>