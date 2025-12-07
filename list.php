<h1>List Data Buku Tamu</h1>
    <a href = 'index.php?page=create' class = "btn btn-dark">Input Buku Tamu</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama</th>
                <th scope="col">Email</th>
                <th scope="col">Komentar</th>
                <th scope="col">Waktu</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            require 'koneksi.php';
            $tampil = $db->query("SELECT * FROM tamu");
            $no=1;
            //looping data tamu
            while($data = mysqli_fetch_assoc($tampil)){
            ?>
                <tr>
                    <th scope="row"><?= $no++ ?></th>
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['email'] ?></td>
                    <td><?= $data['komentar'] ?></td>
                    <td><?= $data['date_created'] ?></td>
                    <td>
                        <a href="proses.php?aksi=hapus&id=<?= $data['id'] ?>" class="btn btn-primary" name="Delete" >Delete</a>
                        <a href="index.php?id=<?php echo $data['id'] ?>&page=update" class="btn btn-secondary"">Edit</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>