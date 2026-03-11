<?php
include("..\Entity\Author.class.php");
include("..\Entity\Citation.class.php");
include("..\Entity\System.class.php");
use citation\Author;
use citation\Citation;
use citation\System;

$author =new Author("Victor","Hugo", 1925);
$citation=new Citation("Ceci est la citation",$author, new DateTime());
$System= new System();
$System->addCitation($citation);
$citation=new Citation("Ceci est la 2ème citation",$author, new DateTime());
$System->addCitation($citation);
$citation=new Citation("Ceci est la 3ème citation",new Author("Issam","Rebai",2000) , new DateTime());
$System->addCitation($citation);
echo $System;
/*
echo $citation. "<br/>\n";
echo $citation->getAuthor(). "\n";
echo $citation->getDate()->format('Y-m-d H:i:sP') . "<br/>\n";
*/
foreach ($author->getAllCitation() as $key => $value) {
	echo $value."<br/>";
}


?>