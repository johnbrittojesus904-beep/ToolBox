<?php
$mysqli = new mysqli("localhost", "root", "", "s2");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

// Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $period_date = $_POST['period_date'];
    $note = $_POST['note'];
    $stmt = $mysqli->prepare("INSERT INTO periods (periods, note) VALUES (?, ?)");
    $stmt->bind_param("ss", $period_date, $note);
    $stmt->execute();
    header("Location: period_tracker.php?action=saved");
    exit;
}

// Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $period_date = $_POST['period_date'];
    $note = $_POST['note'];
    $stmt = $mysqli->prepare("UPDATE periods SET periods=?, note=? WHERE id=?");
    $stmt->bind_param("ssi", $period_date, $note, $id);
    $stmt->execute();
    header("Location: period_tracker.php?action=updated");
    exit;
}

// Multi Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_selected'])) {
    if (!empty($_POST['delete_ids'])) {
        $ids = implode(",", array_map('intval', $_POST['delete_ids']));
        $mysqli->query("DELETE FROM periods WHERE id IN ($ids)");
        header("Location: period_tracker.php?action=deleted");
        exit;
    }
}

$results = $mysqli->query("SELECT * FROM periods ORDER BY periods DESC");

// Predict
$latest = $mysqli->query("SELECT periods FROM periods ORDER BY periods DESC LIMIT 1");
$next_period = '';
if ($latest_row = $latest->fetch_assoc()) {
    $last_date = new DateTime($latest_row['periods']);
    $last_date->modify('+28 days');
    $next_period = $last_date->format('Y-m-d');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Period Tracker</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f4f6;
            padding: 40px;
            margin: 0;
        }
        .home-button {
            border: none;
            background-color: #3653f8;
            color: white;
            font-weight: bold;
            border-radius: 2rem;
            cursor: pointer;
            width: 100px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            text-decoration: none;
            margin-bottom: 20px;
        }
        .span-mother {
            display: flex;
            overflow: hidden;
        }
        .span-mother2 {
            display: flex;
            position: absolute;
            overflow: hidden;
        }
        .span-mother span,
        .span-mother2 span {
            transition: transform 0.3s;
        }
        .home-button:hover .span-mother {
            position: absolute;
        }
        .home-button:hover .span-mother span {
            transform: translateY(1.2em);
        }
        .home-button:hover .span-mother2 span {
            transform: translateY(0);
        }
        .span-mother2 span {
            transform: translateY(-1.2em);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        form, .edit-box {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        input, textarea, button, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        button {
            background: #007BFF;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ccc;
            vertical-align: top;
        }
        th {
            background: #007BFF;
            color: white;
        }
        .edit-btn {
            background: #ffc107;
            color: black;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
            display: inline-block;
        }
        .prediction {
            text-align: center;
            font-size: 16px;
            margin-top: 20px;
        }
        .checkbox-col {
            width: 40px;
        }
    </style>
</head>
<body>

<a href="index.php" class="home-button">
  <span class="span-mother">
    <span>B</span><span>a</span><span>c</span><span>k</span>
  </span>
  <span class="span-mother2">
    <span>H</span><span>o</span><span>m</span><span>e</span>
  </span>
</a>

<h2>🩸 Period Tracker</h2>

<!-- Add Entry -->
<form method="POST">
    <label>Date of Period:</label>
    <input type="date" name="period_date" required>
    <label>Note (optional):</label>
    <textarea name="note" rows="2" placeholder="Write something..."></textarea>
    <button type="submit" name="save">Add Entry</button>
</form>

<!-- Prediction -->
<?php if ($next_period): ?>
<div class="prediction">
    📅 <strong>Next predicted period:</strong> <?= $next_period ?>
</div>
<?php endif; ?>

<!-- Delete Selected Form and Table -->
<form method="POST">
    <button type="submit" name="delete_selected" onclick="return confirm('Delete selected entries?')" style="margin-top:20px; background:#dc3545;">🗑️ Delete Selected</button>

    <table>
        <tr>
            <th class="checkbox-col"><input type="checkbox" onclick="toggleAll(this)"></th>
            <th>Date</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $results->fetch_assoc()): ?>
        <tr>
            <td><input type="checkbox" name="delete_ids[]" value="<?= $row['id'] ?>"></td>
            <td><?= htmlspecialchars($row['periods']) ?></td>
            <td><?= htmlspecialchars($row['note']) ?></td>
            <td>
                <form method="POST" style="display:flex; flex-direction:column; gap:8px;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="date" name="period_date" value="<?= $row['periods'] ?>" required>
                    <textarea name="note"><?= htmlspecialchars($row['note']) ?></textarea>
                    <button type="submit" name="update" class="edit-btn">✏️ Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</form>

<!-- Select All Script -->
<script>
function toggleAll(master) {
    document.querySelectorAll('input[name="delete_ids[]"]').forEach(cb => cb.checked = master.checked);
}
</script>

<!-- SweetAlert -->
<?php if (isset($_GET['action'])): ?>
<script>
    const msg = {
        saved: ['Saved!', 'Period date added!', 'success'],
        updated: ['Updated!', 'Entry updated successfully!', 'info'],
        deleted: ['Deleted!', 'Selected entries deleted!', 'warning']
    };
    Swal.fire(...msg['<?= $_GET['action'] ?>']);
</script>
<?php endif; ?>

</body>
</html>