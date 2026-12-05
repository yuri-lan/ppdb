document.addEventListener("DOMContentLoaded", function () {
  const form        = document.getElementById("formPpdb");
  const btnDaftar   = document.getElementById("btnDaftar");
  const btnKirim    = document.getElementById("btnKirim");
  const nama        = document.getElementById("nama_lengkap");
  const nisn        = document.getElementById("nisn");
  const jurusan     = document.getElementById("jurusan");
  const infoJurusan = document.getElementById("infoJurusan");
  const pesanNisn   = document.getElementById("pesanNisn");
  const alertBox    = document.getElementById("alertBox");

  // 1. ONCHANGE (Dropdown Jurusan)
  jurusan.addEventListener("change", function () {
    if (this.value === "RPL") {
      infoJurusan.innerText = "Kamu memilih RPL - Rekayasa Perangkat Lunak";
      infoJurusan.style.color = "#0f2742"; // Navy
    } else if (this.value === "TKJ") {
      infoJurusan.innerText = "Kamu memilih TKJ - Teknik Komputer dan Jaringan";
      infoJurusan.style.color = "#0f2742";
    } else {
      infoJurusan.innerText = "";
    }
  });

  // 2. ONINPUT (Validasi Nama)
  nama.addEventListener("input", function () {
    if (this.value.trim().length < 3) {
      this.classList.add("is-invalid");
      this.classList.remove("is-valid");
    } else {
      this.classList.remove("is-invalid");
      this.classList.add("is-valid");
    }
  });

  // 3. ONKEYUP (Cek NISN 10 digit)
  nisn.addEventListener("keyup", function () {
    const val = this.value;
    if (!/^[0-9]*$/.test(val)) {
      this.value = val.replace(/[^0-9]/g, "");
    }
    const len = this.value.length;
    if (len === 0) {
      pesanNisn.innerText = "";
    } else if (len !== 10) {
      pesanNisn.innerText = "NISN harus 10 digit (" + len + "/10)";
      pesanNisn.style.color = "red";
    } else {
      pesanNisn.innerText = "✓ NISN valid";
      pesanNisn.style.color = "green";
    }
  });

  // 4. ONSUBMIT (Cegah kirim kalau gak valid)
  form.addEventListener("submit", function (e) {
    if (!validasiForm()) {
      e.preventDefault();
      e.stopPropagation();
      tampilkanAlert("danger", "Periksa kembali data yang belum valid!");
    }
  });

  // 5. ONCLICK (Tombol Daftar -> Munculin Modal)
  btnDaftar.addEventListener("click", function () {
    console.log("Tombol daftar diklik!"); // Buat ngecek di console
    
    if (!validasiForm()) {
      tampilkanAlert("danger", "Data belum lengkap / tidak valid. Periksa kembali!");
      return;
    }
    
    tampilkanKonfirmasi();
    
    // Pastikan Bootstrap Modal ada
    var modalElement = document.getElementById("modalKonfirmasi");
    var modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
    modal.show();
  });

  // ONCLICK (Tombol Kirim di dalam Modal)
  btnKirim.addEventListener("click", function () {
    form.submit(); 
  });

  // FUNGSI VALIDASI
  function validasiForm() {
    let valid = true;
    form.querySelectorAll(".form-control, .form-select").forEach(el => {
      el.classList.remove("is-invalid");
    });

    if (nama.value.trim().length < 3) { nama.classList.add("is-invalid"); valid = false; }
    if (!/^[0-9]{10}$/.test(nisn.value)) { nisn.classList.add("is-invalid"); valid = false; }
    
    const tempat = document.getElementById("tempat_lahir");
    if (tempat.value.trim() === "") { tempat.classList.add("is-invalid"); valid = false; }
    
    const tgl = document.getElementById("tanggal_lahir");
    if (tgl.value === "") { tgl.classList.add("is-invalid"); valid = false; }
    
    const jk = document.querySelector('input[name="jenis_kelamin"]:checked');
    if (!jk) { valid = false; }
    
    const alamat = document.getElementById("alamat");
    if (alamat.value.trim() === "") { alamat.classList.add("is-invalid"); valid = false; }
    
    const asal = document.getElementById("asal_sekolah");
    if (asal.value.trim() === "") { asal.classList.add("is-invalid"); valid = false; }
    
    const hp = document.getElementById("no_hp");
    if (!/^[0-9]+$/.test(hp.value)) { hp.classList.add("is-invalid"); valid = false; }
    
    if (jurusan.value === "") { jurusan.classList.add("is-invalid"); valid = false; }

    return valid;
  }

  // FUNGSI TAMPILKAN KONFIRMASI
  function tampilkanKonfirmasi() {
    const jk = document.querySelector('input[name="jenis_kelamin"]:checked');
    const jkValue = jk ? jk.value : "-"; // Biar gak error kalau belum milih

    const rows = [
      ["Nama Lengkap", nama.value],
      ["NISN", nisn.value],
      ["Tempat Lahir", document.getElementById("tempat_lahir").value],
      ["Tanggal Lahir", document.getElementById("tanggal_lahir").value],
      ["Jenis Kelamin", jkValue],
      ["Alamat", document.getElementById("alamat").value],
      ["Asal Sekolah", document.getElementById("asal_sekolah").value],
      ["Nomor HP", document.getElementById("no_hp").value],
      ["Jurusan", jurusan.value]
    ];
    let html = "";
    rows.forEach(r => {
      html += `<tr><th class="w-25">${r[0]}</th><td>${r[1]}</td></tr>`;
    });
    document.getElementById("tabelKonfirmasi").innerHTML = html;
  }

  // FUNGSI ALERT
  function tampilkanAlert(type, msg) {
    alertBox.innerHTML = `
      <div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>`;
    alertBox.scrollIntoView({ behavior: "smooth" });
  }
});