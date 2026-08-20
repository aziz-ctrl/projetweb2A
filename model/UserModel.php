<?php
require_once 'connection.php';

class UserModel {
    private $db;

    public function __construct() {
        // Utilisation obligatoire de la connexion centralisée
        $this->db = config::getConnexion();
    }

    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateur WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        // Vérification du mot de passe haché
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user;
        }
        return false;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM utilisateur ORDER BY date_creation DESC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateur WHERE id_utilisateur = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($nom, $prenom, $email, $mot_de_passe, $role) {
        // Hashage du mot de passe avant insertion
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role) VALUES (:nom, :prenom, :email, :mdp, :role)");
        return $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':mdp' => $hash,
            ':role' => $role
        ]);
    }

    public function update($id, $nom, $prenom, $email, $role, $mot_de_passe = null) {
        if ($mot_de_passe) {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE utilisateur SET nom = :nom, prenom = :prenom, email = :email, role = :role, mot_de_passe = :mdp WHERE id_utilisateur = :id");
            return $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':role' => $role,
                ':mdp' => $hash,
                ':id' => $id
            ]);
        } else {
            $stmt = $this->db->prepare("UPDATE utilisateur SET nom = :nom, prenom = :prenom, email = :email, role = :role WHERE id_utilisateur = :id");
            return $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':role' => $role,
                ':id' => $id
            ]);
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM utilisateur WHERE id_utilisateur = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
