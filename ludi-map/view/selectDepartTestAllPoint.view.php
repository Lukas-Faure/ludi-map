<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Ludi-Map Visualiser les points</title>
</head>
<body>
    <form method="POST" action="./index.php?ctrl=testAllPointsGame">
        <label for="departement">Sélectionner un département :</label>
        <select name="departement" id="departement">
            <option value="0">Auvergne Rhone Alpes</option>
            <option value="1">Ain (01)</option>
            <option value="3">Allier (03)</option>
            <option value="7">Ardèche (07)</option>
            <option value="15">Cantal (15)</option>
            <option value="26">Drôme (26)</option>
            <option value="38">Isère (38)</option>
            <option value="42">Loire (42)</option>
            <option value="43">Haute-Loire (43)</option>
            <option value="63">Puy-de-Dôme (63)</option>
            <option value="69">Rhône (69)</option>
            <option value="73">Savoie (73)</option>
            <option value="74">Haute-Savoie (74)</option>
        </select>
        <button type="submit">Confirmer</button>
    </form>
</body>
</html>
