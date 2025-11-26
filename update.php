<?php
include 'config.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, phone=? WHERE id=?");
    $stmt->execute([$name, $email, $phone, $id]);
    
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <h1>Edit User</h1>
    <form method="POST">
        <label>Name: <input type="text" name="name" value="<?= $user['name'] ?>" required></label><br>
        <label>Email: <input type="email" name="email" value="<?= $user['email'] ?>" required></label><br>
        <label>Phone: <input type="text" name="phone" value="<?= $user['phone'] ?>"></label><br>
        <button type="submit">Update User</button>
    </form>
    <a href="index.php">Back</a>
</body>
</html>