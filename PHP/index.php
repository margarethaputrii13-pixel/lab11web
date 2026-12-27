<?php
Auth::requireLogin();
$db = new Database($config ?? []);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $db->deleteArtikel((int) $_POST['hapus_id']);
    header('Location: /lab10_php_oop/artikel/index');
    exit;
}

$artikelList = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<p><a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a></p>

<table border="1" cellpadding="6" cellspacing="0">
  <thead>
    <tr>
      <th>Judul</th>
      <th>Kategori</th>
      <th>Status</th>
      <th>Tag</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($artikelList as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row["judul"]) ?></td>
        <td><?= htmlspecialchars($row["kategori"]) ?></td>
        <td><?= htmlspecialchars($row["status"]) ?></td>
        <td><?= htmlspecialchars($row["tag"]) ?></td>
        <td>
         <td>
    <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
    <form method="post" style="display:inline" onsubmit="return confirm('Hapus artikel ini?');">
        <input type="hidden" name="hapus_id" value="<?= (int)$row["id"] ?>">
        <button type="submit">Hapus</button>
    </form>
</td>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>