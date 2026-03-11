<?php  
require_once __DIR__ . '/Entity/Citation.class.php';
require_once __DIR__ . '/Entity/Author.class.php';
use citation\Author;
use citation\Citation;
use citation\User;

function getAllCitations($conn){
    $sql = "SELECT * FROM citations";
    $result = $conn->query($sql);
    $result->setFetchMode(PDO::FETCH_ASSOC);
    $citations = [];
    
    while($cit = $result->fetch()) {
        $sql2 = "SELECT * FROM users WHERE login=?";
        $res = $conn->prepare($sql2);
        $_ = $res->execute([$cit['login']]);
        $res->setFetchMode(PDO::FETCH_ASSOC);
        $user = $res->fetch();
        $citations[] = new Citation($cit['content'], getOneAuthor($conn, $cit['author']), new DateTime($cit['date']), new DateTime($cit['creationDate']), new User($user['login'], $user['mail']), $cit['id']);
    }
    
    return $citations;
} 

function getAllAuthors($conn){
    $sql = "SELECT * FROM authors";
    $result = $conn->query($sql);
    $result->setFetchMode(PDO::FETCH_ASSOC);
    $authors = [];
    
    while($author = $result->fetch()) {
        $authors[] = new Author($author['firstName'], $author['lastName'], (int) $author['birthYear'], $author['id']);
    }
    
    return $authors;
}

function getCitationsOfAuthor($conn, $author) {
    $sql = "SELECT * FROM citations WHERE author=?";
    $res = $conn->prepare($sql);
    $_ = $res->execute([$author->getId()]);
    $res->setFetchMode(PDO::FETCH_ASSOC);
    
    $citations = [];
    while($cit = $res->fetch()) {
        $sql2 = "SELECT * FROM users WHERE login=?";
        $res = $conn->prepare($sql2);
        $_ = $res->execute([$cit['login']]);
        $res->setFetchMode(PDO::FETCH_ASSOC);
        $user = $res->fetch();
        $citations[] = new Citation($cit['content'], getOneAuthor($conn, $cit['author']), new DateTime($cit['date']), new DateTime($cit['creationDate']), new User($user['login'], $user['mail']), $cit['id']);
    }
    
    return $citations;
}

function addAuthor($conn, $author): string {
    $sql = "INSERT INTO authors (firstName, lastName, birthYear) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$author->getFirstName(), $author->getLastName(), $author->getBirthYear()]);
    return $conn->lastInsertId();
}

function addCitation($conn, $citation): void {
    $sql = "INSERT INTO citations (content, author, date, login) VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$citation->getContent(), $citation->getAuthor()->getId(), $citation->getDate()->format('Y-m-d'), $citation->getUser()->getLogin()]);
}

function getOneCitation($conn, $id) {
    $sql = "SELECT * FROM citations WHERE id=?";
    $res = $conn->prepare($sql);
    $_ = $res->execute([$id]);
    $res->setFetchMode(PDO::FETCH_ASSOC);
    $cit = $res->fetch();
    if ($cit == false) {
        return false;
    }
    $sql2 = "SELECT * FROM users WHERE login=?";
    $res = $conn->prepare($sql2);
    $_ = $res->execute([$cit['login']]);
    $res->setFetchMode(PDO::FETCH_ASSOC);
    $user = $res->fetch();
    return new Citation( $cit['content'], getOneAuthor($conn, $cit['author']), new DateTime($cit['date']), new DateTime($cit['creationDate']), new User($user['login'], $user['mail']), $cit['id']);
}

function getOneAuthor($conn, $id) {
    $sql = "SELECT * FROM authors WHERE id=?";
    $res = $conn->prepare($sql);
    $_ = $res->execute([$id]);
    $res->setFetchMode(PDO::FETCH_ASSOC);
    $aut = $res->fetch();
    if ($aut == false) {
        return false;
    }
    return new Author($aut['firstName'], $aut['lastName'], (int) $aut['birthYear'], $aut['id']);
}

function AuthorExists($conn, $firstName, $lastName, $birthYear) {
    $sql = "SELECT id FROM authors WHERE firstName=? AND lastName=? AND birthYear=?";
    $res = $conn->prepare($sql);
    $_ = $res->execute([$firstName, $lastName, $birthYear]);
    if ($res->fetch() == false) {
        return false;
    }
    return $res->fetchColumn();
}

function SignUp($conn, $login, $email, $password) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (login, mail, pwd) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$login, $email, $hashedPassword])) {
        return new User($login, $email);
    }
    return false;
}

function SignIn($conn, $email, $password) {
    $sql = "SELECT login, pwd FROM users WHERE mail = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['pwd'])) {
        return new User($user['login'], $email);
    }
    return false;
}
?>