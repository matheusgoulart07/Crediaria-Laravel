<form action="/calc_tonelagem" method="post">
    {{ csrf_field() }}
    Peso Bruto:
    <input type="number" name="pesoBruto">
    <br> <br>
    Tara:
    <input type="number" name="tara">
    <br><br>
    Valor Tonelada:
    <input type="number" name="valorTonelada">
    <br><br>
    <input type="submit" value="Calcular">
</form>