<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul    = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $isi      = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        $db = new Database();
        if ($db->insertArtikel($judul, $kategori, $isi)) {
            $pesan = "Artikel berhasil ditambahkan.";
        } else {
            $pesan = "Gagal menambahkan artikel.";
        }
    }
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true);
$form->addField("kategori", "Kategori", "select", [
    "Teknologi"  => "Teknologi",
    "Pendidikan" => "Pendidikan",
    "Berita"     => "Berita"
], true);
$form->addField("isi", "Isi Artikel", "textarea", [], true);
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan): ?><p><strong><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></strong></p><?php endif; ?>
<?php $form->displayForm(); ?>
