<?php
namespace CSIS3280;

class User{
    private $id;
    private $username;
    private $password;

    /*
    the password for admin username is created as follow
    php -r "echo password_hash('Admin$123',PASSWORD_DEFAULT) . PHP_EOL;"
    */

    function getId() : int {
        return $this->id;
    }

    function getUserName() : string {
        return $this->username;
    }      

    //Verify the password, pass in the the hash for verification.
    function verifyPassword(string $passwordToVerify) {        
        return password_verify($passwordToVerify, $this->password);
    }
}

?>