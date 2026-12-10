
<?php
$db = new Database();
$data_barang = $db->getAllBarang();
?>

<h2>Daftar Barang</h2>

<p>
    <a href="/lab10_php_oop/barang/tambah">+ Tambah Barang</a>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Jual</th>
        <th>Harga Beli</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php if (!empty($data_barang)): ?>
        <?php $no = 1; ?>
        <?php foreach ($data_barang as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['kategori']); ?></td>
                <td><?= htmlspecialchars($row['harga_jual']); ?></td>
                <td><?= htmlspecialchars($row['harga_beli']); ?></td>
                <td><?= htmlspecialchars($row['stok']); ?></td>
                <td>
                    <a href="/lab10_php_oop/barang/ubah?id=<?= $row['id_barang']; ?>">Ubah</a> |
                    <a href="/lab10_php_oop/barang/hapus?id=<?= $row['id_barang']; ?>">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="7">Belum ada data barang.</td>
        </tr>
    <?php endif; ?>
</table>
