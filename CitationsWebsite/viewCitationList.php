<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("view/header.php");
include("config/db-config.php"); 
require("dbFunctions.php");

$citationList=getAllCitations($conn);

if ($conn) {
    $conn = NULL;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des citations</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        a {
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>

<h2>Liste des citations</h2>
<?php if (empty($citationList)): ?>
    <p>Aucune citation trouvée.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Login</th>
            <th>Auteur</th>
            <th>Date de la citation</th>
            <th>Date d'enregistrement</th>
            <th>Lire</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($citationList as $citation): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($citation->getUser()->getLogin()) ?>
                </td>
                <td>
                    <?= htmlspecialchars((string)$citation->getAuthor()) ?>
                </td>
                <td>
                    <?= $citation->getDate()->format('d/m/Y') ?>
                </td>
                <td>
                    <?= $citation->getCreationDate()->format('d/m/Y') ?>
                </td>
                <td>
                    <a href="viewOneCitation.php?id=<?= $citation->getId() ?>">
                        Lire
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
</body>
</html>
