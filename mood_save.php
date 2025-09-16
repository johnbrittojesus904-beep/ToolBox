<?php
$mysqli = new mysqli("localhost", "root", "", "s2");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mood = $_POST['mood'];
    $note = $_POST['note'];
    $stmt = $mysqli->prepare("INSERT INTO moods (mood, note, mood_date) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $mood, $note);
    $stmt->execute();
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>Swal.fire('Saved!', 'Mood recorded successfully!', 'success');</script>";
}
$moods = $mysqli->query("SELECT * FROM moods ORDER BY mood_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mood Tracker</title>
    <link rel="stylesheet" href="css/inba.css">
    <style>
        body { padding: 30px; }
        form input, form textarea, form select {
            margin-bottom: 10px;
            display: block;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #6f42c1;
            color: white;
        }
    </style>
</head>
<body>
<a href="index.php">🔙 Home</a>
<h2>😊 Mood Tracker</h2>
<form method="POST">
    <label>Select Mood:</label>
    <select name="mood" required>
        <option value="Happy">😊 Happy</option>
        <option value="Sad">😢 Sad</option>
        <option value="Angry">😠 Angry</option>
        <option value="Excited">😃 Excited</option>
        <option value="Tired">😴 Tired</option>
    </select>
    <label>Note (optional):</label>
    <textarea name="note" rows="2"></textarea>
    <button type="submit">Save Mood</button>
</form>
<table>
    <tr><th>Date</th><th>Mood</th><th>Note</th></tr>
    <?php while ($row = $moods->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['mood_date']) ?></td>
            <td><?= htmlspecialchars($row['mood']) ?></td>
            <td><?= htmlspecialchars($row['note']) ?></td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
