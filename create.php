<?php
require_once 'config/server.php';
require_once './template/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nim = $_POST['nim'];
  $nama = $_POST['nama'];
  $jurusan = $_POST['jurusan'];

  // Pengecekan duplikasi NIM
  $check_sql = "SELECT * FROM mahasiswa WHERE nim = ?";
  $stmt_check = $conn->prepare($check_sql);
  $stmt_check->bind_param("s", $nim);
  $stmt_check->execute();
  $result_check = $stmt_check->get_result();

  if ($result_check->num_rows > 0) {
    // NIM sudah ada
    echo '<div class="alert alert-danger mt-4 mx-auto" style="max-width: 600px;" role="alert">
            Error: NIM ' . htmlspecialchars($nim) . ' sudah terdaftar!
          </div>';
  } else {
    // Query to insert data into the database
    // Menggunakan prepared statement untuk keamanan
    $sql = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)";
    $stmt_insert = $conn->prepare($sql);
    $stmt_insert->bind_param("sss", $nim, $nama, $jurusan);

    if ($stmt_insert->execute()) {
      echo "Data berhasil ditambahkan";
      header("Location: index.php"); // Redirect to index page after successful insertion
      exit(); // Penting untuk menghentikan eksekusi script setelah redirect
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $stmt_insert->close();
  }
  $stmt_check->close();
}
?>


<div class="container mt-4" style="max-width: 600px;">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Tambah Data Mahasiswa</h4>
    </div>
    <div class="card-body">
      <form method="POST" action="">
        <div class="mb-3">
          <label for="nim" class="form-label fw-semibold">NIM</label>
          <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM" required>
        </div>
        <div class="mb-3">
          <label for="nama" class="form-label fw-semibold">Nama</label>
          <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama" required>
        </div>
        <div class="mb-3">
          <label for="jurusan" class="form-label fw-semibold">Jurusan</label>
          <input type="text" class="form-control" id="jurusan" name="jurusan" placeholder="Masukkan Jurusan" required>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-save me-1"></i> Simpan
          </button>
          <a href="index.php" class="btn btn-secondary w-100">
            <i class="fas fa-arrow-left me-1"></i> Kembali
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once './template/footer.php'; ?>