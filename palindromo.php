<!DOCTYPE html>
<html>
<body>
<form method="POST">
<p>Ingrese una palabra o frase:</p>
<input type="text" name="texto">
<input type="submit" value="Verificar">
</form>

<?php
if (isset($_POST["texto"])) {
$texto = $_POST["texto"];
$texto = strtolower($texto);
$texto = str_replace(" ", "", $texto);
$invertido = strrev($texto);

if ($texto == $invertido) {
print "<p>La palabra o frase ingresada ES un palindromo</p>";
}
else {
print "<p>La palabra o frase ingresada NO es un palindromo</p>";
}
}
?>

</body>
</html>