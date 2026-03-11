<?php
//require "autoloadFunctions.php";

include("config/db-config.php"); 
require("dbFunctions.php");

function buildAllAuhtor($conn):String{
	$authors = getAllAuthors($conn);

	$resulat="<table class=\"authorTable\">";
	foreach ($authors as $author) {
		$resulat.="<tr>\n<th>\n";
		$resulat.=$author;
		$resulat.="</th>\n<tr>\n";
		$citations = getCitationsOfAuthor($conn, $author);
		$resulat.="<tr><td>\n".buildAuthorCitation($citations)."<td></tr>\n";

	}
	$resulat.="</table>";
	return $resulat;
}

function buildAuthorCitation($citationArray): string{
	$resulat="<table  class=\"citationTable\">";
	$resulat.="<tr><th>Citation</th><th>Date de citation</th><th>Date enregistrement</th><th>Utilisateur</th></tr>";
	foreach ($citationArray as $citation) {
		$resulat.="<tr><td>".$citation->getContent()."</td><td>".$citation->getDate()->format('d/m/Y')."</td><td>".$citation->getCreationDate()->format('d/m/Y')."</td><td>".$citation->getUser()->getLogin()."</td></tr>";
	}
	$resulat.="</table>";
	return $resulat;
}

?>