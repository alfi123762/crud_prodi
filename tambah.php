<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Prodi</title>
</head>
<body>
    <h2>Tambah Data Program Studi</h2>
    <form method="post" action="">
        <label>Prodi/Jurusan:</label><br>
        <input type="text" name="prodi_jurusan"><br>
        <label>Kode Prodi:</label><br>
        <input type="text" name="kode_prodi"><br>
        <label>Status:</label><br>
        <select name="status">
            <option value="aktif">Aktif</option>
            <option value="tidak aktif">Tidak Aktif</option>
        </select><br>
        <label>Jenjang:</label><br>
        <input type="text" name="jenjang"><br>
        <label>Kaprodi:</label><br>
        <input type="text" name="kaprodi"><br>
        <label>Fakultas:</label><br>
        <input type="text" name="fakultas"><br><br>
        <input type="submit" name="submit" value="Simpan">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $prodi_jurusan = $_POST['prodi_jurusan'];
        $kode_prodi = $_POST['kode_prodi'];
        $status = $_POST['status'];
        $jenjang = $_POST['jenjang'];
        $kaprodi = $_POST['kaprodi'];
        $fakultas = $_POST['fakultas'];

        $query = "INSERT INTO prodi (prodi_jurusan, kode_prodi, status, jenjang, kaprodi, fakultas)
                  VALUES ('$prodi_jurusan', '$kode_prodi', '$status', '$jenjang', '$kaprodi', '$fakultas')";

        mysqli_query($koneksi, $query);
        header("Location: index.php");
    }
    ?>
</body>
</html>
