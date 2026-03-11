<?php
include("..\Entity\Author.class.php");
include("..\Entity\Citation.class.php");
use citation\Author;
use citation\Citation;

$author =new Author("Victor","Hugo", 1925);
$citation=new Citation("Ceci est la citation",$author, new DateTime());
$datetime = new Datetime();
$datetime->add(DateInterval::createFromDateString('+2 day'));
$citation->setDate(date_create("2021-01-01"));
$citation->setDate($datetime);
echo $citation. "<br/>\n";
echo $citation->getAuthor(). "\n";
echo $citation->getDate()->format('Y-m-d H:i:sP') . "<br/>\n";
foreach ($author->getAllCitation() as $key => $value) {
	echo $value."<br/>";
}
?>