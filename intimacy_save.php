<?php
$mysqli = new mysqli("localhost", "root", "", "s2");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $note = $_POST['note'];
    $stmt = $mysqli->prepare("INSERT INTO intimacy (date, note) VALUES (?, ?)");
    $stmt->bind_param("ss", $date, $note);
    $stmt->execute();
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>Swal.fire('Saved!', 'Intimacy record saved!', 'success');</script>";
}
$records = $mysqli->query("SELECT * FROM intimacy ORDER BY date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Intimacy Tracker</title>
    <link rel="stylesheet" href="css/inba.css">
    <style>
        body { padding: 30px; }
        form input, form textarea {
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
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
<a href="index.php">🔙 Home</a>
<h2>💞 Intimacy Tracker</h2>
<form method="POST">
    <label>Date:</label>
    <input type="date" name="date" required>
    <label>Note (optional):</label>
    <textarea name="note" rows="2"></textarea>
    <button type="submit">Save</button>
</form>
<table>
    <tr><th>Date</th><th>Note</th></tr>
    <?php while ($row = $records->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td><?= htmlspecialchars($row['note']) ?></td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>