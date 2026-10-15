<?php
session_start();

if (!isset($_SESSION['events'])) {
    $_SESSION['events'] = [
        ["id" => 1, "nama" => "UI/UX Expert", "deskripsi" => "menjadi lebih ahli dalam mendesign", "kategori" => "Teknologi", "silabus" => "-", "durasi" => 120],
        ["id" => 2, "nama" => "Visual Designing", "deskripsi" => "visual design dengan lebih seru", "kategori" => "Teknologi", "silabus" => "-", "durasi" => 120],
        ["id" => 3, "nama" => "Seminar Strategi Bisnis", "deskripsi" => "mencari strategi bisnis yang paling tepat", "kategori" => "Bisnis", "silabus" => "-", "durasi" => 90],
    ];
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $_SESSION['events'] = array_values(array_filter($_SESSION['events'], fn($e) => $e['id'] !== $id));
    header("Location: list_event.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    foreach ($_SESSION['events'] as &$e) {
        if ($e['id'] === $id) {
            $e['nama']      = $_POST['nama'];
            $e['deskripsi'] = $_POST['deskripsi'];
            $e['kategori']  = $_POST['kategori'];
            $e['silabus']   = $_POST['silabus'];
            $e['durasi']    = (int) $_POST['durasi'];
        }
    }
    unset($e);
    header("Location: list_event.php");
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    foreach ($_SESSION['events'] as $e) {
        if ($e['id'] === $id) { $edit = $e; }
    }
}

$events = $_SESSION['events'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>List Daftar Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if ($edit): ?>
    <h1>Edit Event</h1>
    <form method="post" action="list_event.php">
        <input type="hidden" name="id" value="<?= $edit['id']; ?>">

        <label for="nama">Judul Event</label>
        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($edit['nama']); ?>" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi"><?= htmlspecialchars($edit['deskripsi']); ?></textarea>

        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
            <option value="Teknologi" <?= strtolower($edit['kategori']) === 'teknologi' ? 'selected' : ''; ?>>Teknologi</option>
            <option value="Bisnis" <?= strtolower($edit['kategori']) === 'bisnis' ? 'selected' : ''; ?>>Bisnis</option>
        </select>

        <label for="silabus">Silabus</label>
        <textarea id="silabus" name="silabus"><?= htmlspecialchars($edit['silabus']); ?></textarea>

        <label for="durasi">Durasi Sesi (menit)</label>
        <input type="number" id="durasi" name="durasi" min="1" value="<?= (int) $edit['durasi']; ?>">

        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="list_event.php" class="btn-link">Batal</a>
    </form>

<?php else: ?>
    <h1>LIST DAFTAR EVENT</h1>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Event</th>
            <th>Deskripsi</th>
            <th>Kategori</th>
            <th>Silabus</th>
            <th>Durasi Sesi</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; ?>
        <?php foreach ($events as $event): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($event["nama"]); ?></td>
            <td><?= htmlspecialchars($event["deskripsi"]); ?></td>
            <td><?= htmlspecialchars($event["kategori"]); ?></td>
            <td><?= htmlspecialchars($event["silabus"]); ?></td>
            <td><?= $event["durasi"]; ?></td>
            <td>
                <a href="list_event.php?edit=<?= $event["id"]; ?>" class="tombol-edit">Edit</a> |
                <a href="list_event.php?hapus=<?= $event["id"]; ?>" class="tombol-hapus" onclick="return confirm('Yakin hapus event ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>