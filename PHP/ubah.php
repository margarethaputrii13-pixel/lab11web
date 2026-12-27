<?php
global $config;
if (!isset($config)) {
    require __DIR__ . "/../../config.php";
}
$db = new Database($config);
$id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
$artikel = $id > 0 ? $db->getArtikelById($id) : null;

if (!$artikel) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    return;
}

$errors = [];
$values = $artikel;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (["judul", "kategori", "status", "tag", "isi"] as $k) {
        $values[$k] = trim($_POST[$k] ?? "");
    }

    if ($values["judul"] === "") $errors[] = "Judul wajib diisi.";
    if ($values["kategori"] === "") $errors[] = "Kategori wajib diisi.";
    if (!in_array($values["status"], ["draft", "publish"], true)) $errors[] = "Status tidak valid.";
    if ($values["isi"] === "") $errors[] = "Isi artikel wajib diisi.";

    if (!$errors) {
        $db->updateArtikel($id, [
            ":judul"    => $values["judul"],
            ":kategori" => $values["kategori"],
            ":status"   => $values["status"],
            ":tag"      => $values["tag"],
            ":isi"      => $values["isi"],
        ]);
        header("Location: /lab10_php_oop/artikel/index");
        exit;
    }
}
?>
<h2>Ubah Artikel</h2>

<?php if ($errors): ?>
  <ul>
    <?php foreach ($errors as $err): ?>
      <li><?= htmlspecialchars($err) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post">
  <input type="hidden" name="id" value="<?= (int)$id ?>">
  <p>
    <label>Judul<br>
      <input type="text" name="judul" value="<?= htmlspecialchars($values["judul"]) ?>">
    </label>
  </p>
  <p>
    <label>Kategori<br>
      <input type="text" name="kategori" value="<?= htmlspecialchars($values["kategori"]) ?>">
    </label>
  </p>
  <p>
    <label>Status<br>
      <select name="status">
        <option value="draft" <?= $values["status"] === "draft" ? "selected" : "" ?>>Draft</option>
        <option value="publish" <?= $values["status"] === "publish" ? "selected" : "" ?>>Publish</option>
      </select>
    </label>
  </p>
  <p>
    <label>Tag<br>
      <input type="text" name="tag" value="<?= htmlspecialchars($values["tag"]) ?>">
    </label>
  </p>
  <p>
    <label>Isi<br>
      <textarea name="isi" rows="5" cols="40"><?= htmlspecialchars($values["isi"]) ?></textarea>
    </label>
  </p>
  <button type="submit">Update</button>
</form>