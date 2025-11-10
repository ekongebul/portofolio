<?php
// Clean dashboard_project.php — handle create/update/delete and render tidy admin UI
include 'includes/config.php';

// Handle POST actions: create, update, delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'create') {
        $title = trim($_POST['title'] ?? '');
        $desc  = trim($_POST['description'] ?? '');
        $image_name = '';

        if (!empty($_FILES['image']['name'])) {
            $image_name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['image']['name']));
            $target = __DIR__ . '/assets/images/' . $image_name;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_name = '';
            }
        }

        $stmt = mysqli_prepare($conn, "INSERT INTO projects (title, description, gambar) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $title, $desc, $image_name);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: dashboard_project.php");
        exit;
    }

    if ($action === 'update') {
        $id = intval($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $desc  = trim($_POST['description'] ?? '');

        if (!empty($_FILES['image']['name'])) {
            $image_name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['image']['name']));
            $target = __DIR__ . '/assets/images/' . $image_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $stmt = mysqli_prepare($conn, "UPDATE projects SET title = ?, description = ?, gambar = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "sssi", $title, $desc, $image_name, $id);
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE projects SET title = ?, description = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "ssi", $title, $desc, $id);
            }
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE projects SET title = ?, description = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $title, $desc, $id);
        }

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: dashboard_project.php");
        exit;
    }

    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);

        $stmt = mysqli_prepare($conn, "SELECT gambar FROM projects WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $image_name);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if (!empty($image_name) && file_exists(__DIR__ . '/assets/images/' . $image_name)) {
            unlink(__DIR__ . '/assets/images/' . $image_name);
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM projects WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: dashboard_project.php");
        exit;
    }
}

// Load list
$stmt = mysqli_prepare($conn, "SELECT id, title, description, gambar, created_at FROM projects ORDER BY id DESC");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Optional: load edit row
$edit_row = null;
if (isset($_GET['edit'])) {
    $eid = intval($_GET['edit']);
    $es = mysqli_prepare($conn, "SELECT id, title, description, gambar FROM projects WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($es, "i", $eid);
    mysqli_stmt_execute($es);
    $eres = mysqli_stmt_get_result($es);
    if ($eres && $erow = mysqli_fetch_assoc($eres)) {
        $edit_row = $erow;
    }
    mysqli_stmt_close($es);
}

include 'includes/header.php';
?>

<section class="dashboard">
    <h3 class="section-title">Dashboard Project</h3>

    <div class="admin-grid">
        <div class="panel">
            <?php if ($edit_row): ?>
                <h4>Edit Project (ID: <?php echo $edit_row['id']; ?>)</h4>
                <form method="post" enctype="multipart/form-data" class="admin-form">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?php echo $edit_row['id']; ?>">

                    <label>Judul:</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($edit_row['title']); ?>" required>

                    <label>Deskripsi:</label>
                    <textarea name="description"><?php echo htmlspecialchars($edit_row['description']); ?></textarea>

                    <label>Gambar (biarkan kosong untuk tidak mengganti):</label>
                    <input type="file" name="image" accept="image/*">

                    <div style="margin-top:10px;">
                        <button type="submit" class="btn">Simpan Perubahan</button>
                        <a href="dashboard_project.php" class="btn" style="background:#6b7280; margin-left:8px; text-decoration:none; color:#fff; padding:10px 12px; border-radius:6px;">Batal</a>
                    </div>
                </form>
            <?php else: ?>
                <h4>Tambah Project Baru</h4>
                <form method="post" enctype="multipart/form-data" class="admin-form">
                    <input type="hidden" name="action" value="create">

                    <label>Judul:</label>
                    <input type="text" name="title" required>

                    <label>Deskripsi:</label>
                    <textarea name="description"></textarea>

                    <label>Gambar:</label>
                    <input type="file" name="image" accept="image/*">

                    <button type="submit" class="btn">Tambah Project</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="panel">
            <h4>Daftar Project</h4>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars(mb_strimwidth($row['description'], 0, 120, '...')); ?></td>
                        <td class="img-col">
                            <?php if (!empty($row['gambar']) && file_exists('assets/images/' . $row['gambar'])): ?>
                                <img src="assets/images/<?php echo htmlspecialchars($row['gambar']); ?>" alt="" class="thumb">
                            <?php else: ?>
                                <div class="noimg">No Image</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="dashboard_project.php?edit=<?php echo $row['id']; ?>" class="btn-sm">Edit</a>
                            <form method="post" style="display:inline-block; margin-left:8px;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="btn danger small">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
