
<html>

<head>
    <title> Forma </title>
</head>

<body>
<header> <?php include "./templates/header.php"  ?> </header>
<nav> <?php include "./templates/nav.php"  ?> </nav>

<form action="controller.php" method ="post">


Ime: <input type="text" name= "ime"value=""><br>
Prezime: <input type="text" name= "prezime"value=""><br>
Godiste: <input type="number" name= "godiste"value=""><br>

<input type="submit" name="action" value="Unesi"> 


</form>



 <footer>  <?php include "./templates/footer.php"  ?>  </footer>
</body>



</html>