<?php
// Rozpoczynamy sesję użytkownika.
session_start();
// Łączymy się z bazą danych.
require 'config.php';
// Jeśli użytkownik jest zalogowany, otwieramy panel.
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pobieramy dane z formularza.
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($login == '' || $password == '') {
        $error = 'Wpisz login i hasło.';
    } else {
        // Szukamy użytkownika o podanym loginie.
        $stmt = $pdo->prepare('SELECT id, login, haslo FROM uzytkownicy WHERE login = ?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        // Sprawdzamy, czy użytkownik istnieje i czy hasło jest poprawne.
        if ($user && password_verify($password, $user['haslo'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login'] = $user['login'];
            header('Location: index.php');
            exit;
        }
        // Nie zdradzamy, czy login istnieje w bazie.
        $error = 'Niepoprawny login lub hasło.';
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logowanie - AutoSklep</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h1>AutoSklep</h1><p>Logowanie użytkownika</p></header>
<main><section class="card narrow">
    <h2>Zaloguj się</h2>
    <?php if (isset($_GET['registered'])): ?><p>Konto utworzone. Możesz się zalogować.</p><?php endif; ?>
    <?php if ($error != ''): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <form method="POST">
        <label>Login<input type="text" name="login" required autocomplete="username"></label>
        <label>Hasło<input type="password" name="password" required autocomplete="current-password"></label>
        <button type="submit">Zaloguj się</button>
    </form>
    <p>Nie masz jeszcze konta? <a href="register.php">Zarejestruj się</a></p>
</section></main>
</body>
</html>
