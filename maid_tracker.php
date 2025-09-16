<?php
$mysqli = new mysqli("localhost", "root", "", "s2");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

$editData = null;

if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $mysqli->query("SELECT * FROM maid_tracker WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $editData = $res->fetch_assoc();
    } else {
        echo "<script>alert('No data found for this ID!');</script>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $maid_name = $_POST['maid_name'];
    $entry_time = $_POST['entry_time'];
    $exit_time = $_POST['exit_time'];
    $holidays = $_POST['holidays'];
    $salary = $_POST['salary'];
    $increment = $_POST['increment'];

    if (isset($_POST['maid_id']) && is_numeric($_POST['maid_id'])) {
        $id = intval($_POST['maid_id']);
        $stmt = $mysqli->prepare("UPDATE maid_tracker SET maid_name=?, entry_time=?, exit_time=?, holidays=?, salary=?, increment=? WHERE id=?");
        $stmt->bind_param("sssiiii", $maid_name, $entry_time, $exit_time, $holidays, $salary, $increment, $id);
        $stmt->execute();
        header("Location: maid_tracker.php?updated=1");
        exit;
    } else {
        $stmt = $mysqli->prepare("INSERT INTO maid_tracker (maid_name, entry_time, exit_time, holidays, salary, increment) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiii", $maid_name, $entry_time, $exit_time, $holidays, $salary, $increment);
        $stmt->execute();
        header("Location: maid_tracker.php?saved=1");
        exit;
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM maid_tracker WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: maid_tracker.php?deleted=1");
    exit;
}

$maids = $mysqli->query("SELECT * FROM maid_tracker ORDER BY maid_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Housekeeping Tracker</title>
    <link rel="stylesheet" href="css/inba.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 40px;
        }
        form {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            font-weight: bold;
            border: none;
            margin-top: 20px;
            border-radius: 8px;
            cursor: pointer;
        }
        table {
            width: 100%;
            margin-top: 30px;
            background: white;
            border-collapse: collapse;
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
            text-decoration: none;
            border-radius: 6px;
        }
        .edit-btn { background: #28a745; }
        .delete-btn { background: #dc3545; }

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
            margin-bottom: 30px;
        }
        .animated-home-button .span-mother { display: flex; }
        .animated-home-button:hover .span-mother { position: absolute; }
        .animated-home-button:hover .span-mother span { transform: translateY(1.2em); }
        .animated-home-button .span-mother span:nth-child(1) { transition: 0.2s; }
        .animated-home-button .span-mother span:nth-child(2) { transition: 0.3s; }
        .animated-home-button .span-mother span:nth-child(3) { transition: 0.4s; }
        .animated-home-button .span-mother span:nth-child(4) { transition: 0.5s; }
        .animated-home-button .span-mother2 { display: flex; position: absolute; }
        .animated-home-button .span-mother2 span { transform: translateY(-1.2em); }
        .animated-home-button:hover .span-mother2 span { transform: translateY(0); }
        .animated-home-button .span-mother2 span:nth-child(1) { transition: 0.2s; }
        .animated-home-button .span-mother2 span:nth-child(2) { transition: 0.3s; }
        .animated-home-button .span-mother2 span:nth-child(3) { transition: 0.4s; }
        .animated-home-button .span-mother2 span:nth-child(4) { transition: 0.5s; }
    </style>
</head>
<body>

<a href="index.php" class="animated-home-button">
  <span class="span-mother"><span>B</span><span>A</span><span>C</span><span>K</span></span>
  <span class="span-mother2"><span>H</span><span>o</span><span>m</span><span>e</span></span>
</a>

<h2 style="text-align:center;">🧹 Maid / Housekeeping Tracker</h2>

<form method="POST">
    <label>Maid Name</label>
    <input type="text" name="maid_name" required value="<?= htmlspecialchars($editData['maid_name'] ?? '') ?>">

    <label>Entry Time</label>
    <input type="time" name="entry_time" required value="<?= htmlspecialchars($editData['entry_time'] ?? '') ?>">

    <label>Exit Time</label>
    <input type="time" name="exit_time" required value="<?= htmlspecialchars($editData['exit_time'] ?? '') ?>">

    <label>Holidays Taken</label>
    <input type="number" name="holidays" required value="<?= htmlspecialchars($editData['holidays'] ?? '0') ?>">

    <label>Current Salary</label>
    <input type="number" name="salary" required value="<?= htmlspecialchars($editData['salary'] ?? '0') ?>">

    <label>Increment Amount</label>
    <input type="number" name="increment" required value="<?= htmlspecialchars($editData['increment'] ?? '0') ?>">

    <?php if ($editData): ?>
        <input type="hidden" name="maid_id" value="<?= $editData['id'] ?>">
        <button type="submit">Update Record</button>
    <?php else: ?>
        <button type="submit">Save Record</button>
    <?php endif; ?>
</form>

<table>
    <tr>
        <th>Maid Name</th>
        <th>Entry</th>
        <th>Exit</th>
        <th>Holidays</th>
        <th>Salary</th>
        <th>Increment</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $maids->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['maid_name']) ?></td>
        <td><?= htmlspecialchars($row['entry_time']) ?></td>
        <td><?= htmlspecialchars($row['exit_time']) ?></td>
        <td><?= $row['holidays'] ?></td>
        <td><?= $row['salary'] ?></td>
        <td><?= $row['increment'] ?></td>
        <td>
            <a class="edit-btn" href="maid_tracker.php?edit=<?= $row['id'] ?>">Edit</a>
            <a class="delete-btn" href="maid_tracker.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php if (isset($_GET['saved']) || isset($_GET['updated']) || isset($_GET['deleted'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: "<?= isset($_GET['saved']) ? 'Saved!' : (isset($_GET['updated']) ? 'Updated!' : 'Deleted!') ?>",
    showConfirmButton: false,
    timer: 2000
});
</script>
<?php endif; ?>

</body>
</html>