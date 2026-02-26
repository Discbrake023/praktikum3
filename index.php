<?php
include 'connection.php';
$data = $connection->query("SELECT * FROM mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Daftar Mahasiswa</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Segoe UI;}
body{
    background:linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.container{
    background:white;
    width:95%;
    max-width:1000px;
    padding:30px;
    border-radius:15px;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
}
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.btn{
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
    font-weight:500;
    font-size:14px;
}
.btn-primary{background:#667eea;color:white;}
.btn-primary:hover{background:#5563c1;}
table{
    width:100%;
    border-collapse:collapse;
}
thead{
    background:#667eea;
    color:white;
}
th,td{
    padding:12px;
    text-align:center;
}
tbody tr{
    border-bottom:1px solid #eee;
}
tbody tr:hover{
    background:#f4f6ff;
}
.action{
    padding:6px 10px;
    border-radius:6px;
    font-size:12px;
    text-decoration:none;
}
.edit{background:#ffc107;color:black;}
.delete{background:#dc3545;color:white;}
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Daftar Mahasiswa</h2>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; foreach($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['npm'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['jurusan'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="action edit">Edit</a>
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="action delete" onclick="return confirm('Yakin hapus data?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>