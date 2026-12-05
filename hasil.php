<?php
include 'koneksi.php';

$nisn = $_GET['nisn'] ?? '';
if ($nisn === '') {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM pendaftaran WHERE nisn = ?");
$stmt->bind_param("s", $nisn);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "Data pendaftaran tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Pendaftaran - PPDB</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- NAVBAR (Akan hilang saat di-print) -->
  <nav class="navbar navbar-expand-lg navbar-dark d-print-none">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">SMK PGRI 2 PONOROGO</a>
      <a href="index.php" class="btn btn-outline-light btn-sm">← Beranda</a>
    </div>
  </nav>

  <div class="container my-5">
    <div class="card shadow-lg mx-auto" style="max-width: 720px;">
      <div class="card-body text-center p-4 p-md-5" id="areaCetak">
        
        <!-- HEADER KHUSUS PRINT (Muncul hanya saat di-print) -->
        <div class="d-none d-print-block mb-4 border-bottom border-dark pb-3">
          <h3 class="fw-bold mb-1">SMK PGRI 2 PONOROGO</h3>
          <p class="mb-0 text-muted">Penerimaan Peserta Didik Baru (PPDB) 2025/2026</p>
        </div>

        <!-- IKON SVG BARU (Elegan & Beranimasi) -->
        <div class="status-icon d-print-none mx-auto">
          <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
          </svg>
        </div>

        <h2 class="fw-bold mt-3">Pendaftaran Berhasil!</h2>
        <p class="text-muted d-print-none">Data kamu telah tersimpan di database.</p>
        
        <p class="d-none d-print-block text-start mt-3">Bukti Pendaftaran ini sah dan dikeluarkan secara otomatis oleh sistem.</p>

        <table class="table table-bordered mt-4 text-start align-middle">
          <tr><th class="w-25">Nama Lengkap</th><td><?= htmlspecialchars($data['nama_lengkap']) ?></td></tr>
          <tr><th>NISN</th><td><?= htmlspecialchars($data['nisn']) ?></td></tr>
          <tr><th>Tempat, Tanggal Lahir</th><td><?= htmlspecialchars($data['tempat_lahir']) ?>, <?= htmlspecialchars($data['tanggal_lahir']) ?></td></tr>
          <tr><th>Jenis Kelamin</th><td><?= htmlspecialchars($data['jenis_kelamin']) ?></td></tr>
          <tr><th>Asal Sekolah</th><td><?= htmlspecialchars($data['asal_sekolah']) ?></td></tr>
          <tr><th>Jurusan</th><td><span class="badge bg-primary"><?= htmlspecialchars($data['jurusan']) ?></span></td></tr>
          <tr><th>Tanggal Daftar</th><td><?= htmlspecialchars($data['tanggal_daftar']) ?></td></tr>
        </table>

        <div class="alert alert-info mt-4 text-start d-print-none">
          <strong>Simpan halaman ini</strong> sebagai bukti pendaftaran. Terima kasih telah mendaftar di SMK PGRI 2 Ponorogo!
        </div>

        <!-- TOMBOL AKSI (Akan hilang saat di-print) -->
        <div class="mt-4 d-print-none">
          <a href="index.php" class="btn btn-secondary px-4 me-2">← Beranda</a>
          <button onclick="window.print()" class="btn btn-primary px-4">🖨️ Unduh Bukti (PDF)</button>
        </div>

        <!-- TANDA TANGAN KHUSUS PRINT -->
        <div class="d-none d-print-block mt-5 text-end">
          <p class="mb-5">Ponorogo, <?= date('d F Y') ?><br>Panitia PPDB,</p>
          <p class="fw-bold mt-4">( .................................. )</p>
        </div>

      </div>
    </div>
  </div>

</body>
</html>