<?php
$mysqli = new mysqli("localhost", "root", "", "s2");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save'])) {
        $period_date = $_POST['period_date'];
        $note = $_POST['note'];
        $stmt = $mysqli->prepare("INSERT INTO periods (period_date, note) VALUES (?, ?)");
        $stmt->bind_param("ss", $period_date, $note);
        $stmt->execute();
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>Swal.fire('Saved!', 'Period data added successfully!', 'success').then(() => window.location='period_tracker.php');</script>";
    }
    elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $mysqli->prepare("DELETE FROM periods WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>Swal.fire('Deleted!', 'Period record deleted.', 'success').then(() => window.location='period_tracker.php');</script>";
    }
}
?>