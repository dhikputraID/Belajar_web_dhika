<?php
    include 'koneksi.php';
    
    $id_edit = $_GET['id'];
    
    $query = "SELECT * FROM users WHERE id_user = $id_edit";
    $hasil = mysqli_query($koneksi, $query);
    
    $data_lama = mysqli_fetch_assoc($hasil);
?>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data User</title>
</head>
<body style="font-family: Arial; margin: 40px;">
    <h2>Form Edit Pengguna</h2>
    <form action="proses_edit.php" method="POST">
      
        <input type="hidden" name="input_id" id="input_id" value="<?php echo $data_lama['id_user']; ?>">
        
        <label>Username: </label><br>
        <input type="text" name="input_username" id="input_username" value="<?php echo $data_lama['username']; ?>" required><br><br>
        
        <label>Password (Ketik ulang jika ingin diubah): </label><br>
        <input type="text" name="input_password" id="input_password" value="<?php echo $data_lama['password']; ?>" required><br><br>
        
        <label>Role: </label><br>
        <select name="input_role" id="input_role">
            <option value="<?php echo $data_lama['role']; ?>"><?php echo $data_lama['id_user']; ?> (Data Lama) </option>
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
        </select><br><br>
        
        <button type="submit">Update Data</button>
        <a href="data_users.php">Batal</a>
    </form>
</body>
</html>
