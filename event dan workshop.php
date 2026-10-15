<?php
session_start();

if (!isset($_SESSION['events'])) {
    $_SESSION['events'] = [
        ["id" => 1, "nama" => "UI/UX Expert", "deskripsi" => "menjadi lebih ahli dalam mendesign", "kategori" => "Teknologi", "silabus" => "-", "durasi" => 120],
        ["id" => 2, "nama" => "Visual Designing", "deskripsi" => "visual design dengan lebih seru", "kategori" => "Teknologi", "silabus" => "-", "durasi" => 120],
        ["id" => 3, "nama" => "Seminar Strategi Bisnis", "deskripsi" => "mencari strategi bisnis yang paling tepat", "kategori" => "Bisnis", "silabus" => "-", "durasi" => 90],
    ];
}

// SIMPAN EVENT BARU
if ($_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['judul'] ?? '') !== '') {
    $ids = array_column($_SESSION['events'], 'id');
    $idBaru = $ids ? max($ids) + 1 : 1;

    $_SESSION['events'][] = [
        "id"        => $idBaru,
        "nama"      => $_POST['judul'],
        "deskripsi" => $_POST['deskripsi'],
        "kategori"  => $_POST['kategori'],
        "silabus"   => $_POST['silabus'] !== '' ? $_POST['silabus'] : '-',
        "durasi"    => (int) $_POST['durasi'],
    ];

    $_SESSION['pesan'] = "Event berhasil disimpan.";
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Event dan Workshop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Event dan Workshop</h1>

    <?php if ($pesan): ?>
        <p style="text-align:center; color:green; font-weight:bold;"><?= htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label for="judul">Judul Event</label>
        <input type="text" id="judul" name="judul" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" required></textarea>

        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required>
            <option value="">Pilih Kategori</option>
            <option value="Teknologi">Teknologi</option>
            <option value="Bisnis">Bisnis</option>
        </select>

        <label for="silabus">Silabus</label>
        <textarea id="silabus" name="silabus"></textarea>

        <label for="durasi">Durasi Sesi (menit)</label>
        <input type="number" id="durasi" name="durasi" min="1" required>

        <button type="submit">Simpan Event</button>
        <a href="list_event.php" class="btn-link">Lihat Daftar Event</a>
    </form>
</body>
</html>