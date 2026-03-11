<?php
declare(strict_types = 1);

namespace citation;

require_once "dbFunctions.php";
use Exception;
class System {
	private $authorList=array();
	private $citationList=array();

	public function __construct(array $authors, array $citationList) { $this->authorList=$authors; $this->citationList=$citationList; }
	
	public function addCitation($conn, Citation $citation){
		if(!is_null($citation)){
			
		try {
				$conn->transaction_begin();
				if (!$this->AuthorExists($conn, $citation->getAuthor())) {
					$this->addAuthor($conn, $citation->getAuthor());
					$citation->getAuthor()->addCitation($citation);
				} else {
					$citation->getAuthor()->addCitation($citation);
				}

				$this->citationList[]=$citation;
				addCitation($conn, $citation);
				$conn->transaction_commit();
			} catch (Exception $e) {
				$conn->transaction_rollback();
				throw $e;
			}
		}
	}

	public function addAuthor($conn, Author $author){
		if(!$this->AuthorExists($conn, $author)){
			$this->authorList[]=$author;
			$author->setId(addAuthor($conn, $author));
		}
	}

	public function getAllCitation(){
		return $this->citationList;
	}

	public function getAllAuthor () {
		return $this->authorList;
	}

	public function AuthorExists($conn, Author $author){
		foreach($this->authorList as $aut){
			if($aut->getFirstName() == $author->getFirstName() && $aut->getLastName() == $author->getLastName() && $aut->getBirthYear() == $author->getBirthYear()){
				$author->setId($aut->getId());
				return true;
			}
		}
		return false;
	}

	public function __toString(){
		return "count author=".sizeof($this->authorList). " count citation=".sizeof($this->citationList);
	}
}
?>