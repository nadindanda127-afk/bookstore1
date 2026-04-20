<form method="POST">
    Nama: <input type="text" name="nama"><br>
    Pesan: <textarea name="pesan"></textarea><br>
    <button name="kirim">Kirim</button>
</form>

<?php
include "../config/koneksi.php";

if(isset($_POST['kirim'])){
    mysqli_query($conn, "INSERT INTO contact VALUES('', '$_POST[nama]','$_POST[pesan]')");
    echo "Pesan terkirim!";
}
?>