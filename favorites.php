<?php

require "required/config.php";
require "required/functions.php";
if(!isset($_COOKIE['id'])) {
    header("Location: reglog.php");
    
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/konrad.css">
    <link rel="stylesheet" href="css/nav.css">
    <title>Kedvenc Boltok</title>
</head>

<body class="kedvencek">
    <header>
        <?php require "required/nav.php"; ?>
    </header>
    <main>
    <h1>Kedvenc Boltok</h1>
    <?php

        if(isset($_POST['torles'])) {
            $conn->query("DELETE FROM favorites WHERE storeid = '$_POST[storeid]' AND userid = '$_COOKIE[id]'");
        }

        $lekerdezes = "SELECT stores.id, stores.name, stores.address FROM stores INNER JOIN favorites ON stores.id = favorites.storeid WHERE favorites.userid = '$_COOKIE[id]' ORDER BY stores.name";
        $talalt = $conn->query($lekerdezes);
        if(mysqli_num_rows($talalt) == 0) {
            echo "<p>Még nincs kedvenc boltod!</p>";
        }
        while($eredmeny = $talalt->fetch_assoc()) {
            echo "<div class='store'>";
            echo "<a href='storepage.php?name=$eredmeny[name]'>";
            echo "<p><strong>" . $eredmeny['name'] . "</strong></p>";
            echo "<p>" . $eredmeny['address'] . "</p>";
            echo "</a>";
            echo "<form method='post'>";
            echo "<input type='hidden' name='storeid' value='$eredmeny[id]'>";
            echo "<input type='submit' name='torles' value='Eltávolítás'>";
            echo "</form>";
            echo "</div>";
        }
    ?>
    </main>
</body>
</html>