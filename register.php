<?php
// Uruchamiamy sesję i połączenie z bazą.
session_start();
require 'config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    if (strlen($login) < 3 || strlen($login) > 60) {
        $message = 'Login musi mieć od 3 do 60 znaków.';
    } elseif (strlen($password) < 8) {
        $message = 'Hasło musi mieć minimum 8 znaków.';
    } else {
        // Sprawdzamy, czy login jest już zajęty.
        $stmt = $pdo->prepare('SELECT id FROM uzytkownicy WHERE login = ?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        if ($user) {
            $message = 'Ten login jest już zajęty.';
        } else {
            // Hasła nie zapisujemy w zwykłym tekście.
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO uzytkownicy (login, haslo) VALUES (?, ?)');
            try {
                $stmt->execute([$login, $hashedPassword]);
                header('Location: login.php?registered=1');
                exit;
            } catch (PDOException $e) {
                // UNIQUE w bazie dodatkowo chroni przed powtórzonym loginem.
                $message = 'Nie udało się utworzyć konta.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rejestracja - AutoSklep</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h1>AutoSklep</h1><p>Rejestracja nowego użytkownika</p></header>
<main><section class="card narrow">
    <h2>Utwórz konto</h2>
    <?php if ($message != ''): ?><p class="error"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
    <form method="POST">
        <label>Login<input type="text" name="login" minlength="3" maxlength="60" required></label>
        <label>Hasło<input type="password" name="password" minlength="8" required></label>
        <button type="submit">Zarejestruj się</button>
    </form>
    <p>Masz już konto? <a href="login.php">Zaloguj się</a></p>
</section></main>
</body>
</html>
