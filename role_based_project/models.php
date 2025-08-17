<?php
// File: models.php
require_once 'config.php';

class UserModel {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT userId, username, Full_Name, Password, UserType, email, phone_Number, Address FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function findById(int $id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE userId = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (username, Password, Full_Name, email, phone_Number, UserType, Address)
            VALUES (:username, :password, :fullname, :email, :phone, :type, :address)
        ");
        return $stmt->execute([
            ':username' => $data['username'],
            ':password' => $data['Password'],
            ':fullname' => $data['Full_Name'],
            ':email' => $data['email'],
            ':phone' => $data['phone_Number'],
            ':type' => $data['UserType'],
            ':address' => $data['Address']
        ]);
    }

    public function update(int $id, array $data) {
        $sql = "UPDATE users SET Full_Name = :fullname, email = :email, phone_Number = :phone, Address = :address";
        $params = [
            ':fullname' => $data['Full_Name'],
            ':email' => $data['email'],
            ':phone' => $data['phone_Number'],
            ':address' => $data['Address'],
            ':id' => $id
        ];
        if (!empty($data['Password'])) {
            $sql .= ", Password = :password";
            $params[':password'] = $data['Password'];
        }
        $sql .= " WHERE userId = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE userId = ?");
        return $stmt->execute([$id]);
    }

    public function all($userType = null): array {
        if ($userType === 'Author') {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE UserType = ? ORDER BY userId DESC");
            $stmt->execute(['Author']);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM users ORDER BY userId DESC");
        }
        return $stmt->fetchAll();
    }
}

class ArticleModel {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function create(array $data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO articles (authorId, article_title, article_full_text, article_display, article_order)
            VALUES (:author, :title, :text, :display, :orderVal)
        ");
        return $stmt->execute([
            ':author' => $data['authorId'],
            ':title' => $data['article_title'],
            ':text' => $data['article_full_text'],
            ':display' => $data['article_display'] ?? 'Yes',
            ':orderVal' => $data['article_order'] ?? 0
        ]);
    }

    public function update(int $id, array $data) {
        $stmt = $this->pdo->prepare("
            UPDATE articles SET article_title = :title, article_full_text = :text,
                article_last_update = NOW(), article_display = :display, article_order = :orderVal
            WHERE articleId = :id
        ");
        return $stmt->execute([
            ':title' => $data['article_title'],
            ':text' => $data['article_full_text'],
            ':display' => $data['article_display'] ?? 'Yes',
            ':orderVal' => $data['article_order'] ?? 0,
            ':id' => $id
        ]);
    }

    public function delete(int $id) {
        $stmt = $this->pdo->prepare("DELETE FROM articles WHERE articleId = ?");
        return $stmt->execute([$id]);
    }

    public function get(int $id) {
        $stmt = $this->pdo->prepare("SELECT * FROM articles WHERE articleId = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function all(int $limit = 0) {
        if ($limit > 0) {
            $stmt = $this->pdo->prepare("SELECT * FROM articles WHERE article_display = 'Yes' ORDER BY article_created_date DESC LIMIT ?");
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $stmt = $this->pdo->query("SELECT * FROM articles WHERE article_display = 'Yes' ORDER BY article_created_date DESC");
        }
        return $stmt->fetchAll();
    }

    public function byAuthor(int $authorId) {
        $stmt = $this->pdo->prepare("SELECT * FROM articles WHERE authorId = ? ORDER BY article_created_date DESC");
        $stmt->execute([$authorId]);
        return $stmt->fetchAll();
    }
}
?>