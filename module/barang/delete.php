
<?php
$db = new Database();

$id = $_GET['id'] ?? '';
$pesan = '';

if (isset($_POST['hapus']) && $id != '') {
    if ($db->deleteBarang($id)) {
        header("Location: /lab10_php_oop/barang/index");
        exit;
    } else {
        $pesan = 'Data barang gagal dihapus.';
    }
}
?>

<h2>Hapus Barang</h2>

<p>Apakah Anda yakin ingin menghapus barang ini?</p>

<?php if ($pesan != ''): ?>
    <p><?= htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<form method="POST" action="">
    <button type="submit" name="hapus">Ya, Hapus</button>
    <a href="/lab10_php_oop/barang/index">Batal</a>
</form>
