
<?php
include "koneksi.php";

// PROSES PENGURUSAN BERKAS
if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];

    $ktp = isset($_POST['ktp']) ? "Ada" : "Tidak";
    $kk = isset($_POST['kk']) ? "Ada" : "Tidak";
    $ijazah = isset($_POST['ijazah']) ? "Ada" : "Tidak";

    if ($ktp == "Ada" && $kk == "Ada" && $ijazah == "Ada") {
        $status = "Diterima";
        $keterangan = "OK";
        $pembayaran = 355000;
    } else {
        $status = "Belum Lengkap";
        $keterangan = "Tidak";
        $pembayaran = 0;
    }

    $sql = mysqli_prepare($conn,
        "INSERT INTO berkas
        (nama, ktp, kk, ijazah, status, keterangan, pembayaran)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $sql, "ssssssi",
        $nama, $ktp, $kk, $ijazah,
        $status, $keterangan, $pembayaran
    );

    mysqli_stmt_execute($sql);

    echo "Data berhasil disimpan!";
}
?>

<h2>Pengurusan Berkas Paspor</h2>

<form method="POST">

    Nama Pemohon:
    <input type="text" name="nama" required>
    <br><br>

    Kelengkapan Berkas:
    <br>
    <input type="checkbox" name="ktp"> KTP
    <br>
    <input type="checkbox" name="kk"> KK
    <br>
    <input type="checkbox" name="ijazah"> Ijazah/Akta
    <br><br>

    <button type="submit" name="simpan">
        Simpan
    </button>

</form>

<hr>

<h2>Data Pengurusan Berkas</h2>

<table border="1" cellpadding="5">

<tr>
    <th>Nama</th>
    <th>KTP</th>
    <th>KK</th>
    <th>Ijazah/Akta</th>
    <th>Status</th>
    <th>Keterangan</th>
    <th>Pembayaran</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM berkas");

while ($row = mysqli_fetch_assoc($data)) {
?>

<tr>
    <td><?= htmlspecialchars($row['nama']) ?></td>
    <td><?= $row['ktp'] ?></td>
    <td><?= $row['kk'] ?></td>
    <td><?= $row['ijazah'] ?></td>
    <td><?= $row['status'] ?></td>
    <td><?= $row['keterangan'] ?></td>
    <td><?= $row['pembayaran'] ?></td>
</tr>

<?php } ?>

</table>
