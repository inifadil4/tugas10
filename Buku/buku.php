<?php
class Buku
{
    static int $jumlahDibuat = 0;
    static array $daftar = [];

    static function judulValid(string $judul): bool
    {
        return trim($judul) !== "";
    }

    static function buat(string $judul): int
    {
        if (!static::judulValid($judul)) {
            return 0;
        }
        self::$jumlahDibuat++;
        self::$daftar[self::$jumlahDibuat] = ["judul" => $judul, "dipinjam" => false];
        return self::$jumlahDibuat;
    }

    static function getJumlahDibuat(): int
    {
        return self::$jumlahDibuat;
    }

    static function pinjam(int $id): void
    {
        self::$daftar[$id]["dipinjam"] = true;
    }

    static function sedangDipinjam(int $id): bool
    {
        return static::$daftar[$id]["dipinjam"];
    }
}

function tampil(string $tindakan, string $hasil): void
{
    echo "Tindakan: " . $tindakan . "<br>";
    echo "Hasil: " . $hasil . "<br><br>";
}

$r = Buku::judulValid("OOP PHP");
tampil('Buku::judulValid("OOP PHP")', $r ? "true" : "false");

$r = Buku::judulValid("  ");
tampil('Buku::judulValid("  ")', $r ? "true" : "false");

$buku1 = Buku::buat("OOP PHP");
$buku2 = Buku::buat("Basis Data");
tampil("Buat dua objek Buku.", "Buku::getJumlahDibuat() menghasilkan " . Buku::getJumlahDibuat());

tampil('Baca Buku::$jumlahDibuat.', "Nilai jumlah objek yang dibuat = " . Buku::$jumlahDibuat);

Buku::pinjam($buku1);
tampil(
    "Periksa status dua objek secara terpisah.",
    "buku1 dipinjam: " . (Buku::sedangDipinjam($buku1) ? "ya" : "tidak") .
    ", buku2 dipinjam: " . (Buku::sedangDipinjam($buku2) ? "ya" : "tidak") .
    " (status tidak saling mengubah)"
);