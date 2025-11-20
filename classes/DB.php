<?php

class DB
{
    private $host = "localhost";
    private $user = "samrose";
    private $password = "password";
    private $database = "first_db";
    private $charset = "utf8mb4";
    private $pdo;
    private $error;

    public function __construct()
    {
        $dns = "mysql:host=$this->host;dbname=$this->database;charset=$this->charset";
        try {
            $this->pdo = new PDO($dns, $this->user, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            
        } catch (PDOException $e) {
            echo "Connection failed, an  error occurred: " . $e->getMessage();
        }
    }

    function insert(string $title, string $body, string $author)
    {
        $sql = "INSERT INTO `posts` (`title`, `body`, `author`) VALUES('$title', '$body', '$author')";

        // run the sql 
        $result = $this->pdo->query($sql);

        if ($result) {
            $msg = "successful";
            return $msg;
        } else {
            $msg = "Error occurred";
            return $msg;
        }
    }
    public function readAll()
    {
        $sql = "SELECT * FROM `posts`";
        $result = $this->pdo->query($sql);
        $data = $result->fetchAll();
        return $data;
    }

    public function show($post){
        $sql = "SELECT * FROM `posts` WHERE `id` = $post";
        $result = $this->pdo->query($sql);
        $data = $result->fetch();
        return $data;
    }
}