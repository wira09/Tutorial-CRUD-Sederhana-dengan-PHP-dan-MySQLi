<?php
require_once 'config/server.php';
require_once './template/header.php';

$row = [
  'Nim'     => '',
  'Nama'    => '',
  'Jurusan' => ''
];

$status  = '';
$message = '';

// Ambil data berdasarkan NIM
if (isset($_GET['Nim'])) {
  $nim  = $_GET['Nim'];
  $sql  = "SELECT * FROM mahasiswa WHERE Nim = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $nim);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
  } else {
    die("Data dengan NIM $nim tidak ditemukan");
  }
} else {
  die("Parameter NIM tidak ditemukan");
}

// Proses update data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nim     = $conn->real_escape_string(trim($_POST['nim']));
  $nama    = $conn->real_escape_string(trim($_POST['nama']));
  $jurusan = $conn->real_escape_string(trim($_POST['jurusan']));

  $sql  = "UPDATE mahasiswa SET Nama=?, Jurusan=? WHERE Nim=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sss", $nama, $jurusan, $nim);

  if ($stmt->execute()) {
    header("Location: index.php");
    exit();
  } else {
    $status  = 'danger';
    $message = 'Gagal memperbarui data: ' . $conn->error;
  }
}
?>

<div class="container mt-4" style="max-width: 600px;">

  <?php if ($status !== ''): ?>
    <div class="alert alert-<?= $status ?> alert-dismissible fade show" role="alert">
      <?= $message ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
      <h4 class="mb-0"><i class="fas fa-user-edit me-2"></i>Edit Data Mahasiswa</h4>
    </div>
    <div class="card-body">
      <form method="POST" action="">
        <div class="mb-3">
          <label for="nim" class="form-label fw-semibold">NIM</label>
          <input type="text" class="form-control bg-light" id="nim" name="nim"
            value="<?= htmlspecialchars($row['Nim']); ?>" required readonly>
          <small class="text-muted">NIM tidak dapat diubah</small>
        </div>
        <div class="mb-3">
          <label for="nama" class="form-label fw-semibold">Nama</label>
          <input type="text" class="form-control" id="nama" name="nama"
            value="<?= htmlspecialchars($row['Nama']); ?>" required>
        </div>
        <div class="mb-3">
          <label for="jurusan" class="form-label fw-semibold">Jurusan</label>
          <input type="text" class="form-control" id="jurusan" name="jurusan"
            value="<?= htmlspecialchars($row['Jurusan']); ?>" required>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-warning w-100">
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