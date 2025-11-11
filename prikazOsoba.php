<?php 

$osobe= isset($osobe)? $osobe : NULL;

if ($osobe!= NULL){
?>
<html> 

<head>
    TABELA
</head>


<body>
<header> <?php include "./templates/header.php"; ?></header>
<nav> <?php include "./templates/nav.php"; ?></nav>
    <br>
    <table border="1px">
        <tr>
            <th> ID </th>
            <th> IME </th>
            <th> PREZIME </th>
            <th> GODISTE </th>
            <th> IZBRISI </th>
            <th> IZMENI </th>
        </tr>
    <?php foreach ($osobe as $o) 
        { ?>
        <tr>
            <td> <?= $o->ID ?> </td>
            <td> <?= $o->ime ?> </td>
            <td> <?= $o->prezime ?> </td>
            <td> <?= $o->godiste ?> </td>
            <td> <a href="controller.php?action=Izbrisi&ID=<?= $o->ID ?> "> IZBRISI</a> </td>
            <td> <a href="controller.php?action=Izmeni&ID=<?= $o->ID ?> "> IZMENI</a>  </td>
        </tr>
       <?php } ?>
    </table>
 




<footer> <?php include "./templates/footer.php"; ?></footer>
</body>




</html>



<?php } else {
    header("Location= index.php");
} ?>