<?php
declare(strict_types = 1);
/**
 * 
 */
namespace citation;
require_once 'autoloadFunctions.php';
use \ContentException;
use \AuthorNullException;
use \DateException;
class Citation {

	private string $id;
    private string $content;
	private Author $author;
	private \DateTime $date;
	private \DateTime $creationDate;
	private User $user;

	public function __construct($content, $author, $date, $creationDate, $user, $id=null) {
		if ($id !== null) {
			$this->id = $id; 
		}
		if ($content == "") {
			throw new ContentException("Le contenu de la citation ne peut pas être vide.");
		}
		$this->content = $content;
		if ($author == null) {
			throw new AuthorNullException("L'auteur doit être une instance de la classe Author.");
		}
		$this->author = $author;
		if ($date > $creationDate || (int) $date->format("Y") < $author->getBirthYear()) {
			throw new DateException("La date est invalide.");
		}
		$this->date = $date;
		$this->creationDate = $creationDate;
		$this->user = $user;
	}

	public function getId() {
		return $this->id;
	}
	public function getContent() {
		return $this->content;
	}
	public function getAuthor() {
		return $this->author;
	}
	public function getDate() {
		return $this->date;
	}
	public function getUser() {
		return $this->user;
	}
	public function getCreationDate() {
		return $this->creationDate;
	}
	public function __toString(){
		return "\"$this->content\" $this->author - ".$this->date;
	}
}
?>