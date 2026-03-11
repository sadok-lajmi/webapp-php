<?php
declare(strict_types = 1);
/**
 *  Author class
 */
namespace citation;
require_once 'autoloadFunctions.php';
use \InvalidArgumentException;
use \NameException;
use \YearException;
class Author {
	private string $id;
    private string $firstName;
	private string $lastName;
	private int $birthYear;
	private array $citations = [];

	public function __construct($firstName, $lastName, $birthYear, $id = null) {
		if ($firstName == "" || $lastName == "") {
			throw new NameException("Le prénom et le nom de l'auteur ne peuvent pas être vides.");
		}
		$this->firstName = $firstName;
		$this->lastName = $lastName;
		if ($id !== null) {
			$this->id = $id; 
		}
		if ($birthYear < 0 || $birthYear > (int)date("Y")) {
			throw new YearException("L'année de naissance ne peut pas être négative.");
		}
		$this->birthYear = $birthYear;
	}

	public function getId(): string {
		return $this->id;
	}

	public function setId(string $id): void {
		$this->id = $id;
	}
	
	public function getFirstName(): string {
		return $this->firstName;
	}
	public function getLastName(): string {
		return $this->lastName;
	}
	public function getBirthYear(): int {
		return $this->birthYear;
	}
	public function addCitation(Citation $citation) {
		$this->citations[] = $citation;
	}

	public static function parse(String $author): array{
		/*
		$firstName=trim(strstr($author, "|",true));
		$author=strstr($author, "|");
		list($firstName,$lastName,$year)=explode("|", $author);
		*/
		$pattern="/(.*)\|(.*)\[(\d+)\]/";
		$result= preg_split($pattern, $author, -1,PREG_SPLIT_DELIM_CAPTURE|PREG_SPLIT_NO_EMPTY);
		if(sizeof($result)==3) {
			return [trim($result[0]),trim($result[1]),(int)trim($result[2])]; 
		}
		throw new InvalidArgumentException("The format of author does not respect: FirstName | LastName [BirthYear]");
	}

	public function __toString(){
		return $this->firstName." | ".$this->lastName." [".$this->birthYear."]";
	}
}

?>