<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$kunci = trim($_GET["cari"] ?? "");

$pesan = "";

$kategori = [];
$buku = [];
$ringkas = ["judul" => 0, "stok" => 0];

try {
    $kategori = ambilKategori($koneksi);
    $buku = ambilBuku($koneksi, $kategoriTerpilih, $kunci);
    $ringkas = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Katalog gagal dimuat: " . $e->getMessage());
    $pesan = "Katalog buku gagal dimuat. Coba lagi beberapa saat.";
}

require __DIR__ . "/partials/header.php";
?>

<div class="halaman-utama">
    <main class="konten">
        <h1><?= htmlspecialchars($judulHalaman) ?></h1>
        <p class="ringkas">
            Menampilkan <?= count($buku) ?> judul
            <?php if ($kategoriTerpilih > 0 && isset($kategori[$kategoriTerpilih])): ?>
                pada kategori <?= htmlspecialchars($kategori[$kategoriTerpilih]) ?>
            <?php else: ?>
                dari seluruh kategori
            <?php endif; ?>
            <?php if ($kunci !== ""): ?>
                untuk kata kunci "<?= htmlspecialchars($kunci) ?>"
            <?php endif; ?>
        </p>

        <?php if (($_GET["status"] ?? "") === "tambah"): ?>
            <p class="pesan-sukses">Buku baru berhasil disimpan.</p>
        <?php endif; ?>

        <?php if ($pesan !== ""): ?>
            <p class="pesan-error"><?= htmlspecialchars($pesan) ?></p>
        <?php elseif (count($buku) === 0): ?>
            <p class="ringkas">Belum ada buku pada kategori ini.</p>
        <?php else: ?>
            <table class="tabel-data">
                <caption>Koleksi <?= defined("NAMA_APLIKASI") ? htmlspecialchars(NAMA_APLIKASI) : "Perpus Mini" ?></caption>
                <thead>
                    <tr>
                        <th scope="col">Judul</th>
                        <th scope="col">Penulis</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Tahun</th>
                        <th scope="col">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($buku as $b): ?>
                        <tr>
                            <td class="judul-buku"><?= htmlspecialchars($b["judul"]) ?></td>
                            <td><?= htmlspecialchars($b["penulis"]) ?></td>
                            <td><?= htmlspecialchars($b["kategori"]) ?></td>
                            <td><?= (int) $b["tahun"] ?></td>
                            <td>
                                <?= (int) $b["stok"] ?>
                                <?php if (function_exists("labelStok")): ?>
                                    &middot; <?= htmlspecialchars(labelStok((int) $b["stok"])) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . "/partials/sidebar.php"; ?>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>