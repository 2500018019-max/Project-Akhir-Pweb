<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: account.php");
    exit;
}
include 'koneksi.php';

// Proses jika tombol Tambah ditekan
if (isset($_POST['tambah_menu'])) {
    $nama = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $desc = $_POST['deskripsi'];
    $kat = $_POST['kategori'];
    $stat = $_POST['status'];

    // Untuk saat ini kita simpan nama file gambarnya dulu
    $gambar = $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], 'assets/' . $gambar);

    $query = "INSERT INTO menu (nama_menu, harga, deskripsi, kategori, status, gambar) 
              VALUES ('$nama', '$harga', '$desc', '$kat', '$stat', '$gambar')";

    if (mysqli_query($conn, $query)) {
        header("Location: admin.php?success=1");
        exit;
    }
}

// Proses Hapus Menu
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM menu WHERE id_menu = '$id'");
    header("Location: admin.php?deleted=1");
    exit;
}

if (isset($_POST['edit_menu'])) {
    $id = $_POST['id_menu'];
    $nama = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $desc = $_POST['deskripsi'];
    
    // 1. Tambahkan penangkapan data kategori dan status
    $kat = $_POST['kategori'];
    $stat = $_POST['status'];

    // 2. Cek apakah ada file gambar baru yang diunggah
    $gambar = $_FILES['gambar']['name'];
    
    if ($gambar != "") {
        // JIKA KARYAWAN MENGGANTI GAMBAR:
        // Pindahkan file gambar baru ke folder assets
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'assets/' . $gambar);
        
        // Lakukan query UPDATE lengkap dengan gambar
        mysqli_query($conn, "UPDATE menu SET nama_menu='$nama', harga='$harga', deskripsi='$desc', kategori='$kat', status='$stat', gambar='$gambar' WHERE id_menu='$id'");
    } else {
        // JIKA KARYAWAN TIDAK MENGGANTI GAMBAR (Membiarkan kosong):
        // Lakukan query UPDATE tanpa mengubah kolom gambar
        mysqli_query($conn, "UPDATE menu SET nama_menu='$nama', harga='$harga', deskripsi='$desc', kategori='$kat', status='$stat' WHERE id_menu='$id'");
    }
    
    header("Location: admin.php?edited=1");
    exit;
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


        <!--========================================== MAIN CONTENT -->
        <!-- Main Content: Dashboard -->
        <div class="main-side">
            <div class="admin-header">
                <h1 class="admin-title">Daftar Menu</h1>
                <button id="btn-show-add" class="btn-outline">+ Tambah Menu</button>
            </div>

            <!-- Tabel Daftar Menu -->
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Desc</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Mengambil data dari database
                    $query = mysqli_query($conn, "SELECT * FROM menu ORDER BY id_menu DESC");

                    if (mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_menu']); ?></td>
                        <td><?= htmlspecialchars($row['gambar']); ?></td>
                        <td><?= htmlspecialchars(substr($row['deskripsi'], 0, 20)) . '...'; ?></td>
                        <td><?= htmlspecialchars($row['harga'] / 1000); ?>K</td>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td><?= htmlspecialchars($row['status']); ?></td>
                        <td class="action-icons">
                            <!-- Link Hapus -->
                            <a href="#" class="btn-action icon-delete"
                                onclick="bukaHapusModal(<?= $row['id_menu']; ?>);" aria-label="Hapus Menu">
                                <img src="assets/trash.svg" alt="Delete Icon">
                            </a>

                            <!-- Tombol Edit -->
                            <a href="#" class="btn-action icon-edit" onclick="openEditModal(<?= $row['id_menu']; ?>);"
                                aria-label="Edit Menu">
                                <img src="assets/edit.svg" alt="Edit Icon">
                            </a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="7" style="text-align: center;">Belum ada data menu.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>


    <!-- =================================== POP-UP MODAL FORM TAMBAH -->
    <form id="add-modal" class="modal-overlay" action="" method="POST" enctype="multipart/form-data">
        <div class="modal-box" style="width: 600px;">
            <button type="button" id="close-modal" class="close-btn">✖</button>
            <h2>Tambah Menu</h2>

            <div class="modal-row">
                <div class="input-group">
                    <label>Nama Menu</label>
                    <input type="text" name="nama_menu" class="login-input" required>
                </div>
                <div class="input-group">
                    <label>Harga</label>
                    <input type="number" name="harga" class="login-input" required>
                </div>
            </div>

            <div class="input-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="login-input" rows="3" required></textarea>
            </div>

            <div class="modal-row">
                <div class="input-group">
                    <label>Category</label>
                    <select name="kategori" class="login-input">
                        <option value="Minuman">Minuman</option>
                        <option value="Makanan">Makanan</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Status</label>
                    <select name="status" class="login-input">
                        <option value="Masih">Masih</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
            </div>

            <div class="input-group">
                <label>Gambar Produk</label>
                <input type="file" name="gambar" class="login-input" accept="image/*" required>
            </div>

            <button type="submit" name="tambah_menu" class="btn-login">Tambah</button>
        </div>
    </form>

    <!-- =================================== POP-UP MODAL FORM EDIT -->
    <form id="edit-modal" class="modal-overlay" action="admin.php" method="POST" enctype="multipart/form-data">
        <div class="modal-box" style="width: 600px;">
            <input type="hidden" name="id_menu" id="edit-id-menu">
            <button type="button" id="close-edit-modal" class="close-btn">✖</button>
            <h2>Edit Menu</h2>

            <div class="modal-row">
                <div class="input-group">
                    <label>Nama Menu</label>
                    <input type="text" name="nama_menu" id="edit-nama" class="login-input" required>
                </div>
                <div class="input-group">
                    <label>Harga</label>
                    <input type="number" name="harga" id="edit-harga" class="login-input" required>
                </div>
            </div>

            <div class="input-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" id="edit-desc" class="login-input" rows="3" required></textarea>
            </div>

            <div class="modal-row">
                <div class="input-group">
                    <label>Category</label>
                    <select name="kategori" id="edit-kat" class="login-input">
                        <option value="Minuman">Minuman</option>
                        <option value="Makanan">Makanan</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Status</label>
                    <select name="status" id="edit-stat" class="login-input">
                        <option value="Masih">Masih</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
            </div>

            <div class="input-group">
                <label>Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" class="login-input" accept="image/*">
                <small style="color: #706053; margin-top: 8px;">*Biarkan kosong jika tidak ingin mengubah gambar
                    produk.</small>
            </div>

            <button type="submit" name="edit_menu" class="btn-login" style="margin-top: 20px;">Simpan</button>
        </div>
    </form>


    <!-- =================================== TOAST SUCCESS (EDIT MENU) -->
    <div id="edit-toast" class="toast">
        <div class="toast-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="4"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <!-- Teks berubah sesuai prototipe -->
        <span class="toast-text">Menu berhasil diedit</span>
    </div>

    <!-- =================================== POP-UP MODAL KONFIRMASI HAPUS -->
    <div id="delete-modal" class="modal-overlay">
        <!-- Menggunakan max-width yang lebih kecil agar sesuai dengan prototipe -->
        <div class="modal-box" style="text-align: center; max-width: 500px;">
            <h2 style="margin-bottom: 40px; font-size: 28px;">Yakin Ingin menghapus menu?</h2>

            <!-- Flex container untuk menjejerkan tombol -->
            <div style="display: flex; gap: 20px; justify-content: center;">
                <button id="btn-cancel-delete" class="btn-outline"
                    style="flex: 1; padding: 16px; font-size: 18px;">Batalkan</button>
                <button id="btn-confirm-delete" class="btn-login"
                    style="flex: 1; margin-top: 0; padding: 16px; font-size: 18px;">Ya, hapus menu</button>
            </div>
        </div>
    </div>

    <!-- =================================== TOAST SUCCESS (HAPUS MENU) -->
    <div id="delete-toast" class="toast">
        <div class="toast-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="4"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <span class="toast-text">Menu berhasil dihapus</span>
    </div>

    <!-- =================================== TOAST SUCCESS (TAMBAH MENU) -->
    <div id="success-toast" class="toast">
        <div class="toast-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="4"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <span class="toast-text">Menu berhasil ditambah</span>
    </div>

    <script src="script.js"></script>
</body>

</html>