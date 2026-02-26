<?php
include 'connection.php';

$id = $_GET['id'];

$stmt = $connection->prepare("SELECT * FROM mahasiswa WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if(isset($_POST['update'])){
    $stmt = $connection->prepare("UPDATE mahasiswa SET npm=?, nama=?, jurusan=? WHERE id=?");
    $stmt->execute([
        $_POST['npm'],
        $_POST['nama'],
        $_POST['jurusan'],
        $id
    ]);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Mahasiswa</title>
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
    <h2>Edit Data Mahasiswa</h2>
    <form method="POST">
        <input type="text" name="npm" value="<?= $data['npm'] ?>" required>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
        <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" required>
        <button type="submit" name="update">Update</button>
    </form>
    <a href="index.php">← Kembali</a>
</div>

</body>
</html>