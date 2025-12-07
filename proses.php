<?php
//include, require
require 'koneksi.php';

//Create data
if(isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];
    
    $query = "INSERT INTO tamu(nama,email,komentar) VALUES ('$nama','$email','$komentar')";
    
    $sql = $db->query($query); //eksekusi query
    
    if($sql){
        header("location:index.php?page=bukutamu");
    } else{
        echo "Gagal Menyimpan Data! <br>";
    }
} 

//Update
if (isset($_POST['Update'])) {
    
    $id = $_GET['id'];
    $update = $db->query("UPDATE tamu SET nama='$_POST[nama]', email='$_POST[email]', komentar='$_POST[komentar]' WHERE id = $id");
    if ($update) {
        header("Location:index.php?page=bukutamu");
    } else {
        echo "Maaf, data gagal diubah ";
    }
}

//delete
if(isset($_GET['aksi']) == 'hapus') {
    $id = $_GET['id'];
    
    $hapus = $db->query("DELETE FROM tamu WHERE id = $id");
    
    if ($hapus) {
        header("location:index.php?page=bukutamu");
    } else {
        echo "Gagal Menghapus Data";
    }
}
?>

