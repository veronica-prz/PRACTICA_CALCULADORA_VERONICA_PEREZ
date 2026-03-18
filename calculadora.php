<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALCULADORA</title>
</head>
<body>

<h1>CALCULADORA</h1>
    <div class="form-group">
       <form action="datos_calculadora.php" method="post">
       <label for="Numero1">Número 1:</label>
       <input type="number" name="numero1" step="0.01" required>
       <br>
       <label for="Numero2">Número 2:</label>
       <input type="number" name="numero2" step="0.01" required>
       <br>
       


       <label for="Operacion">Operación:</label>
       <br>
       <input type="radio" name="operacion" value="suma" checked>
       <label for="suma">Suma</label>
       <br>
       <input type="radio" name="operacion" value="resta">
       <label for="resta">Resta</label>
       <br>
       <input type="radio" name="operacion" value="multiplicacion">
       <label for="multiplicacion">Multiplicación</label>
       <br>
       <input type="radio" name="operacion" value="division">
       <label for="division">División</label>
          
</div>

         <input type="submit" value="Calcular">

       </form>
</body>
</html>
