<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulir Pendaftaran - PPDB</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">SMK PGRI 2 PONOROGO</a>
      <a href="index.php" class="btn btn-outline-light btn-sm">← Kembali</a>
    </div>
  </nav>

  <div class="container my-5">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4 p-md-5">
        <h2 class="text-center mb-2">Formulir Pendaftaran Siswa Baru</h2>
        <p class="text-center text-muted mb-4">Isi data dengan benar dan lengkap</p>

        <!-- Alert global -->
        <div id="alertBox"></div>

        <form id="formPpdb" action="proses.php" method="POST" novalidate>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
              <div class="invalid-feedback">Nama wajib diisi (min. 3 karakter).</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">NISN <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="nisn" name="nisn" maxlength="10" required>
              <small id="pesanNisn" class="form-text"></small>
              <div class="invalid-feedback">NISN harus 10 digit angka.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
              <div class="invalid-feedback">Tempat lahir wajib diisi.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
              <div class="invalid-feedback">Tanggal lahir wajib diisi.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label d-block">Jenis Kelamin <span class="text-danger">*</span></label>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkL" value="Laki-laki" required>
                <label class="form-check-label" for="jkL">Laki-laki</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkP" value="Perempuan" required>
                <label class="form-check-label" for="jkP">Perempuan</label>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Nomor HP <span class="text-danger">*</span></label>
              <input type="tel" class="form-control" id="no_hp" name="no_hp" required>
              <div class="invalid-feedback">Nomor HP hanya boleh angka.</div>
            </div>

            <div class="col-12">
              <label class="form-label">Alamat <span class="text-danger">*</span></label>
              <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
              <div class="invalid-feedback">Alamat wajib diisi.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Asal Sekolah <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" required>
              <div class="invalid-feedback">Asal sekolah wajib diisi.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Pilihan Jurusan <span class="text-danger">*</span></label>
              <select class="form-select" id="jurusan" name="jurusan" required>
                <option value="">-- Pilih Jurusan --</option>
                <option value="RPL">RPL - Rekayasa Perangkat Lunak</option>
                <option value="TKJ">TKJ - Teknik Komputer dan Jaringan</option>
              </select>
              <div class="invalid-feedback">Jurusan wajib dipilih.</div>
              <small id="infoJurusan" class="form-text"></small>
            </div>
          </div>

          <div class="text-center mt-5">
            <button type="button" class="btn btn-secondary px-4 me-2" onclick="window.location.href='index.php'">Batal</button>
            <button type="button" class="btn btn-primary px-5" id="btnDaftar">Daftar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi -->
  <div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Konfirmasi Data Pendaftaran</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p class="text-muted small mb-3">Periksa kembali data di bawah. Jika sudah benar, klik <strong>Setuju & Kirim</strong>.</p>
          <table class="table table-bordered align-middle mb-0" id="tabelKonfirmasi"></table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Perbaiki Data</button>
          <button type="button" class="btn btn-success" id="btnKirim">Setuju & Kirim</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/script.js"></script>
</body>
</html>