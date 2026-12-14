<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <?php
  function myFunction(){
    echo "Ahoj </br>";
  }
  myFunction();

  function scitajCisla(){
    $vysledok = 10 + 20;
    echo $vysledok . "</br>";
  }
  scitajCisla();

  function scitajArgumenty($cislo1, $cislo2){
    $vysledok = $cislo1 + $cislo2;
    echo $vysledok . "</br>";
  }
  scitajArgumenty(5, 10);



  ?>
</body>
</html>