<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "s2");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

// Undo deletion
if (isset($_GET['undo']) && isset($_SESSION['deleted_reminder'])) {
    $r = $_SESSION['deleted_reminder'];
    $stmt = $mysqli->prepare("INSERT INTO reminders (title, reminder_date, reminder_time, type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $r['title'], $r['reminder_date'], $r['reminder_time'], $r['type']);
    $stmt->execute();
    unset($_SESSION['deleted_reminder']);
    header("Location: reminder.php?action=restored");
    exit;
}

// Delete reminder
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $result = $mysqli->query("SELECT * FROM reminders WHERE id = $id");
    $_SESSION['deleted_reminder'] = $result->fetch_assoc();

    $stmt = $mysqli->prepare("DELETE FROM reminders WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: reminder.php?action=deleted");
    exit;
}

// Save or update reminder
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $date = $_POST['reminder_date'];
    $time = $_POST['reminder_time'];
    $type = $_POST['type'];

    if (isset($_POST['update_id']) && is_numeric($_POST['update_id'])) {
        $id = $_POST['update_id'];
        $stmt = $mysqli->prepare("UPDATE reminders SET title=?, reminder_date=?, reminder_time=?, type=? WHERE id=?");
        $stmt->bind_param("ssssi", $title, $date, $time, $type, $id);
        $stmt->execute();
        header("Location: reminder.php?action=updated");
    } else {
        $stmt = $mysqli->prepare("INSERT INTO reminders (title, reminder_date, reminder_time, type) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $date, $time, $type);
        $stmt->execute();
        header("Location: reminder.php?action=saved");
    }
    exit;
}

// Fetch reminders
$reminders = $mysqli->query("SELECT * FROM reminders ORDER BY reminder_date, reminder_time ASC");
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editResult = $mysqli->query("SELECT * FROM reminders WHERE id=$id");
    $edit = $editResult->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reminder Tool</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f2f2f2;
    padding: 30px;
}
.animated-home-button {
    font-weight: bold;
    color: white;
    border-radius: 2rem;
    cursor: pointer;
    width: 100px;
    height: 25px;
    border: none;
    background-color: #3653f8;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    text-decoration: none;
    overflow: hidden;
    margin-bottom: 20px;
}
.animated-home-button .span-mother { display: flex; }
.animated-home-button:hover .span-mother { position: absolute; }
.animated-home-button:hover .span-mother span { transform: translateY(1.2em); }
.animated-home-button .span-mother span:nth-child(1) { transition: 0.2s; }
.animated-home-button .span-mother span:nth-child(2) { transition: 0.3s; }
.animated-home-button .span-mother span:nth-child(3) { transition: 0.4s; }
.animated-home-button .span-mother span:nth-child(4) { transition: 0.5s; }
.animated-home-button .span-mother2 {
    display: flex;
    position: absolute;
}
.animated-home-button .span-mother2 span {
    transform: translateY(-1.2em);
}
.animated-home-button:hover .span-mother2 span {
    transform: translateY(0);
}
.animated-home-button .span-mother2 span:nth-child(1) { transition: 0.2s; }
.animated-home-button .span-mother2 span:nth-child(2) { transition: 0.3s; }
.animated-home-button .span-mother2 span:nth-child(3) { transition: 0.4s; }
.animated-home-button .span-mother2 span:nth-child(4) { transition: 0.5s; }
form {
    background: white;
    max-width: 600px;
    margin: auto;
    padding: 20px;
    border-radius: 10px;
}
input, select, button {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
    background: white;
}
th, td {
    padding: 12px;
    border: 1px solid #ccc;
    text-align: center;
}
th {
    background: #007bff;
    color: white;
}
.edit-btn, .delete-btn {
    padding: 6px 12px;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}
.edit-btn { background: #28a745; }
.delete-btn { background: #dc3545; }
</style>
</head>
<body>

<a href="index.php" class="animated-home-button">
  <span class="span-mother"><span>B</span><span>A</span><span>C</span><span>K</span></span>
  <span class="span-mother2"><span>H</span><span>o</span><span>m</span><span>e</span></span>
</a>

<h2 style="text-align:center;">Reminder Tool with Countdown</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Title" value="<?= htmlspecialchars($edit['title'] ?? '') ?>" required>
    <input type="date" name="reminder_date" value="<?= $edit['reminder_date'] ?? '' ?>" required>
    <input type="time" name="reminder_time" value="<?= $edit['reminder_time'] ?? '' ?>" required>
    <select name="type" required>
        <option value="">-- Select Type --</option>
        <?php
        $types = ["Birthday 🎂", "Wedding Day 💍", "Death Anniversary 🕊️", "Love Proposal 💘", "Other 📌"];
        foreach ($types as $typeOption) {
            $selected = (isset($edit['type']) && $edit['type'] === $typeOption) ? 'selected' : '';
            echo "<option value='$typeOption' $selected>$typeOption</option>";
        }
        ?>
    </select>
    <?php if ($edit): ?>
        <input type="hidden" name="update_id" value="<?= $edit['id'] ?>">
        <button type="submit">Update Reminder</button>
    <?php else: ?>
        <button type="submit">Add Reminder</button>
    <?php endif; ?>
</form>

<table>
<tr>
    <th>Title</th>
    <th>Date</th>
    <th>Time</th>
    <th>Type</th>
    <th>Countdown</th>
    <th>Actions</th>
</tr>
<?php while ($row = $reminders->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td><?= $row['reminder_date'] ?></td>
    <td><?= $row['reminder_time'] ?></td>
    <td><?= $row['type'] ?></td>
    <td><span class="countdown" data-dt="<?= $row['reminder_date'] . ' ' . $row['reminder_time'] ?>"></span></td>
    <td>
        <a href="?edit=<?= $row['id'] ?>" class="edit-btn">Edit</a>
        <a href="?delete=<?= $row['id'] ?>" class="delete-btn">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<script>
document.querySelectorAll(".countdown").forEach(el => {
    const target = new Date(el.dataset.dt);
    function update() {
        const now = new Date();
        const diff = target - now;
        if (diff <= 0) return el.textContent = "Expired";
        const d = Math.floor(diff / (1000 * 60 * 60 * 24));
        const h = Math.floor((diff / (1000 * 60 * 60)) % 24);
        const m = Math.floor((diff / (1000 * 60)) % 60);
        const s = Math.floor((diff / 1000) % 60);
        el.textContent = `${d}d ${h}h ${m}m ${s}s`;
    }
    update();
    setInterval(update, 1000);
});
</script>

<?php if (isset($_GET['action'])): ?>
<script>
Swal.fire({
    icon: {
        saved: 'success',
        updated: 'info',
        deleted: 'warning',
        restored: 'success'
    }['<?= $_GET['action'] ?>'],
    title: {
        saved: 'Reminder Saved!',
        updated: 'Reminder Updated!',
        deleted: 'Reminder Deleted!',
        restored: 'Undo Success!'
    }['<?= $_GET['action'] ?>'],
    html: `<?php if ($_GET['action'] === 'deleted'): ?>
            <a href='?undo=1'>Click here to UNDO</a>
          <?php endif; ?>`,
    showConfirmButton: false,
    timer: 3000
});
</script>
<?php endif; ?>

</body>
</html>
