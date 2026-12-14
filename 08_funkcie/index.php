<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
/*
     *
    ***
   *****
  *******
 *********

    ***
    ***

*/

    function vykresliStromcek($vyska) {
        // Vypíše trojuholníkovú korunu stromčeka.
        for ($i = 1; $i <= $vyska; $i++) {
            $medzery = $vyska - $i;
            if ($i == 1) {
                // Len špička sa posunie o jedno miesto doprava.
                $medzery++;
            }

            for ($j = 1; $j <= $medzery; $j++) {
                echo "&nbsp;";
            }
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "*";
            }
            echo "<br>";
        }

        // Kmeň zarovnáme pod stred koruny stromčeka.
        $sirkaKmene = 3;
        $medzeraPredKmenom = 5;

        for ($riadok = 1; $riadok <= 2; $riadok++) {
            for ($j = 1; $j <= $medzeraPredKmenom; $j++) {
                echo "&nbsp;";
            }
            for ($k = 1; $k <= $sirkaKmene; $k++) {
                echo "*";
            }
            echo "<br>";
        }
    }

    $vyska = 5;
    vykresliStromcek($vyska);
?>
</body>
</html>