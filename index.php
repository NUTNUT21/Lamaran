<?php
session_start();

$nama = $email = $telepon = $alamat = $pengalaman = $pendidikan = "";
$pesan = "";
$pesanType = "";

if (isset($_SESSION['message'])) {
    $pesan = $_SESSION['message']['text'];
    $pesanType = $_SESSION['message']['type'];
    unset($_SESSION['message']);
}

if (isset($_SESSION['old'])) {
    $old = $_SESSION['old'];
    $nama = $old['nama'] ?? "";
    $email = $old['email'] ?? "";
    $telepon = $old['telepon'] ?? "";
    $alamat = $old['alamat'] ?? "";
    $pengalaman = $old['pengalaman'] ?? "";
    $pendidikan = $old['pendidikan'] ?? "";
    unset($_SESSION['old']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penerimaan Kerja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <div class="card">
            <div class="hero">
                <span class="badge">Lowongan Terbuka</span>
                <h1>Form Penerimaan Kerja</h1>
                <p>Silakan isi data diri Anda dengan lengkap untuk mendaftar pekerjaan.</p>
            </div>

            <?php if ($pesan !== "") : ?>
                <div class="alert <?php echo $pesanType === 'error' ? 'alert-error' : 'alert-success'; ?>"><?php echo $pesan; ?></div>
            <?php endif; ?>

            <form method="post" action="proses.php">
                <div class="field-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($nama); ?>" required>
                </div>

                <div class="field-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <div class="field-group">
                    <label for="telepon">Nomor Telepon</label>
                    <input type="tel" id="telepon" name="telepon" value="<?php echo htmlspecialchars($telepon); ?>" required>
                </div>

                <div class="field-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($alamat); ?></textarea>
                </div>

                <div class="field-group">
                    <label for="pengalaman">Pengalaman Kerja</label>
                    <select id="pengalaman" name="pengalaman" required>
                        <option value="">-- Pilih --</option>
                        <option value="Tidak ada" <?php if ($pengalaman === "Tidak ada") echo "selected"; ?>>Tidak ada</option>
                        <option value="1-2 tahun" <?php if ($pengalaman === "1-2 tahun") echo "selected"; ?>>1-2 tahun</option>
                        <option value="3-5 tahun" <?php if ($pengalaman === "3-5 tahun") echo "selected"; ?>>3-5 tahun</option>
                        <option value="5+ tahun" <?php if ($pengalaman === "5+ tahun") echo "selected"; ?>>5+ tahun</option>
                    </select>
                </div>

                <div class="field-group">
                    <label for="pendidikan">Pendidikan Terakhir</label>
                    <select id="pendidikan" name="pendidikan" required>
                        <option value="">-- Pilih --</option>
                        <option value="SMA/SMK" <?php if ($pendidikan === "SMA/SMK") echo "selected"; ?>>SMA/SMK</option>
                        <option value="S1" <?php if ($pendidikan === "S1") echo "selected"; ?>>S1</option>
                        <option value="S2" <?php if ($pendidikan === "S2") echo "selected"; ?>>S2</option>
                    </select>
                </div>

                <button type="submit">Kirim Lamaran</button>
            </form>
        </div>
    </div>
</body>
</html>
