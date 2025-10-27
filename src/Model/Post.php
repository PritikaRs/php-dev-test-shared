<?php

namespace silverorange\DevTest\Model;

use silverorange\DevTest\Config;
use silverorange\DevTest\Database;
use PDO;

class Post
{
    public string $id;
    public string $title;
    public string $body;
    public string $created_at;
    public string $modified_at;
    public string $author;

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? uniqid();
        $this->title = $data['title'];
        $this->body = $data['body'];
        $this->created_at = $data['created_at'];
        $this->modified_at =  $data['modified_at'];
        $this->author = $data['author'];
    }

    public function save()
    {
        $config = new Config();
        $db = new Database($config->dsn);
        $pdo = $db->getConnection();

        $stmt = $pdo->prepare(
            'INSERT INTO posts 
            (id, title, body, author, created_at, modified_at)
            VALUES (:id, :title, :body, :author, :created_at, :modified_at)'
        );

        $publishedAt = $this->created_at;

        $stmt->execute([
            ':id' => $this->id,
            ':title' => $this->title,
            ':body' => $this->body,
            ':author' => $this->author,
            ':created_at' => $this->created_at,
            ':modified_at' => $this->modified_at,
        ]);
    }
}
