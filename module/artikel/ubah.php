
<?php
$db = new Database();

$id = $_GET['id'] ?? '';

$pesan = '';
$data = null;

if ($id != '') {
    $result = $db->query("SELECT * FROM data_barang WHERE id_barang = " . (int) $id);
    $data = $result->fetch_assoc();
}

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    if ($db->updateBarang($id, $nama, $kategori, $harga_jual, $harga_beli, $stok)) {
        $pesan = 'Data barang berhasil diubah.';

        $result = $db->query("SELECT * FROM data_barang WHERE id_barang = " . (int) $id);
        $data = $result->fetch_assoc();
    } else {
        $pesan = 'Data barang gagal diubah.';
    }
}
?>

<h2>Ubah Barang</h2>

<?php if ($pesan != ''): ?>
    <p><?= htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<?php if ($data): ?>
<form method="post" action="">
    <p>
        <label>Nama Barang</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <select name="kategori" required>
            <option value="Komputer" <?= $data['kategori'] == 'Komputer' ? 'selected' : ''; ?>>Komputer</option>
            <option value="Elektronik" <?= $data['kategori'] == 'Elektronik' ? 'selected' : ''; ?>>Elektronik</option>
            <option value="Hand Phone" <?= $data['kategori'] == 'Hand Phone' ? 'selected' : ''; ?>>Hand Phone</option>
        </select>
    </p>

    <p>
        <label>Harga Jual</label><br>
        <input type="number" name="harga_jual" value="<?= htmlspecialchars($data['harga_jual']); ?>" required>
    </p>

    <p>
        <label>Harga Beli</label><br>
        <input type="number" name="harga_beli" value="<?= htmlspecialchars($data['harga_beli']); ?>" required>
    </p>

    <p>
        <label>Stok</label><br>
        <input type="number" name="stok" value="<?= htmlspecialchars($data['stok']); ?>" required>
    </p>

    <button type="submit" name="submit">Simpan Perubahan</button>
</form>
<?php else: ?>
    <p>Data barang tidak ditemukan.</p>
<?php endif; ?>
