<?php
include("..\Entity\Author.class.php");
use citation\Author;
$author=new Author("Victor","Hugo", 1925);
echo $author;
try{
	$author=new Author("Futur","author", 2925);
	echo $author;
}
catch(InvalidArgumentException $e){
	echo $e->getMessage();
}
?>