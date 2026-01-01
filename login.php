<?php
session_start();

$error = '';

// If already logged in, go straight to main page
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $pdo = new PDO('mysql:host=127.0.0.1;dbname=tops', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare(
            'SELECT id, Username, Email, Password 
             FROM emp 
             WHERE Email = ? AND Password = ?'
        );
        $stmt->execute([$email, $password]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // set session and go to main page
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['Username'];
            $_SESSION['email']     = $user['Email'];

            header('Location: index.php');
            exit;
        } else {
            $error = 'Wrong email or password';
        }
    } catch (PDOException $e) {
        $error = 'Database error. Please try again later.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h2>Login</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" value="Login">
</form>

</body>
</html>
