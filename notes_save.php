<?php
$mysqli = new mysqli("localhost", "root", "", "s2");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $stmt = $mysqli->prepare("INSERT INTO notes (title, content, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $title, $content);
        $stmt->execute();
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>Swal.fire('Saved!', 'Note has been added!', 'success').then(() => window.location='notes.php');</script>";
    }
    elseif (isset($_POST['update'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $content = $_POST['content'];
        $stmt = $mysqli->prepare("UPDATE notes SET title=?, content=? WHERE id=?");
        $stmt->bind_param("ssi", $title, $content, $id);
        $stmt->execute();
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>Swal.fire('Updated!', 'Note has been updated!', 'success').then(() => window.location='notes.php');</script>";
    }
    elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $mysqli->prepare("DELETE FROM notes WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>Swal.fire('Deleted!', 'Note has been deleted.', 'success').then(() => window.location='notes.php');</script>";
    }
}
?>
