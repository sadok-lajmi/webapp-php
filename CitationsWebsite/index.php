<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

include("view/header.php");
include("config/db-config.php"); 

// Récupérer les citations des 5 derniers jours
$sql = "
    SELECT c.*, a.id AS author_id, a.firstName, a.lastName, a.birthYear
    FROM citations c
    LEFT JOIN authors a ON c.author = a.id
    WHERE c.date >= CURDATE() - INTERVAL 5 DAY
    ORDER BY c.date ASC
";

$res = $conn->prepare($sql);
$res->execute();
$citations = $res->fetchAll(PDO::FETCH_ASSOC);
if ($conn) {
    $conn = NULL;
}

session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Citations des 5 derniers jours</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f5f5f5;
        }
        .citation-box {
            border: 1px solid #ccc;
            padding: 20px;
            max-width: 700px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 8px;
        }
        .citation-content {
            font-size: 1.3em;
            margin-bottom: 15px;
        }
        .citation-author {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .citation-meta {
            font-size: 0.85em;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 8px;
        }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['user'])): ?>
    <p><a href="auth.php">Se connecter ou s'inscrire</a> pour ajouter des citations.</p>
<?php endif; ?>

<h1>Citations des 5 derniers jours</h1>

<?php if (empty($citations)): ?>
    <p>Aucune citation trouvée.</p>
<?php else: ?>
    <?php foreach ($citations as $citation): ?>
        <div class="citation-box">
            <div class="citation-content">
                <?= htmlspecialchars($citation['content']) ?>
            </div>
            <div class="citation-author">
                <?= $citation['firstName'] ? htmlspecialchars($citation['firstName']) . ' ' . htmlspecialchars($citation['lastName']) . ' (' . $citation['birthYear'] . ')' : 'Auteur anonyme' ?>
            </div>
            <div class="citation-meta">
                <?= (new DateTime($citation['date']))->format('d-m-Y H:i') ?>
                <?php if ($citation['login']): ?> - Enregistré par : <?= htmlspecialchars($citation['login']) ?><?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
