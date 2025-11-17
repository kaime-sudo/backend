<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=fresqueurs_ci;charset=utf8mb4', 'root', '');
    echo "✅ Connexion à MySQL réussie !";
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage();
}