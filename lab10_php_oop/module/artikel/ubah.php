<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$data = $db->getArtikelById($id);

if (!$data) {
    echo "<p>Data artikel tidak ditemukan.</p>";
    return;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul    = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $isi      = trim($_POST["isi"] ?? "");

    if ($db->updateArtikel($id, $judul, $kategori, $isi)) {
        $pesan = "Artikel berhasil diperbarui.";
        $data = $db->getArtikelById($id);
    } else {
        $pesan = "Gagal memperbarui artikel.";
    }
}

$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $data["judul"]);
$form->addField("kategori", "Kategori", "select", [
    "Teknologi"  => "Teknologi",
    "Pendidikan" => "Pendidikan",
    "Berita"     => "Berita"
], true, $data["kategori"]);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $data["isi"]);
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan): ?><p><strong><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></strong></p><?php endif; ?>
<?php $form->displayForm(); ?>
