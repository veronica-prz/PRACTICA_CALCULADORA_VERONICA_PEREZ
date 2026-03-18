<?php

if (isset($_POST['operacion'])) {
    $operacion = $_POST['operacion'];
    
    $numero1 = $_POST['numero1'];
    $numero2 = $_POST['numero2'];

    if ($operacion == "suma") {
        $suma = $numero1 + $numero2;
        echo "El resultado de la suma es: " . $suma . "<br>";
        
    } else if ($operacion == "resta") {
        $resta = $numero1 - $numero2;
        echo "El resultado de la resta es: " . $resta . "<br>";
        
    } else if ($operacion == "multiplicacion") {
        $multiplicacion = $numero1 * $numero2;
        echo "El resultado de la multiplicación es: " . $multiplicacion . "<br>";
        
    } else if ($operacion == "division") {
        if ($numero2 == 0) {
            echo "Error: No se puede dividir por cero.<br>";
        } else {
            $division = $numero1 / $numero2;
            echo "El resultado de la división es: " . $division . "<br>";
        }
    }
} else {
    echo "No se seleccionó ninguna operación.";
}

?>