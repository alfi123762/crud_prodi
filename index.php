<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Program Studi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>📘 Data Program Studi</h2>

    <div style="text-align:center; margin-bottom:20px;">
        <a href="tambah.php"><button>+ Tambah Data</button></a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Prodi/Jurusan</th>
            <th>Kode Prodi</th>
            <th>Status</th>
            <th>Jenjang</th>
            <th>Kaprodi</th>
            <th>Fakultas</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM prodi");
        if (mysqli_num_rows($data) == 0) {
            echo "<tr><td colspan='8' style='text-align:center; color:gray;'>Belum ada data prodi</td></tr>";
        } else {
            while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?php echo $d['id']; ?></td>
            <td><?php echo htmlspecialchars($d['prodi_jurusan']); ?></td>
            <td><?php echo htmlspecialchars($d['kode_prodi']); ?></td>
            <td>
                <span style="color:<?php echo ($d['status'] == 'aktif') ? 'green' : 'red'; ?>">
                    <?php echo ucfirst($d['status']); ?>
                </span>
            </td>
            <td><?php echo htmlspecialchars($d['jenjang']); ?></td>
            <td><?php echo htmlspecialchars($d['kaprodi']); ?></td>
            <td><?php echo htmlspecialchars($d['fakultas']); ?></td>
            <td>
                <a href="edit.php?id=<?php echo $d['id']; ?>"><button>✏️ Edit</button></a>
                <a href="hapus.php?id=<?php echo $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">
                    <button style="background-color:#e74c3c;">🗑️ Hapus</button>
                </a>
            </td>
        </tr>
        <?php
            }
        }
        ?>
    </table>
</body>
</html>
