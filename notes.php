<?php
$mysqli = new mysqli("localhost", "root", "", "s2");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

$action = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['save'])) {
        $note = $mysqli->real_escape_string($_POST['note']);
        $mysqli->query("INSERT INTO notes (content) VALUES ('$note')");
        $action = 'saved';
    } elseif (isset($_POST['update'])) {
        $id = $_POST['id'];
        $note = $mysqli->real_escape_string($_POST['note']);
        $mysqli->query("UPDATE notes SET content = '$note' WHERE id = $id");
        $action = 'updated';
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['delete'];
        $mysqli->query("DELETE FROM notes WHERE id = $id");
        $action = 'deleted';
    }
}

$notes = $mysqli->query("SELECT * FROM notes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notes</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        

        .animated-home-button {
  font-weight: bold;
  color: white;
  border-radius: 2rem;
  cursor: pointer;
  width: 100px;
  height: 5px;
  border: none;
  background-color: #3653f8;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
  text-decoration: none;
  overflow: hidden;
}

.animated-home-button .span-mother {
  display: flex;
}

.animated-home-button:hover .span-mother {
  position: absolute;
}

.animated-home-button:hover .span-mother span {
  transform: translateY(1.2em);
}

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

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 40px;
        }
        a {
            display: inline-block;
            margin-bottom: 20px;
            background: #007BFF;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .main-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 40px;
            flex-wrap: wrap;
        }

        .note-wrapper,
        .add-note-form {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 500px;
        }

        .note-wrapper {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .note-box {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            background: #fdfdfd;
        }

        .note-box textarea {
            width: 100%;
            min-height: 80px;
            padding: 10px;
            font-size: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            resize: vertical;
            box-sizing: border-box;
        }

        .add-note-form textarea {
            width: 100%;
            padding: 12px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            resize: vertical;
            background: #fff;
        }

        .add-note-form button {
            margin-top: 10px;
            padding: 10px 0;
            border-radius: 8px;
            font-size: 15px;
            border: none;
            cursor: pointer;
            width: 100%;
            background: #007BFF;
            color: white;
        }

        .add-note-form button:hover {
            background: #0056b3;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .actions form,
        .actions button {
            flex: 1;
            margin: 0;
        }

        .actions button {
            background: #007BFF;
            color: white;
            padding: 10px 0;
            border-radius: 8px;
            font-size: 15px;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .actions button:hover {
            background: #b30f00b9;
        }
    </style>
</head>
<body>

 <a href="index.php" class="animated-home-button">
  <span class="span-mother">
    <span>B</span><span>A</span><span>C</span><span>K</span>
  </span>
  <span class="span-mother2">
    <span>H</span><span>o</span><span>m</span><span>e</span>
  </span>
</a>
<h2>📝 Notes</h2>

<div class="main-container">
    <!-- Left: Saved Notes -->
    <div class="note-wrapper">
        <?php while($row = $notes->fetch_assoc()): ?>
        <div class="note-box">
            <form method="post">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <textarea name="note" required><?= htmlspecialchars($row['content']) ?></textarea>
                <div class="actions">
                    <button type="submit" name="update">✏️ Update</button>
                    <form method="post" onsubmit="return confirmDelete(this)">
                        <input type="hidden" name="delete" value="<?= $row['id'] ?>">
                        <button type="submit">❌ Delete</button>
                    </form>
                </div>
            </form>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Right: Add New Note -->
    <form method="post" class="add-note-form">
        <h3>➕ Add New Note</h3>
        <textarea name="note" rows="6" placeholder="Type your note..." required></textarea>
        <button type="submit" name="save">💾 Save Note</button>
    </form>
</div>

<!-- SweetAlert Action Messages -->
<?php if ($action): ?>
<script>
    let msg = {
        saved: ['Saved!', 'Note saved successfully.', 'success'],
        updated: ['Updated!', 'Note updated successfully.', 'success'],
        deleted: ['Deleted!', 'Note deleted successfully.', 'info']
    };
    Swal.fire(...msg['<?= $action ?>']);
</script>
<?php endif; ?>

<!-- SweetAlert Confirm Delete -->
<script>
function confirmDelete(form) {
    event.preventDefault();
    Swal.fire({
        title: 'Are you sure?',
        text: "This note will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
    return false;
}
</script>

</body>
</html>
