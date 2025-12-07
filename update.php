<?php
require 'koneksi.php';

$edit = $db->query("SELECT * FROM tamu WHERE id=$_GET[id]");
$data = mysqli_fetch_array($edit);
?>

    <h1>Edit Data Buku Tamu</h1>
    <form method="post" action="proses.php?id=<?php echo $_GET['id'] ?>">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" value="<?php echo $data['nama']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="text" class="form-control" name="email" value="<?php echo $data['email']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Komentar</label>
            <textarea class="form-control" name="komentar" rows="4"><?php echo $data['komentar']; ?></textarea>
        </div>

        <input type="submit" name="Update" class="btn btn-dark btn-sm" value="Update">
        <a href="index.php?page=bukutamu" class="btn btn-secondary btn-sm">Kembali</a>
    

