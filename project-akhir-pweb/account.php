<?php
session_start();
include 'koneksi.php';

$error = false; // Variabel penanda jika login gagal

// Jika tombol login ditekan
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Mencari data admin di database
    $query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    // Jika data ditemukan (login benar)
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['admin_logged_in'] = true; // Set sesi login
        header("Location: admin.php"); // Alihkan ke halaman admin
        exit;
    } else {
        // Jika data tidak ditemukan (login salah)
        $error = true;
    }
}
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
        <!-- Main Content -->
        <div class="main-side login-wrapper">
            <!-- Form menggunakan class login-container yang sekarang sudah diflexkan di CSS -->
            <form action="" method="POST" class="login-container">
                <img src="assets/logo-admin.svg" alt="logo" class="login-logo">
                <h1 class="login-title">Silahkan Login</h1>

                <div class="input-group">
                    <label for="username">Nama :</label>
                    <input type="text" id="username" name="username" class="login-input" autocomplete="off" required>
                </div>

                <div class="input-group">
                    <label for="password">Password :</label>
                    <input type="password" id="password" name="password" class="login-input" required>
                </div>

                <button type="submit" name="login" class="btn-login">Login</button>
            </form>
        </div>
    </div>


    <!-- =================================== POP-UP -->
    <div id="error-toast" class="toast error-toast">
        <div class="toast-icon error-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"
                stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </div>
        <span class="toast-text">Nama atau password salah</span>
    </div>

    <script src="script.js"></script>
    <?php if ($error): ?>
    <script>
    const errorToast = document.getElementById('error-toast');
    errorToast.classList.add('show');
    setTimeout(() => {
        errorToast.classList.remove('show');
    }, 3000);
    </script>
    <?php endif; ?>
</body>

</html>