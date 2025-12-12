<?php
// Pastikan skrip hanya berjalan jika formulir dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    echo "<h1>Data Input Berhasil Diterima:</h1>";
    echo "<hr>";

    // --- Fungsi Bantuan ---
    // Mengambil dan membersihkan data dari $_POST
    function getInput($fieldName) {
        if (isset($_POST[$fieldName])) {
            $data = $_POST[$fieldName];
            $data = trim($data);
            $data = htmlspecialchars($data);
            return $data;
        }
        return "N/A (Tidak Diisi)";
    }
    // ----------------------


    // ===========================================
    // 1. Mengambil Data Input Teks dan Select
    // ===========================================

    echo "<h2>Detail Produk dan Pembayaran:</h2>";
    echo "<ul>";
    echo "<li><strong>Nama Produk:</strong> " . getInput('name') . "</li>";
    echo "<li><strong>Deskripsi:</strong> " . getInput('description') . "</li>";
    echo "<li><strong>Nomor Rekening:</strong> " . getInput('accountNumber') . "</li>";
    echo "<li><strong>Bank:</strong> " . getInput('bank') . "</li>";
    echo "<li><strong>Nama Pemilik Rekening:</strong> " . getInput('accountHolder') . "</li>";
    
    // Penanganan khusus untuk angka
    $amount = (float)getInput('transactionAmount');
    echo "<li><strong>Jumlah Transaksi:</strong> Rp " . number_format($amount, 0, ',', '.') . "</li>";
    echo "</ul>";

    // ===========================================
    // 2. Mengambil Data Checkbox dan Kontak
    // ===========================================
    
    // Checkbox hanya akan ada di $_POST jika dicentang
    $sendToMobile = isset($_POST['sendToMobilePhone']) ? 'Ya' : 'Tidak';
    $sendToEmail = isset($_POST['sendToEmail']) ? 'Ya' : 'Tidak';

    echo "<h2>Opsi Konfirmasi dan Kontak:</h2>";
    echo "<ul>";
    echo "<li><strong>Kirim ke Ponsel:</strong> " . $sendToMobile . "</li>";
    echo "<li><strong>Kirim ke Email:</strong> " . $sendToEmail . "</li>";
    echo "<li><strong>Nomor Ponsel:</strong> " . getInput('mobileNumber') . "</li>";
    echo "<li><strong>Email:</strong> " . getInput('email') . "</li>";
    echo "</ul>";

    // ===========================================
    // 3. Mengambil Data File Upload
    // ===========================================

    echo "<h2>Informasi File Upload:</h2>";

    if (isset($_FILES['product-image']) && $_FILES['product-image']['error'] === UPLOAD_ERR_OK) {
        // Jika file berhasil diupload ke lokasi sementara
        echo "<ul>";
        echo "<li><strong>Status Upload:</strong> ✅ Berhasil diunggah ke server sementara</li>";
        echo "<li><strong>Nama File:</strong> " . $_FILES['product-image']['name'] . "</li>";
        echo "<li><strong>Tipe File:</strong> " . $_FILES['product-image']['type'] . "</li>";
        echo "<li><strong>Ukuran File:</strong> " . number_format($_FILES['product-image']['size'] / 1024, 2) . " KB</li>";
        echo "</ul>";
        
        // CATATAN: Untuk menyimpan file secara permanen, Anda perlu menjalankan move_uploaded_file()
        // dan memastikan folder 'uploads/' ada.
        
    } elseif (isset($_FILES['product-image']) && $_FILES['product-image']['error'] === UPLOAD_ERR_NO_FILE) {
        echo "<p>Tidak ada file gambar yang diupload.</p>";
    } else {
        echo "<p style='color: red;'>❌ Terjadi kesalahan saat upload gambar (Error Code: " . (isset($_FILES['product-image']) ? $_FILES['product-image']['error'] : 'Unknown') . ").</p>";
    }

} else {
    // Jika halaman diakses langsung tanpa submit
    echo "<h2>Akses Ditolak.</h2>";
    echo "<p>Silakan isi dan kirim formulir melalui halaman HTML.</p>";
}
?>