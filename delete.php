<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    try {
        $sql = "DELETE FROM characters WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        die("Błąd podczas usuwania postaci: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
?>