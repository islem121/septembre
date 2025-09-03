<?php
require_once('C:/xampp/htdocs/web1/config.php');
include 'C:/xampp/htdocs/web1/model/sujet.php';

class SujetC
{
    // CREATE
    public function create($sujet)
    {
        $sql = "INSERT INTO `sujet`(`nom`, `description`, `date_debut`, `date_fin`) 
                VALUES (:nom, :description, :date_debut, :date_fin)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'nom' => $sujet->getNom(),
                'description' => $sujet->getDescription(),
                'date_debut' => $sujet->getDateDebut(),
                'date_fin' => $sujet->getDateFin()
            ]);
            header('Location: sujets.php');
        } catch (Exception $e) {
            echo 'Erreur: ' . $e->getMessage();
        }
    }

    // READ all
    public function read()
    {
        $sql = "SELECT * FROM `sujet`";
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
        $sql = "SELECT * FROM `sujet` ORDER BY $r";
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
        $sql = "SELECT * FROM `sujet` 
                WHERE id LIKE '%$r%' 
                   OR nom LIKE '%$r%' 
                   OR description LIKE '%$r%' 
                   OR date_debut LIKE '%$r%' 
                   OR date_fin LIKE '%$r%'";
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
            $sql = "DELETE FROM `sujet` WHERE `id` = :id";
            $req = $db->prepare($sql);
            try {
                $req->execute(['id' => $id]);
                header("Location: sujets.php");
            } catch (Exception $e) {
                die('Erreur:' . $e->getMessage());
            }
        }
    }

    // UPDATE
    public function update($sujet, $id)
    {
        $sql = "UPDATE `sujet` 
                SET `nom` = :nom, 
                    `description` = :description, 
                    `date_debut` = :date_debut, 
                    `date_fin` = :date_fin
                WHERE `id` = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'nom' => $sujet->getNom(),
                'description' => $sujet->getDescription(),
                'date_debut' => $sujet->getDateDebut(),
                'date_fin' => $sujet->getDateFin(),
                'id' => $id,
            ]);
            header('Location: sujets.php');
        } catch (Exception $e) {
            echo 'Erreur: ' . $e->getMessage();
        }
    }

    // FIND ONE
    public function findone($id)
    {
        $sql = "SELECT * FROM `sujet` WHERE `id` = :id";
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
}
