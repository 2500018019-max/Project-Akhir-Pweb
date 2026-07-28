<?php
session_start();
include 'koneksi.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUPPA</title>
    <link rel="icon" type="image/svg+xml" href="assets/logo-favicon.svg">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="sidebar">
            <img src="assets/coffee-true.svg" alt="logo" class="logo">

            <!-- ========================================== ORDER DRINK -->
            <div class="option-drink">
                <p class="label">Drink</p>
                <a href="index.php" class="option">
                    <img src="assets/coffee.svg" alt="manual">
                    <p>
                        Manual Coffee
                    </p>

                </a>
                <!-- ============ ORDER SNACK -->
                <p class="label">Snack</p>
                <div class="option-drink">
                    <a href="bites.php" class="option">
                        <img src="assets/snack.svg" alt="snack">
                        <p>
                            Bites & Treats
                        </p>

                    </a>
                </div>

                <!-- ============ KERANJANG -->
                <p class="label">Order</p>
                <div class="option-drink">
                    <a href="cart.php" class="option">
                        <img src="assets/cart.svg" alt="keranjang">
                        <p>
                            Keranjang
                        </p>

                    </a>
                </div>
                <hr>
                <!-- ============ ACCOUNT -->
                <div class="option-drink">
                    <a href="account.php" class="option">
                        <img src="assets/profile.svg" alt="account">
                        <p>
                            Account
                        </p>

                    </a>
                </div>
            </div>
        </div>


        <!--==================== ====================== MAIN CONTENT -->
        <div class="main-side">
            <div class="title-side">
                <h2>Bites & Treats</h2>
                <!-- <p>6 Products</p> -->
            </div>

            <div class="card-side">
                <?php
                // Mengambil data dari database KHUSUS kategori 'Minuman'
                $query = mysqli_query($conn, "SELECT * FROM menu WHERE kategori = 'Makanan' ORDER BY id_menu DESC");

                if (mysqli_num_rows($query) > 0) {
                    while ($row = mysqli_fetch_assoc($query)) {
                        $isHabis = ($row['status'] == 'Habis');
                ?>
                <!-- Struktur Kartu Menu Dinamis -->
                <div class="card <?= $isHabis ? 'sold-out' : ''; ?>">
                    <div class="image-wrapper">
                        <img src="assets/<?= htmlspecialchars($row['gambar']); ?>"
                            alt="<?= htmlspecialchars($row['nama_menu']); ?>" class="card-image">
                        <div class="overlay-text">Sold out</div>
                    </div>

                    <div class="card-content">
                        <h2 class="card-title"><?= htmlspecialchars($row['nama_menu']); ?></h2>
                        <p class="card-desc"><?= htmlspecialchars(substr($row['deskripsi'], 0, 80)) . '...'; ?></p>
                        <div class="card-footer">
                            <span class="card-price"><?= htmlspecialchars($row['harga'] / 1000); ?>K</span>

                            <?php if ($isHabis): ?>
                            <!-- Tombol mati jika status Habis -->
                            <button class="add-button" disabled style="opacity: 0.5; cursor: not-allowed;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </button>
                            <?php else: ?>
                            <!-- Tombol Add to Cart aktif -->
                            <button class="add-button" data-name="<?= htmlspecialchars($row['nama_menu']); ?>"
                                data-price="<?= htmlspecialchars($row['harga']); ?>"
                                data-image="assets/<?= htmlspecialchars($row['gambar']); ?>">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php 
                    } 
                } else {
                    echo '<p style="text-align: center; width: 100%; color: #706053;">Belum ada menu minuman yang tersedia.</p>';
                }
                ?>
            </div>

        </div>
    </div>

    <!-- =================================== POP-UP -->
    <div id="toast" class="toast">
        <div class="toast-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="4"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <span class="toast-text">Item sudah masuk ke Daftar Pesanan</span>
    </div>

    <script src="script.js"></script>
</body>

</html>