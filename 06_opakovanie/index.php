<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // uvod, premenne, podmienky, cylky, polia

    //uloha 1 
    /*
    vytvorte cyklus od 50 do -20 vsetky cisla postupnosti 0,5
    vysledok bude 50, 49,5, 49...
    */

    $i=50;
    echo "Výsledok: ";
    while($i >= -20){
        echo $i . ", ";
        $i=$i-0.5;
    }

    echo "<br>" . "<br>";

    $pole = array(4, 23, 56, 23, 5, 66, 12, 2);
    $Sparnych = 0;
    $Sneparnych = 0;

    foreach($pole as $cislo){
        if($cislo % 2 == 0){
            $Sparnych += $cislo;
        }else{
            $Sneparnych += $cislo;
        }
    }
    echo "Súčet párnych čísel: " . $Sparnych . "<br>";
    echo "Súčet nepárnych čísel: " . $Sneparnych . "<br>";

    echo "<br>" . "<br>";

    $cisla = [];
    for($i = 0; $i < 10; $i++){
        $cisla[] = rand(0, 1);

        if($i == 0){
            echo "<span style='color:red;'>*</span>" . ", ";
        }else{
            echo "<span style='color:green;'>*</span>" . ", ";
        }
    }
    ?>
</body>
</html>