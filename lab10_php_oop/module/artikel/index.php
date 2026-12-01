<?php
$db = new Database();
$artikels = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Isi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($artikels)): ?>
            <tr><td colspan="5">Belum ada data artikel.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($artikels as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= nl2br(htmlspecialchars($row['isi'], ENT_QUOTES, 'UTF-8')) ?></td>
                    <td>
                        <a href="/lab10_php_oop/artikel/ubah?id=<?= $row['id'] ?>">Ubah</a> |
                        <a href="/lab10_php_oop/artikel/hapus?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
