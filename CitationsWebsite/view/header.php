<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Site des citations</title>
	<link href="view/style.css" rel="stylesheet">
</head>
<body>
	<nav>
		<a href="index.php">Dernières Citations</a>
		<a href="viewCitationList.php">Toutes les Citations</a>
		<a href="viewAllCitation.php">Citations Par Auteur</a>
		<a href="ajoutCtrl.php">Ajouter une citation</a>
		<?php session_start();
		 if (isset($_SESSION['user'])) {
			echo '<a href="logout.php">Déconnexion</a>';
		 };
		?>
	</nav>
	<main>
		<article>