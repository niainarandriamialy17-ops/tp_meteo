<?php 
$villes = [
    ["name" => "Montpellier", "weather" => "ensoileillé", "min_temp" => 1, "max_temp" => 9],
    ["name" => "Nice", "weather" => "nuageux", "min_temp" => 5, "max_temp" => 11],
    ["name" => "Marseille", "weather" => "ensoileillé", "min_temp" => 8, "max_temp" => 17],
    ["name" => "Lyon", "weather" => "pluie", "min_temp" => 10, "max_temp" => 22],

    ];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP Météo</title>
</head>
<body>
<form action="" method="post">
    <select name ="ville">
        <?php
        foreach($villes as $index => $ville) {
            echo '<option value="' . $index .'">' . $ville["name"] . '</option>';
        }
        ?>
        </select>
        <button type ="submit">Valider</button>
</form>    
<?php
if(isset($_POST["ville"])) {
    $ville = $villes[$_POST["ville"]];
    echo "<h2>" . $ville["name"] . "</h2>";
    echo "<h3>". $ville["weather"] . "</h3>";
    echo "<p>Température mini: " . $ville["min_temp"] . "° - Température max: " . $ville["max_temp"] . "°</p>";
}
?>
</body>
</html>