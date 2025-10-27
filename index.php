<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP CRUD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f8f9fa;
        }
        h2 {
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 70%;
            margin-top: 20px;
            background-color: white;
        }
        th, td {
            border: 1px solid #888;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #eaeaea;
        }
        form {
            margin-top: 20px;
        }
        input[type="text"], input[type="email"], input[type="number"] {
            padding: 5px;
            width: 200px;
            margin-right: 5px;
        }
        input[type="submit"] {
            padding: 6px 12px;
            cursor: pointer;
        }
        a {
            text-decoration: none;
            color: blue;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>🧑‍💻 Simple PHP CRUD Application</h2>

<!-- ADD USER FORM -->
<h3>Add New User</h3>
<form method="POST" action="">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="number" name="age" placeholder="Age" required>
    <input type="submit" name="add" value="Add User">
</form>

<?php 
// --- ADD USER ---
if (isset($_POST['add'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $age   = $_POST['age'];

    $conn->query("INSERT INTO users (name, email, age) VALUES ('$name', '$email', '$age')");
    echo "<meta http-equiv='refresh' content='0'>";
}

// --- DELETE USER ---
if (isset($_GET['delete'])) { 
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    echo "<meta http-equiv='refresh' content='0'>";
}

// --- FETCH USER FOR EDIT ---
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM users WHERE id=$id");
    $data = $res->fetch_assoc();
}

// --- UPDATE USER ---
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $age   = $_POST['age'];

    $conn->query("UPDATE users SET name='$name', email='$email', age='$age' WHERE id=$id");
    echo "<meta http-equiv='refresh' content='0'>";
}
?>

<!-- EDIT FORM -->
<?php if (isset($data)): ?>
    <h3>Edit User</h3>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
        <input type="text" name="name" value="<?php echo $data['name']; ?>" required>
        <input type="email" name="email" value="<?php echo $data['email']; ?>" required>
        <input type="number" name="age" value="<?php echo $data['age']; ?>" required>
        <input type="submit" name="update" value="Update User">
    </form>
<?php endif; ?>

<!-- USER LIST -->
<?php
$result = $conn->query("SELECT * FROM users");
?>

<h3>User List</h3>
<table> 
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th> 
        <th>Age</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td> 
            <td><?= $row['email']; ?></td> 
            <td><?= $row['age']; ?></td>
            <td>
                <a href="?edit=<?= $row['id']; ?>">Edit</a> |
                <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this user?');">Delete</a>
            </td>
        </tr> 
    <?php endwhile; ?>
</table>

</body>
</html>
