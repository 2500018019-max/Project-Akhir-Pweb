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
            <div class="title-side" id="header-order">
                <h2>Daftar Order</h2>
            </div>

            <!-- Tempat Item Keranjang -->
            <div id="cart-container" class="cart-list-container">
                <!-- Akan diisi otomatis oleh JS -->
            </div>

            <!-- Tampilan Jika Kosong -->
            <div id="empty-state" class="empty-state" style="display: none;">
                <h1>Daftar kosong</h1>
                <p>Belum ada item yang pesan nih</p>
            </div>

            <!-- Floating Bar Total Harga -->
            <div id="floating-bar" class="floating-bar" style="display: none;">
                <div class="total-info">
                    <span>Total :</span>
                    <span id="total-price-display">0K</span>
                </div>
                <button id="btn-pay" class="btn-pay">Bayar</button>
            </div>
        </div>
    </div>


    <!-- =================================== POP-UP -->
    <!-- Tampilan Layar Penuh Pembayaran Berhasil -->
    <div id="success-screen" class="success-screen" style="display: none;">
        <div class="success-content">
            <h1>Pembayaran berhasil</h1>
            <p>Dimohon tunggu sebentar, Pesanan segera dibuat</p>
            <img src="assets/barista.svg" alt="Barista" class="barista-img">
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>