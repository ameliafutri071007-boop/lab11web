

<?php
require_once __DIR__ . '/../../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$sql = "SELECT * FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    echo "<p>Data barang tidak ditemukan.</p>";
    return;
}

$pesan = '';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    $sql = "UPDATE data_barang SET
            nama = ?,
            kategori = ?,
            harga_jual = ?,
            harga_beli = ?,
            stok = ?
            WHERE id_barang = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "ssssii",
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header('Location: index.php?page=user/list');
        exit;
    } else {
        $pesan = 'Data barang gagal diubah.';
    }

    mysqli_stmt_close($stmt);
}
?>

<h2>Ubah Data Barang</h2>

<?php if ($pesan != ''): ?>
    <p><?= htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<form method="post" action="">
    <p>
        <label>Nama Barang</label><br>
        <input type="text" name="nama"
            value="<?= htmlspecialchars($data['nama']); ?>" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <select name="kategori">
            <option value="Komputer" <?= $data['kategori'] == 'Komputer' ? 'selected' : ''; ?>>Komputer</option>
            <option value="Elektronik" <?= $data['kategori'] == 'Elektronik' ? 'selected' : ''; ?>>Elektronik</option>
            <option value="Hand Phone" <?= $data['kategori'] == 'Hand Phone' ? 'selected' : ''; ?>>Hand Phone</option>
        </select>
    </p>

    <p>
        <label>Harga Jual</label><br>
        <input type="number" name="harga_jual"
            value="<?= htmlspecialchars($data['harga_jual']); ?>" required>
    </p>

    <p>
        <label>Harga Beli</label><br>
        <input type="number" name="harga_beli"
            value="<?= htmlspecialchars($data['harga_beli']); ?>" required>
    </p>

    <p>
        <label>Stok</label><br>
        <input type="number" name="stok"
            value="<?= htmlspecialchars($data['stok']); ?>" required>
    </p>

    <button type="submit" name="submit">Ubah</button>
</form>
