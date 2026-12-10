<?php
$db = new Database();

$pesan = '';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];
    $gambar = null;

    // Proses upload gambar
    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] == 0) {
        $folder = dirname(__DIR__, 2) . '/gambar/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $ekstensi = pathinfo($_FILES['file_gambar']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ekstensi;

        if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $folder . $filename)) {
            $gambar = 'gambar/' . $filename;
        } else {
            $pesan = 'Gagal mengunggah gambar.';
        }
    }

    if ($pesan == '') {
        if ($db->insertBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)) {
            $pesan = 'Data barang berhasil ditambahkan.';
        } else {
            $pesan = 'Data barang gagal ditambahkan.';
        }
    }
}
?>

<h2>Tambah Barang</h2>

<?php if ($pesan != ''): ?>
    <p><?= htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<form method="post" action="" enctype="multipart/form-data">
    <p>
        <label>Nama Barang</label><br>
        <input type="text" name="nama" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <select name="kategori" required>
            <option value="Komputer">Komputer</option>
            <option value="Elektronik">Elektronik</option>
            <option value="Hand Phone">Hand Phone</option>
        </select>
    </p>

    <p>
        <label>Harga Jual</label><br>
        <input type="number" name="harga_jual" required>
    </p>

    <p>
        <label>Harga Beli</label><br>
        <input type="number" name="harga_beli" required>
    </p>

    <p>
        <label>Stok</label><br>
        <input type="number" name="stok" required>
    </p>

    <p>
        <label>File Gambar</label><br>
        <input type="file" name="file_gambar" accept="image/*">
    </p>

    <button type="submit" name="submit">Simpan</button>
</form>
