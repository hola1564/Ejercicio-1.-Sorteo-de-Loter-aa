<?php

// Número que queremos jugar
$miNumero = 12345;

// Inicializamos los años
$anios = 0;

// Inicializamos el número premiado
$numeroPremiado = -1;

// Generamos números hasta que salga el nuestro
while ($numeroPremiado != $miNumero) {

    // Generamos un número aleatorio entre 0 y 99999
    $numeroPremiado = random_int(0, 99999);

    // Sumamos un año por cada sorteo
    $anios++;

}

// Mostramos el título
echo "<h2>Simulador de lotería</h2>";

// Mostramos el número que hemos elegido
echo "Número elegido: " .
     str_pad($miNumero, 5, "0", STR_PAD_LEFT) . "<br>";

// Mostramos los años que habríamos tardado
echo "<h1>Años: " . number_format($anios, 0, ',', '.') . "</h1>";

// Mostramos un mensaje explicativo
echo "<p>Estos son los años que habrías tardado en conseguir que saliera tu número jugando una vez al año.</p>";

?>
