<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // samakan dengan nama input di index.php
    $nama_produk   = $_POST['nama_tas'];  
    $harga         = $_POST['harga'];
    $password      = $_POST['password_admin'];
    $kategori      = $_POST['kategori'];

    // checkbox -> array, jadi digabung string
    $bahan         = isset($_POST['bahan']) ? implode(", ", $_POST['bahan']) : "";

    // stok dari select
    $stok          = $_POST['stok'];

    // textarea
    $deskripsi     = $_POST['deskripsi'];

    // simpan ke database
    $sql = "INSERT INTO produk (nama_produk, harga, password_admin, kategori, bahan, varian, deskripsi) 
            VALUES ('$nama_produk', '$harga', '$password', '$kategori', '$bahan', '$stok', '$deskripsi')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<h3>Produk berhasil disimpan!</h3>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// tampilkan daftar produk
$result = mysqli_query($conn, "SELECT id, nama_produk, harga, kategori, varian, bahan, deskripsi FROM produk");

echo "<h2>Daftar Produk</h2>";
echo "<table border='1' cellpadding='8'>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Bahan</th>
            <th>Deskripsi</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['nama_produk']."</td>
            <td>".$row['harga']."</td>
            <td>".$row['kategori']."</td>
            <td>".$row['varian']."</td>
            <td>".$row['bahan']."</td>
            <td>".$row['deskripsi']."</td>
          </tr>";
}
echo "</table>";
?>
