<html>

<head>
    <title> NASLOV </title>
</head>

<body>

<?php 

$a=5;

echo "hello world";
echo $a;
$a="tekst";

function f1()
{
    static $h=0;
    $h=$h+1;
    echo "H je sada ".$h;
}

f1();
f1();
f1();
f1();
f1();
?>



</body>
</html>