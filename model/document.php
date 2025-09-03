<?php
class Document
{
    private $id = null;
    private $chemin = null;
    private $etat = null;
    private $idsujet = null;
    private $iduser = null;

    public function __construct($chemin, $etat, $idsujet, $iduser)
    {
        $this->chemin = $chemin;
        $this->etat = $etat;
        $this->idsujet = $idsujet;
        $this->iduser = $iduser;
    }

    // ID
    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id;
    }

    // Chemin
    public function getChemin()
    {
        return $this->chemin;
    }
    public function setChemin($chemin)
    {
        $this->chemin = $chemin;
    }

    // Etat
    public function getEtat()
    {
        return $this->etat;
    }
    public function setEtat($etat)
    {
        $this->etat = $etat;
    }

    // IdSujet
    public function getIdSujet()
    {
        return $this->idsujet;
    }
    public function setIdSujet($idsujet)
    {
        $this->idsujet = $idsujet;
    }

    // IdUser
    public function getIdUser()
    {
        return $this->iduser;
    }
    public function setIdUser($iduser)
    {
        $this->iduser = $iduser;
    }
}
