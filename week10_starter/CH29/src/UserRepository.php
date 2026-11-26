<?php

namespace CSIS3280;

class UserRepository
{
    private ?\PDO $connection = NULL;

    public function __construct()
    {
        $db = new Database();
        $this->connection = $db->getConnection();
    }   

    public function find(string $username): ?User
    {
        if (NULL == $this->connection) return NULL;

        $sql = 'SELECT * FROM user WHERE username = :user';
        $stmt = $this->connection->prepare($sql);

        $stmt->bindParam(':user', $username);
        $stmt->execute();

        $stmt->setFetchMode(\PDO::FETCH_CLASS, User::class);
        $user = $stmt->fetch();

        if ($user == false) {
            return NULL;
        }
        return $user;
    }
}

