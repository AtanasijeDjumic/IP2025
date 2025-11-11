
<?php 
$osoba= isset($osoba)? $osoba : NULL;
if ($osoba!= NULL){
?>
<html>

<head>
    <title> Forma </title>
</head>

<body>
<header> EDIT OSOBU 

</header>
<nav> <?php include "./templates/nav.php"  ?> </nav>

<form action="controller.php" method ="post">

Ime: <input type="text" name= "ime"value=""><br>
Prezime: <input type="text" name= "prezime"value=""><br>
Godiste: <input type="number" name= "godiste"value=""><br>
<?= "ID OSOBE:" ?>
<?= $osoba->ID ?> <br>
<input type="hidden" name="ID" value="<?= $osoba->ID ?>"><br>
<input type="submit" name="action" value="Izmeni"> 


</form>



 <footer>  <?php include "./templates/footer.php"  ?>  </footer>
</body>



</html>

<?php } else {
    header("Location= index.php");
} ?>