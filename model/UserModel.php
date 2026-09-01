<?php
/**
 * ============================================================
 * MODEL — UserModel.php
 * Rôle : Toutes les interactions avec la table `utilisateur` en base de données.
 *        C'est la seule classe qui touche à la BDD pour les utilisateurs.
 *        Elle utilise PDO avec des requêtes préparées (protection SQL injection).
 * ============================================================
 */
require_once 'connection.php';

class UserModel {
    private $db;

    public function __construct() {
        // Utilisation obligatoire de la connexion centralisée
        $this->db = config::getConnexion();
    }

    /* ============================================================
       SIGN IN — Authentification utilisateur
       ============================================================
       Cherche l'utilisateur par email, puis vérifie le mot de passe
       avec password_verify() (compatible avec password_hash()).
       Retourne le tableau complet de l'utilisateur si valide, false sinon.

       SÉCURITÉ :
         - La requête est préparée avec bindParam() : protection SQL injection.
         - Le mot de passe n'est JAMAIS stocké en clair en BDD.
         - password_verify() compare le mot de passe saisi avec le hash stocké.
    ============================================================ */
    public function login($email, $password) {
        /* Requête préparée : recherche uniquement par email */
        $stmt = $this->db->prepare("SELECT * FROM utilisateur WHERE email = :email");
        $stmt->bindParam(':email', $email); /* Liaison sécurisée du paramètre */
        $stmt->execute();
        $user = $stmt->fetch(); /* Récupère l'utilisateur trouvé (ou false) */

        /* Vérification du mot de passe haché */
        /* password_verify(plain, hash) : retourne true si le mot de passe correspond */
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user; /* Connexion réussie : retourne toutes les données utilisateur */
        }
        return false; /* Identifiants incorrects */
    }

    /* ============================================================
       SIGN UP — Vérification email unique
       ============================================================
       Utilisé avant la création d'un compte pour éviter les doublons.
       Retourne true si l'email existe déjà en base, false sinon.
    ============================================================ */
    public function checkEmailExists($email) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetchColumn() > 0; /* true = email déjà utilisé */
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

    /* ============================================================
       SIGN UP — Création du compte utilisateur
       ============================================================
       Insère un nouvel utilisateur en base de données.

       SÉCURITÉ :
         - Le mot de passe est TOUJOURS hashé avec password_hash()
           avant d'être inséré en base de données.
         - Le rôle est passé depuis le Controller (forcé à 'client'
           lors d'une inscription publique, jamais depuis $_POST).
         - Requête préparée : protection contre les injections SQL.
    ============================================================ */
    public function create($nom, $prenom, $email, $mot_de_passe, $role) {
        /* Hashage du mot de passe avant insertion — NE JAMAIS stocker en clair */
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role)
             VALUES (:nom, :prenom, :email, :mdp, :role)"
        );
        return $stmt->execute([
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':email'  => $email,
            ':mdp'    => $hash,  /* Le hash, jamais le mot de passe en clair */
            ':role'   => $role   /* 'client' lors d'une inscription publique */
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
