<?php
namespace daos;

use models\Etudiant;
class DaoEtudiant
{
    private $liste = array();
    private static $instance = null;
    private function __construct()
    {
        $this->loadListeFromFile();
    }

    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = new DaoEtudiant();
        }
        return self::$instance;
    }
    public function getAll()
    {
        return $this->liste;
    }

    public function getById($id)
    {
        foreach ($this->liste as $etudiant) {
            if ($etudiant->getId() == $id) {
                return $etudiant;
            }
        }
        return null;
    }

    public function add($etudiant)
    {
        $this->liste[] = $etudiant;
        $this->saveListeToFile() ;
    }

    public function delete($id)
    {
        $res = false;
        foreach ($this->liste as $index => $etudiant) {
            if ($etudiant->getId() == $id) {
                echo "Suppression de l'étudiant : " . $etudiant->getNom() . " " . $etudiant->getPrenom() . "\n";
                unset($this->liste[$index]);
                $res = true;
            }
        }
        $this->saveListeToFile();
        return $res;
    }
    public function loadListeFromFile()
    {
        $this->liste = array();
        if (file_exists("data/etudiants.txt")) {
            $file = fopen("data/etudiants.txt", "r");
            while (($line = fgets($file)) !== false) {
                $data = explode(",", trim($line));
                if (count($data) == 3) {
                    $etudiant = new Etudiant($data[0], $data[1], $data[2]);
                    $this->liste[] = $etudiant;
                }
            }
            fclose($file);
        }
    }
    public function saveListeToFile()
    {
        $file = fopen("data/etudiants.txt", "w");
        foreach ($this->liste as $etudiant) {
            $line = $etudiant->getId() . "," . $etudiant->getNom() . "," . $etudiant->getPrenom() . "\n";
            fwrite($file, $line);
        }
        fclose($file);
    }
}