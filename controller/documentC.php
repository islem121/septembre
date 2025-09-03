<?php
require_once('C:/xampp/htdocs/web1/config.php');
include 'C:/xampp/htdocs/web1/model/document.php';

class DocumentC
{
    // CREATE
    public function create($document)
    {
        $sql = "INSERT INTO `document`(`chemin`, `etat`, `idsujet`, `iduser`) 
                VALUES (:chemin, :etat, :idsujet, :iduser)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'chemin' => $document->getChemin(),
                'etat' => $document->getEtat(),
                'idsujet' => $document->getIdSujet(),
                'iduser' => $document->getIdUser(),
            ]);
            header('Location: documents.php');
            exit();
        } catch (Exception $e) {
            echo 'Erreur: ' . $e->getMessage();
        }
    }

    // READ all
    public function read($id)
    {
        $sql = "SELECT * FROM `document` where idsujet = $id";
        $db = config::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Erreur:' . $e->getMessage());
        }
    }
    // READ all
    public function readByu($id)
    {
        $sql = "SELECT * FROM `document` where iduser = $id";
        $db = config::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Erreur:' . $e->getMessage());
        }
    }

    // SORT
    public function sort($r)
    {
        $sql = "SELECT * FROM `document` ORDER BY $r";
        $db = config::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Erreur:' . $e->getMessage());
        }
    }

    // SEARCH
    public function search($r)
    {
        $sql = "SELECT * FROM `document` 
                WHERE id LIKE '%$r%' 
                   OR chemin LIKE '%$r%' 
                   OR etat LIKE '%$r%' 
                   OR idsujet LIKE '%$r%' 
                   OR iduser LIKE '%$r%'";
        $db = config::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Erreur:' . $e->getMessage());
        }
    }

    // DELETE
    public function delete()
    {
        if (isset($_GET['delete'])) {
            $db = config::getConnexion();
            $id = $_GET['delete'];
            $sql = "DELETE FROM `document` WHERE `id` = :id";
            $req = $db->prepare($sql);
            try {
                $req->execute(['id' => $id]);
                header("Location: documents.php");
                exit();
            } catch (Exception $e) {
                die('Erreur:' . $e->getMessage());
            }
        }
    }

    // UPDATE
    public function update($document, $id)
    {
        $sql = "UPDATE `document` 
                SET `chemin` = :chemin, 
                    `etat` = :etat, 
                    `idsujet` = :idsujet, 
                    `iduser` = :iduser
                WHERE `id` = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'chemin' => $document->getChemin(),
                'etat' => $document->getEtat(),
                'idsujet' => $document->getIdSujet(),
                'iduser' => $document->getIdUser(),
                'id' => $id,
            ]);
            header('Location: documents.php');
            exit();
        } catch (Exception $e) {
            echo 'Erreur: ' . $e->getMessage();
        }
    }

    // FIND ONE
    public function findone($id)
    {
        $sql = "SELECT * FROM `document` WHERE `id` = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
            $t = $query->fetch();
            return $t;
        } catch (Exception $e) {
            die('Erreur:' . $e->getMessage());
        }
    }

    public function addDocument($chemin, $sujet_id, $user_id)
    {
        $pdo = config::getConnexion();
        try {
            $query = $pdo->prepare("
                INSERT INTO document (chemin, idsujet, iduser) 
                VALUES (:chemin, :sujet_id, :user_id)
            ");
            $query->execute([
                ':chemin'   => $chemin,
                ':sujet_id' => $sujet_id,
                ':user_id'  => $user_id
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function updateStatus($id, $status)
    {
        $sql = "UPDATE document SET status = :status WHERE id = :id";
        $db = config::getConnexion();
        $query = $db->prepare($sql);
        $query->execute([
            'status' => $status,
            'id' => $id
        ]);
    }
}
