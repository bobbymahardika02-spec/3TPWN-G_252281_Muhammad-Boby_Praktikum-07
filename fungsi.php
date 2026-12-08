<?php
const NAMA_APLIKASI = "Perpus Mini";

function labelStok(int $stok): string
{
    if ($stok === 0) {
        return "Habis";
    }

    if ($stok <= 2) {
        return "Menipis";
    }

    return "Tersedia";
}

function ambilKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query($koneksi, "SELECT id, nama FROM kategori ORDER BY nama");
    if (!$hasil) {
        return [];
    }

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[(int) $baris["id"]] = $baris["nama"];
    }

    return $daftar;
}

function ambilBuku(mysqli $koneksi, int $kategoriId = 0, string $kunci = ""): array
{
    $sql = "SELECT b.id, b.judul, b.penulis, b.tahun, b.stok, k.nama AS kategori
            FROM buku b
            JOIN kategori k ON k.id = b.kategori_id
            WHERE 1=1";

    $types = "";
    $params = [];

    if ($kategoriId > 0) {
        $sql .= " AND b.kategori_id = ?";
        $types .= "i";
        $params[] = $kategoriId;
    }

    $kunciBersih = trim($kunci);
    if ($kunciBersih !== "") {
        $sql .= " AND (b.judul LIKE ? OR b.penulis LIKE ?)";
        $pola = "%" . $kunciBersih . "%";
        $types .= "ss";
        $params[] = $pola;
        $params[] = $pola;
    }

    $sql .= " ORDER BY b.judul ASC";

    $stmt = mysqli_prepare($koneksi, $sql);
    if ($types !== "") {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    mysqli_stmt_close($stmt);

    return $daftar;
}

function ambilRingkasan(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS judul, COALESCE(SUM(stok), 0) AS stok FROM buku"
    );

    if (!$hasil) {
        return ["judul" => 0, "stok" => 0];
    }

    $baris = mysqli_fetch_assoc($hasil);
    return $baris ?: ["judul" => 0, "stok" => 0];
}