<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php require_once "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
</head>

<body>

<h1>Tambah Anggota</h1>

<form action="prosesanggota.php" method="POST">

Nama:
<input type="text" name="nama">
<br><br>

NIM:
<input type="text" name="nim_nip">
<br><br>

Jurusan:
<input type="text" name="jurusan_prodi">
<br><br>

No Telp:
<input type="text" name="no_telepon">
<br><br>

<button type="submit">Simpan</button>

</form>

</body>
</html>