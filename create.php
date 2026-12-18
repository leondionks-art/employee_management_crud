<?php
require_once __DIR__ . '/database.php';

$error = '';

if (!isset($conn) || !($conn instanceof mysqli)) {
    $error = 'Koneksi database ($conn) tidak tersedia. Cek database.php.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $position = trim($_POST['position'] ?? '');

    if ($name === '' || $email === '' || $position === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO employees (name, email, position) VALUES (?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $position);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: index.php");
                exit();
            }

            $error = 'Gagal menyimpan data: ' . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Gagal menyiapkan query: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Employee</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Add New Employee</h2>

        <form action="create.php" method="POST">
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Position</label>
            <input type="text" name="position" required>

            <button type="submit" name="submit" class="btn-success">Save Employee</button>
            <a href="index.php" class="btn-secondary" style="margin-top: 10px; width: auto; color:white;">Back to List</a>
        </form>
    </div>

</body>

</html>