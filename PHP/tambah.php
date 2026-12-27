<?php
global $config;
if (!isset($config)) {
    require __DIR__ . "/../../config.php";
}
$db = new Database($config);
$errors = [];
$values = [
    "judul"    => "",
    "kategori" => "Umum",
    "status"   => "draft",
    "tag"      => "",
    "isi"      => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (array_keys($values) as $k) {
        $values[$k] = trim($_POST[$k] ?? "");
    }

    if ($values["judul"] === "") $errors[] = "Judul wajib diisi.";
    if ($values["kategori"] === "") $errors[] = "Kategori wajib diisi.";
    if (!in_array($values["status"], ["draft", "publish"], true)) $errors[] = "Status tidak valid.";
    if ($values["isi"] === "") $errors[] = "Isi artikel wajib diisi.";

    if (!$errors) {
        $db->insertArtikel([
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
<h2>Tambah Artikel</h2>

<?php if ($errors): ?>
  <ul>
    <?php foreach ($errors as $err): ?>
      <li><?= htmlspecialchars($err) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post">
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
  <button type="submit">Simpan</button>
</form>