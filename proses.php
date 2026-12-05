<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: form.php");
    exit;
}

// Ambil data
$nama   = trim($_POST['nama_lengkap'] ?? '');
$nisn   = trim($_POST['nisn'] ?? '');
$tmpat  = trim($_POST['tempat_lahir'] ?? '');
$tgl    = $_POST['tanggal_lahir'] ?? '';
$jk     = $_POST['jenis_kelamin'] ?? '';
$alamat = trim($_POST['alamat'] ?? '');
$asal   = trim($_POST['asal_sekolah'] ?? '');
$hp     = trim($_POST['no_hp'] ?? '');
$jur    = $_POST['jurusan'] ?? '';

// Validasi server
$error = [];
if ($nama === '' || $tmpat === '' || $tgl === '' || $jk === '' ||
    $alamat === '' || $asal === '' || $hp === '' || $jur === '') {
    $error[] = "Semua field wajib diisi!";
}
if (!preg_match('/^[0-9]{10}$/', $nisn)) {
    $error[] = "NISN harus 10 digit angka!";
}
if (!preg_match('/^[0-9]+$/', $hp)) {
    $error[] = "Nomor HP hanya boleh berisi angka!";
}
if (!in_array($jur, ['RPL', 'TKJ'])) {
    $error[] = "Jurusan tidak valid!";
}

// Cek duplikat NISN
if (empty($error)) {
    $cek = $conn->prepare("SELECT id FROM pendaftaran WHERE nisn = ?");
    $cek->bind_param("s", $nisn);
    $cek->execute();
    $cek->store_result();
    if ($cek->num_rows > 0) {
        $error[] = "NISN <strong>$nisn</strong> sudah terdaftar! Gunakan NISN lain.";
    }
    $cek->close();
}

// Kalau ada error → tampilkan halaman error yang udah di-styling
if (!empty($error)) {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Terjadi Kesalahan - PPDB</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body class="bg-light">
      <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
          <a class="navbar-brand fw-bold" href="index.php">SMK PGRI 2 PONOROGO</a>
          <a href="index.php" class="btn btn-outline-light btn-sm">← Beranda</a>
        </div>
      </nav>

      <div class="container my-5">
        <div class="card shadow-lg border-0 mx-auto" style="max-width: 600px;">
          <div class="card-body text-center p-4 p-md-5">
            <div class="mb-3" style="font-size: 64px; line-height: 1;">⚠️</div>
            <h2 class="fw-bold text-danger mb-3">Terjadi Kesalahan</h2>
            <p class="text-muted">Mohon periksa kembali data pendaftaran kamu:</p>
            
            <div class="alert alert-danger text-start mt-4">
              <ul class="mb-0 ps-3">
                <?php foreach ($error as $e) echo "<li class='mb-1'>$e</li>"; ?>
              </ul>
            </div>

            <a href="form.php" class="btn btn-primary mt-4 px-4">← Kembali ke Formulir</a>
          </div>
        </div>
      </div>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
    exit;
}

// Simpan pakai prepared statement
$stmt = $conn->prepare(
  "INSERT INTO pendaftaran
  (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssssssss", $nama, $nisn, $tmpat, $tgl, $jk, $alamat, $asal, $hp, $jur);

if ($stmt->execute()) {
    header("Location: hasil.php?nisn=" . urlencode($nisn));
    exit;
} else {
    echo "Gagal menyimpan data: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>