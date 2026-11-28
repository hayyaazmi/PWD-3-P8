<?php
require_once "database.php";

$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS);

$koneksi->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
$koneksi->select_db(DB_NAME);

$koneksi->query("CREATE TABLE IF NOT EXISTS musik(
    judul VARCHAR(100) NOT NULL,
    artis VARCHAR(100) NOT NULL,
    genre VARCHAR(100) NOT NULL,
    tahun INT NOT NULL
)");

$cek = $koneksi->query("SELECT COUNT(*) AS total FROM musik")->fetch_assoc();

if($cek['total'] == 0){
    $koneksi->query("INSERT INTO musik (judul, artis, genre, tahun) VALUES
        ('Somebody Else', 'The 1975', 'synth-pop, electronic, and R&B', 2016),
        ('Fallingforyou', 'The 1975', 'synth-pop, and dream pop', 2013),
        ('Everybody Here Wants You', 'Jeff Buckley', 'R&B and soul', 1998),
        ('You Are the Right One', 'Sports', 'indie pop, bedroom pop, electropop, and dream pop', 2015),
        ('Lovers', 'Anna of the North', 'synth-pop, indie pop, and alternative pop', 2017),
        ('Reflections', 'The Neighbourhood', 'alternative rock, and indie pop', 2018),
        ('Angel', 'Massive Attack, and Horace Andy', 'trip hop, industrial rock, and electronica', 1998),
        ('SUN KISS', 'TUIDE', 'soultronic, afro house, and R&B', 2026),
        ('Hurt', 'New Jeans', 'R&B', 2022)
        ");
    echo "Database, tabel, dan data berhasil dibuat.";
}else{
    echo "Database dan tabel sudah ada, data tidak ditambahkan lagi.";
}

echo "<br><a href='index.php'>Lihat halaman web</a>";