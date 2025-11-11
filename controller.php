<?php
    require_once "osoba.php";
    require_once "DAO.php"; 


$action = isset($_REQUEST["action"])? $_REQUEST["action"] : ""; //provera da li je setovana akcija


if ($_SERVER['REQUEST_METHOD']=="POST"){
    //akcije za unos i izmenu
    if ($action == "Unesi") {
        $ime=isset($_POST["ime"])? $_POST["ime"] : "";
        $prezime=isset($_POST["prezime"])? $_POST["prezime"] : "";
        $godiste=isset($_POST["godiste"])? $_POST["godiste"] : "";

        $osoba= new osoba(0, $ime, $prezime, $godiste);

        $DAO= new DAO();

        $DAO->insert($osoba);
        
        $osobe=$DAO->selectOsobe(); 
        include "prikazOsoba.php";
        


    } elseif ($action == "Izmeni") {
        $ime=isset($_POST["ime"])? $_POST["ime"] : "";
        $prezime=isset($_POST["prezime"])? $_POST["prezime"] : "";
        $godiste=isset($_POST["godiste"])? $_POST["godiste"] : "";
        $id=isset($_POST["ID"])? $_POST["ID"] : "";
        $osoba= new osoba($id, $ime, $prezime, $godiste);

        $DAO= new DAO();

        $DAO->editByID($osoba);
        
        $osobe=$DAO->selectOsobe(); 
        include "prikazOsoba.php";
    } 
    
} elseif ($_SERVER['REQUEST_METHOD']=="GET"){
    //akcije za prikaz i brisanje
    if ($action== 'prikaziSve') {
        $DAO= new DAO();

        $osobe=$DAO->selectOsobe();
        include "prikazOsoba.php";

    } elseif ($action == 'Izbrisi'){
        $id=isset($_GET["ID"])? $_GET["ID"]: "";
        $DAO= new DAO();
        $DAO->delete($id);
        $osobe=$DAO->selectOsobe(); 
        include "prikazOsoba.php";

        
    }elseif ($action == 'Izmeni'){
        $id=isset($_GET["ID"])? $_GET["ID"]: "";
        $DAO= new DAO();
        $osoba= $DAO->getById($id);
        include "editOsoba.php";

    }
    
} else {
     
    header("Location: index.php"); //opciono
    die();
}

//funkcija za preradu unetih podataka
function test_input($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>