<?php
echo "<h2>FORM PENDAFTARAN</h2>";
?>
 
<form method="post">
<input type="text" name="nama" placeholder="Nama Lengkap">
<input type="email" name="email" placeholder="Email">
<input type="text" name="alamat" placeholder="Alamat">
<input type="date" name="tgl_lahir">
<input type="tel" name="hp" placeholder="No. HP">
<button type="submit" name="submit">simpan</button>
</form>

<?php
if (isset($_POST['submit'])) {
    
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['hp'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $email = $_POST['email'];

} else {
    echo"tidak ada data yang dikirim";
}
?>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Alamat</th>
        <th>Tanggal Lahir</th>
        <th>No. HP</th>
    </tr>
    <tr>
        <td><?php echo isset($nama) ? htmlspecialchars($nama) : ''; ?></td>
        <td><?php echo isset($email) ? htmlspecialchars($email) : ''; ?></td>
        <td><?php echo isset($alamat) ? htmlspecialchars($alamat) : ''; ?></td>
        <td><?php echo isset($tgl_lahir) ? htmlspecialchars($tgl_lahir) : ''; ?></td>
        <td><?php echo isset($hp) ? htmlspecialchars($hp) : ''; ?></td>
    </tr>
</table>
