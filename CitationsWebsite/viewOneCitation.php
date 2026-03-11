<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("view/header.php");
include("config/db-config.php"); 
require("dbFunctions.php");

$citation = getOneCitation($conn, $_GET['id']);
if ($citation == false) {
    echo "<h1>Citation non trouvée</h1>";
    if ($conn) {
        $conn = NULL;
    }
    exit();
}
$author = getOneAuthor($conn, $citation->getAuthor()->getId());
if ($conn) {
    $conn = NULL;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Une citation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        .citation-box {
            border: 1px solid #ccc;
            padding: 20px;
            max-width: 700px;
            margin: auto;
            background-color: #f9f9f9;
            border-radius: 8px;
        }
        .citation-content {
            font-size: 1.5em;
            margin-bottom: 20px;
        }
        .citation-author {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .citation-meta {
            font-size: 0.85em;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>

<div class="citation-box">
    <div class="citation-content">
        <?= htmlspecialchars($citation->getContent()) ?>
    </div>

    <div class="citation-author">
        <?= $author->getFirstName() ?> <?= $author->getLastName() ?> 
        (<?= $author->getBirthYear() ?>)
    </div>

    <div class="citation-meta">
        <?= $citation->getDate()->format('d/m/Y') ?> - Enregistré par : <?= htmlspecialchars($citation->getUser()->getLogin()) ?> (<?= htmlspecialchars($citation->getUser()->getEmail()) ?>) le <?= $citation->getCreationDate()->format('d/m/Y') ?>
    </div>
</div>

</body>
</html>
