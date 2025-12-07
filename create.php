
<h1>Input Buku Tamu</h1>
<form action="proses.php" method="post">
    <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" placeholder="Full Name" name="nama">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" placeholder="name@example.com" name="email">
    </div>
    <div class="mb-3">
        <label for="komentar" class="form-label">Komentar</label>
        <textarea class="form-control" id="komentar" rows="3" name="komentar"></textarea>
    </div>
    <div class="d-flex gap-2">
        <input type="submit" class="btn btn-dark btn-sm" name="submit">
        <input type="reset" class="btn btn-secondary btn-sm" name="reset">
        <a href = 'index.php?page=bukutamu' class = "btn btn-dark btn-sm ms-auto">Lihat Data</a>
    </div>
</form>

