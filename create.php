<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nickname = trim($_POST['nickname']);
    $class = $_POST['class'];
    $strength = intval($_POST['strength']);
    $intelligence = intval($_POST['intelligence']);
    $agility = intval($_POST['agility']);
    $level = intval($_POST['level']);

    if (!empty($nickname) && !empty($class)) {
        try {
            $sql = "INSERT INTO characters (nickname, class, strength, intelligence, agility, level) 
                    VALUES (:nickname, :class, :strength, :intelligence, :agility, :level)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'nickname' => $nickname,
                'class' => $class,
                'strength' => $strength,
                'intelligence' => $intelligence,
                'agility' => $agility,
                'level' => $level
            ]);

            // Po dodaniu wracamy na stronę główną
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            die("Błąd podczas dodawania postaci: " . $e->getMessage());
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Dodaj postać</title></head>
<body>
    <h1>Stwórz nową postać</h1>

    <form action="create.php" method="POST">
        <table border="0" cellpadding="5">
            <tr>
                <td><label for="nickname">Nick:</label></td>
                <td><input type="text" id="nickname" name="nickname" required></td>
            </tr>
            <tr>
                <td><label for="class">Klasa:</label></td>
                <td>
                    <select id="class" name="class" required>
                        <option value="Wojownik">Wojownik</option>
                        <option value="Mag">Mag</option>
                        <option value="Łotr">Łotr</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="strength">Siła:</label></td>
                <td><input type="number" id="strength" name="strength" value="10" min="1" required></td>
            </tr>
            <tr>
                <td><label for="intelligence">Inteligencja:</label></td>
                <td><input type="number" id="intelligence" name="intelligence" value="10" min="1" required></td>
            </tr>
            <tr>
                <td><label for="agility">Zwinność:</label></td>
                <td><input type="number" id="agility" name="agility" value="10" min="1" required></td>
            </tr>
            <tr>
                <td><label for="level">Poziom:</label></td>
                <td><input type="number" id="level" name="level" value="1" min="1" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit">Zapisz postać</button>
                    | 
                    <a href="index.php">Anuluj</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>