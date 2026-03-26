<?php
namespace controllers;

use daos\DaoEtudiant;
use models\Etudiant;
class ControllerEtudiant
{
    public function __construct($action)
    {
        switch ($action) {
            case "delete":
                $res = DaoEtudiant::getInstance()->delete($_GET["id"]);
                header("Location: index.php?controller=etudiant&action=list");
                break;
            case "add":
                if( $_SERVER["REQUEST_METHOD"] == "POST" ){
                    DaoEtudiant::getInstance()->add(new Etudiant(uniqid(), $_POST["nom"], $_POST["prenom"]));
                    header("Location: index.php?controller=etudiant&action=list");  
                }
                break;
            case "list":
                $lesEtudiants = DaoEtudiant::getInstance()->getAll();
                include "views/v_etudiant.php";
                break;
        }

    }
}