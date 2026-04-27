<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
        $a = 9;

        echo "Wartość zmiennej: ".$a;
        echo "<br>";

        $a *= -1;
        echo "Przeciwna wartość zmiennej: ".$a;
        echo "<br>";

        $a += 3;
        echo "Powiększona o 3: ".$a;
        echo "<br>";

        $a -= 5;
        echo "Pomniejszoną o 5: ".$a;
        echo "<br>";

        $a *= 2;
        echo "Pomnożoną przez 2: ".$a;
        echo "<br>";

        $a /= 5;
        echo "Podzieloną przez 5: ".$a;
        echo "<br>";

        $a %= 2;
        echo "Reszta z dzielenia przez 2: ".$a;
        echo "<br>";

        $a **= 3;
        echo "Podniesiona do potęgi 3: ".$a;
        echo "<br>";

        echo "Wartość zmiennej \$a wynosi: ".$a." i już się nie zmieni";
    ?>

</body>
</html>