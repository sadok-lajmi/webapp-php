<?php
declare(strict_types = 1);
/**
 * 
 */
namespace citation;

class User {
    private string $login;
    private string $email;

    public function __construct($login, $email) {
        $this->login = $login;
        $this->email = $email;
    }

    public function getLogin() {
        return $this->login;
    }

    public function getEmail() {
        return $this->email;
    }

    public function __toString() {
        return  $this->login . " (" . $this->email . ")";
    }
}