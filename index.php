<?php
require_once 'config/server.php';
require_once './template/header.php';

$search = $_GET['search'] ?? '';
$query = "SELECT * FROM mahasiswa";
if ($search) {
  $search = $conn->real_escape_string($search);
  $query .= " WHERE Nim LIKE '%$search%' OR Nama LIKE '%$search%' OR Jurusan LIKE '%$search%'";
}
$result = $conn->query($query);
?>


<h1 class="mb-4">Daftar Mahasiswa</h1>

<form class="d-flex mb-3" role="search" method="GET">
  <input class="form-control me-2" type="search" placeholder="Cari berdasarkan NIM, Nama, atau Jurusan" aria-label="Search" name="search" value="<?= htmlspecialchars($search); ?>">
  <button class="btn btn-outline-success" type="submit">Cari</button>
</form>

<a href="create.php" class="btn btn-primary mb-3">Tambah Data Baru</a>
<!-- menampilkan data -->
<table class="table table-striped table-bordered mt-3">
  <thead class="table-dark">
    <tr class="text-center">
      <th scope="col">#</th>
      <th scope="col">NIM</th>
      <th scope="col">Nama</th>
      <th scope="col">Jurusan</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    if (mysqli_num_rows($result)) {
      $i = 1;
      while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($row["Nim"]) ?></td>
          <td><?= htmlspecialchars($row["Nama"]) ?></td>
          <td><?= htmlspecialchars($row["Jurusan"]) ?></td>
          <td class="text-center pe-4">
            <a href="edit.php?Nim=<?= $row['Nim']; ?>" class="btn btn-warning btn-sm">
              <i class="fas fa-edit"></i> Edit
            </a>
            <button
              class="btn btn-danger btn-sm btn-hapus"
              data-nim="<?= htmlspecialchars($row['Nim']); ?>"
              data-nama="<?= htmlspecialchars($row['Nama']); ?>">
              <i class="fas fa-trash"></i> Hapus
            </button>
          </td>
        </tr>
      <?php
      }
    } else { ?>
      <tr>
        <td colspan="5" class="text-center text-muted fst-italic">Data tidak tersedia</td>
      </tr>
    <?php } ?>
  </tbody>
</table>

<script>
  // Tangkap semua tombol hapus
  document.querySelectorAll('.btn-hapus').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const nim = this.dataset.nim;
      const nama = this.dataset.nama;

      Swal.fire({
        title: 'Hapus Data?',
        text: `Data mahasiswa "${nama}" akan dihapus permanen!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          // Arahkan ke delete.php setelah dikonfirmasi
          window.location.href = `delete.php?Nim=${encodeURIComponent(nim)}`;
        }
      });
    });
  });
</script>

<?php require_once './template/footer.php'; ?>