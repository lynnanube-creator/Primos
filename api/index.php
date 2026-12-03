<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>10: Números primos</title>
</head>
<body>
<?php
    $encontrados = 0;

    for ($num = 2; $encontrados < 10; $num++) {
        $esPrimo = true;

        for ($i = 2; $i * $i <= $num; $i++) {
            if ($num % $i === 0) {
                $esPrimo = false;
                break;
            }
        }

        if ($esPrimo) {
            echo $num . "\n";
            $encontrados++;
        }
    }
?>
</body>
</html>
