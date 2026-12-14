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
            $medzery = $vyska - $i + ($i == 1 ? 1 : 0);
            echo str_repeat("&nbsp;", $medzery);
            echo str_repeat("*", 2 * $i - 1);
            echo "<br>";
        }

        // Kmeň zarovnáme pod stred koruny stromčeka.
        for ($i = 1; $i <= 2; $i++) {
            echo str_repeat("&nbsp;", 5);
            echo "***";
            echo "<br>";
        }
    }

    $vyska = 5;
    vykresliStromcek($vyska);
?>
</body>
</html>