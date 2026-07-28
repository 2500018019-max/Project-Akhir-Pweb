// ====== FUNGSI BANTUAN UNTUK LOCAL STORAGE ======
function getCart() {
    return JSON.parse(localStorage.getItem('cuppaCart')) || [];
}
function saveCart(cart) {
    localStorage.setItem('cuppaCart', JSON.stringify(cart));
}

// ====== LOGIKA HALAMAN UTAMA (INDEX.HTML) ======
const addButtons = document.querySelectorAll('.add-button');
const toastMessage = document.getElementById('toast');

if (addButtons.length > 0) {
    addButtons.forEach(button => {
        button.addEventListener('click', function() {
            const name = this.getAttribute('data-name');
            const price = parseInt(this.getAttribute('data-price'));
            const image = this.getAttribute('data-image');
            
            let cart = getCart();
            const existingItem = cart.find(item => item.name === name);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ name, price, image, quantity: 1 });
            }
            
            saveCart(cart);
            
            // Tampilkan pop-up toast "Item sudah masuk"
            toastMessage.classList.add('show');
            setTimeout(() => {
                toastMessage.classList.remove('show');
            }, 3000);
        });
    });
}

// ====== LOGIKA HALAMAN KERANJANG (CART.HTML) ======
const cartContainer = document.getElementById('cart-container');
const emptyState = document.getElementById('empty-state');
const floatingBar = document.getElementById('floating-bar');
const totalPriceDisplay = document.getElementById('total-price-display');
const btnPay = document.getElementById('btn-pay');
const successScreen = document.getElementById('success-screen');

function renderCartPage() {
    if (!cartContainer) return; // Hanya jalan jika di halaman cart.html
    
    let cart = getCart();
    cartContainer.innerHTML = '';
    
    if (cart.length === 0) {
        // Jika keranjang kosong
        emptyState.style.display = 'block';
        floatingBar.style.display = 'none';
        document.getElementById('header-order').style.display = 'none';
    } else {
        // Jika ada pesanan
        emptyState.style.display = 'none';
        floatingBar.style.display = 'flex';
        document.getElementById('header-order').style.display = 'block';
        
        let total = 0;
        
        cart.forEach((item, index) => {
            total += (item.price * item.quantity);
            
            // Format angka ke format 'K' (contoh: 10000 -> 10K)
            let formattedPrice = (item.price / 1000) + 'K';
            
            const card = document.createElement('div');
            card.classList.add('cart-item-card');
            card.innerHTML = `
                <img src="${item.image}" alt="${item.name}">
                <div class="cart-item-info">
                    <h3>${item.name}</h3>
                    <span>${formattedPrice}</span>
                </div>
                <div class="cart-item-actions">
                    <button class="btn-qty btn-minus" data-index="${index}">-</button>
                    <span>x${item.quantity}</span>
                    <button class="btn-qty btn-plus" data-index="${index}">+</button>
                </div>
            `;
            cartContainer.appendChild(card);
        });
        
        totalPriceDisplay.innerText = (total / 1000) + 'K';
        
        // Pasang event listener untuk tombol + dan -
        document.querySelectorAll('.btn-minus').forEach(btn => {
            btn.addEventListener('click', function() { updateQty(this.dataset.index, -1); });
        });
        document.querySelectorAll('.btn-plus').forEach(btn => {
            btn.addEventListener('click', function() { updateQty(this.dataset.index, 1); });
        });
    }
}

// Fungsi mengubah jumlah barang
function updateQty(index, change) {
    let cart = getCart();
    cart[index].quantity += change;
    
    if (cart[index].quantity <= 0) {
        cart.splice(index, 1); // Hapus item jika kuantitas jadi 0
    }
    
    saveCart(cart);
    renderCartPage(); // Render ulang tampilan
}

// Event Klik Bayar
if (btnPay) {
    btnPay.addEventListener('click', function() {
        successScreen.style.display = 'flex';
        floatingBar.style.display = 'none'; // Sembunyikan bar
        
        setTimeout(() => {
            localStorage.removeItem('cuppaCart'); // Kosongkan keranjang
            window.location.href = 'index.php'; // Pindah ke halaman utama
        }, 3000);
    });
}

// Jalankan render saat halaman dimuat
renderCartPage();

// ====== LOGIKA HALAMAN LOGIN (ACCOUNT.HTML) ======
/* const btnLogin = document.getElementById('btn-login');
const inputUsername = document.getElementById('username');
const inputPassword = document.getElementById('password');
const errorToast = document.getElementById('error-toast');

if (btnLogin) {
    btnLogin.addEventListener('click', function() {
        const usernameVal = inputUsername.value;
        const passwordVal = inputPassword.value;

        // Cek apakah username dan password sesuai dengan yang diminta
        if (usernameVal === 'admin_CUPPA' && passwordVal === 'admin_pw_CUPPA') {
            // Jika BERHASIL login, arahkan ke halaman dashboard admin (misal: admin.html)
            // Pastikan Anda sudah membuat atau akan membuat file admin.html ini
            window.location.href = 'admin.php'; 
        } else {
            // Jika GAGAL, tampilkan pop-up error dari atas
            errorToast.classList.add('show');
            
            // Hilangkan pop-up setelah 3 detik
            setTimeout(() => {
                errorToast.classList.remove('show');
            }, 3000);
        }
    });
}
 */

// ====== LOGIKA DASHBOARD ADMIN (ADMIN.HTML) ======
const btnShowAdd = document.getElementById('btn-show-add');
const addModal = document.getElementById('add-modal');
const closeModal = document.getElementById('close-modal');
const successToast = document.getElementById('success-toast');

// Tampilkan Modal
if (btnShowAdd) {
    btnShowAdd.addEventListener('click', function() {
        addModal.classList.add('show');
    });
}

// Tutup Modal lewat tombol silang (X)
if (closeModal) {
    closeModal.addEventListener('click', function() {
        addModal.classList.remove('show');
    });
}




// ====== LOGIKA EDIT MENU (ADMIN.HTML) ======
const editIcons = document.querySelectorAll('.icon-edit');
const editModal = document.getElementById('edit-modal');
const closeEditModal = document.getElementById('close-edit-modal');
const btnSaveEdit = document.getElementById('btn-save-edit');
const editToast = document.getElementById('edit-toast');

// 1. Tampilkan modal Edit saat SEMUA icon edit diklik
if (editIcons.length > 0) {
    editIcons.forEach(icon => {
        icon.addEventListener('click', function() {
            editModal.classList.add('show');
        });
    });
}

// 2. Tutup modal Edit lewat tombol silang (X)
if (closeEditModal) {
    closeEditModal.addEventListener('click', function() {
        editModal.classList.remove('show');
    });
}

// 3. Proses klik tombol "Simpan"
if (btnSaveEdit) {
    btnSaveEdit.addEventListener('click', function() {
        // Tutup modal edit
        editModal.classList.remove('show');
        
        // Munculkan notifikasi "Menu berhasil diedit"
        editToast.classList.add('show');
        
        // Hilangkan notifikasi setelah 3 detik
        setTimeout(() => {
            editToast.classList.remove('show');
        }, 3000);
    });
}


// ====== LOGIKA HAPUS MENU (ADMIN.HTML) ======
const deleteIcons = document.querySelectorAll('.icon-delete');
const deleteModal = document.getElementById('delete-modal');
const btnCancelDelete = document.getElementById('btn-cancel-delete');
const btnConfirmDelete = document.getElementById('btn-confirm-delete');
const deleteToast = document.getElementById('delete-toast');

// 1. Tampilkan modal konfirmasi saat SEMUA icon hapus (tempat sampah) diklik
if (deleteIcons.length > 0) {
    deleteIcons.forEach(icon => {
        icon.addEventListener('click', function() {
            deleteModal.classList.add('show');
        });
    });
}

// 2. Logika ketika karyawan klik "Batalkan"
if (btnCancelDelete) {
    btnCancelDelete.addEventListener('click', function() {
        // Hilangkan pop-up, tidak terjadi apa-apa
        deleteModal.classList.remove('show');
    });
}

// 3. Logika ketika karyawan klik "Ya, hapus menu"
if (btnConfirmDelete) {
    btnConfirmDelete.addEventListener('click', function() {
        // Hilangkan pop-up konfirmasi
        deleteModal.classList.remove('show');
        
        // Munculkan pop-up pesan sukses
        deleteToast.classList.add('show');
        
        // Hilangkan pop-up pesan sukses setelah 3 detik
        setTimeout(() => {
            deleteToast.classList.remove('show');
        }, 3000);
    });
}

// Fungsi untuk membuka modal hapus dan menyimpan ID
function bukaHapusModal(id) {
    const modal = document.getElementById('delete-modal');
    const btnConfirm = document.getElementById('btn-confirm-delete');
    
    modal.classList.add('show'); // Memunculkan modal
    
    // Saat tombol "Ya, hapus menu" diklik, arahkan ke URL hapus
    btnConfirm.onclick = function() {
        window.location.href = 'admin.php?hapus=' + id;
    };
}

// Tambahkan logika untuk menutup modal saat klik "Batalkan"
document.getElementById('btn-cancel-delete').addEventListener('click', function() {
    document.getElementById('delete-modal').classList.remove('show');
});


function openEditModal(id) {
    const modal = document.getElementById('edit-modal');
    modal.classList.add('show');

    // Mengambil data ke get_menu.php
    fetch('get_menu.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit-id-menu').value = data.id_menu;
            document.getElementById('edit-nama').value = data.nama_menu;
            document.getElementById('edit-harga').value = data.harga;
            document.getElementById('edit-desc').value = data.deskripsi;
            document.getElementById('edit-kat').value = data.kategori;
            document.getElementById('edit-stat').value = data.status;
        });
}

// ================= MENGATASI TOMBOL SILANG EDIT =================
const closeEditBtn = document.getElementById('close-edit-modal');
if (closeEditBtn) {
    closeEditBtn.addEventListener('click', function() {
        document.getElementById('edit-modal').classList.remove('show');
    });
}

// ================= MENGATASI TOMBOL BATALKAN HAPUS =================
const btnCancelDel = document.getElementById('btn-cancel-delete');
if (btnCancelDel) {
    btnCancelDel.addEventListener('click', function() {
        // Hilangkan pop-up konfirmasi hapus tanpa melakukan apa-apa
        document.getElementById('delete-modal').classList.remove('show');
    });
}