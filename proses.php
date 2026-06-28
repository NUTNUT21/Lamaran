<?php
session_start();
require 'db.php';

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$pengalaman = trim($_POST['pengalaman'] ?? '');
$pendidikan = trim($_POST['pendidikan'] ?? '');

$_SESSION['old'] = [
    'nama' => $nama,
    'email' => $email,
    'telepon' => $telepon,
    'alamat' => $alamat,
    'pengalaman' => $pengalaman,
    'pendidikan' => $pendidikan,
];

if ($nama === '' || $email === '' || $telepon === '' || $alamat === '' || $pengalaman === '' || $pendidikan === '') {
    $_SESSION['message'] = [
        'type' => 'error',
        'text' => 'Mohon isi semua kolom sebelum mengirimkan formulir.'
    ];
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("INSERT INTO pelamar (nama, email, telepon, alamat, pengalaman, pendidikan) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param('ssssss', $nama, $email, $telepon, $alamat, $pengalaman, $pendidikan);

if ($stmt->execute()) {
    $_SESSION['message'] = [
        'type' => 'success',
        'text' => "Terima kasih, <strong>$nama</strong>. Lamaran Anda berhasil diterima dan disimpan ke database."
    ];
    unset($_SESSION['old']);
} else {
    $_SESSION['message'] = [
        'type' => 'error',
        'text' => 'Maaf, terjadi kesalahan saat menyimpan data: ' . $stmt->error
    ];
}

$stmt->close();
header('Location: index.php');
exit;
