<?php
include 'connection.php';

if(isset($_POST['simpan'])){
    $stmt = $connection->prepare("INSERT INTO mahasiswa (npm,nama,jurusan) VALUES (?,?,?)");
    $stmt->execute([
        $_POST['npm'],
        $_POST['nama'],
        $_POST['jurusan']
    ]);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Mahasiswa</title>
<style>
body{
    font-family:Segoe UI;
    background:linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.card{
    background:white;
    padding:35px;
    border-radius:15px;
    width:400px;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
}
h2{text-align:center;margin-bottom:25px;}
input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#667eea;
    color:white;
    font-weight:600;
    cursor:pointer;
}
button:hover{background:#5563c1;}
a{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#667eea;
}
</style>
</head>
<body>

<div class="card">
    <h2>Tambah Data Mahasiswa</h2>
    <form method="POST">
        <input type="text" name="npm" placeholder="Masukkan NPM" required>
        <input type="text" name="nama" placeholder="Masukkan Nama" required>
        <input type="text" name="jurusan" placeholder="Masukkan Jurusan" required>
        <button type="submit" name="simpan">Simpan</button>
    </form>
    <a href="index.php">← Kembali</a>
</div>

</body>
</html>