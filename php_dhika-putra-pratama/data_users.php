<?php
    include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna Sistem</title>
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
            margin-top: 20px;
            align-content: center;
            margin-left: auto;
            margin-right: auto;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #1a237e;
            color: white;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Daftar Pengguna Sistem RPL</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
        <?php
            // Mengambil semua data dari tabel 'users'
            $query = "SELECT * FROM users";
            
            // Jembatan koneksi
            $hasil = mysqli_query($koneksi, $query);
            
            // Bongkar datanya satu per satu menggunakan WHILE loop
            while ($baris = mysqli_fetch_assoc($hasil)) {
        ?>
        <tr>
            <td><?php echo $baris['id_user']; ?></td>
            <td><?php echo $baris['username']; ?></td>
            <td><?php echo $baris['role']; ?></td>
            <td>
                <!-- Tombol Edit -->
                <a href="edit_user.php?id=<?php echo $baris['id_user']; ?>">Edit</a>
                
                <!-- Tombol Hapus -->
                <a href="hapus.php?id=<?php echo $baris['id_user']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>