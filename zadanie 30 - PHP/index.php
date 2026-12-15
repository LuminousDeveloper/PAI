<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="header"></header>
        <main class="main">
            <h2>Dodaj zwierzę</h2>
            <form action="index.php" method="POST">
                <label> Imię: <input type="text" name="imie"></label><br>
                <label> Gatunek: <select name="gatunek">
                    <option value="pies">Pies</option>
                    <option value="kot">Kot</option>
                </select></label><br>
                <label> Wiek: <input type="number" name="wiek"></label><br>
                <button type="submit">Dodaj</button>
            </form>
            <?php
            $imie = $_POST['imie'];
            $gatunek = $_POST['gatunek'];
            $wiek = $_POST['wiek'];

            $sql = "INSERT INTO zwierzeta (imie, gatunek, wiek, opis, adoptowany) VALUES ('$imie', '$gatunek', '$wiek', '', '0')";

            mysqli_query($conn, $sql);
            echo "<p>Dodano: $imie</p>";
            ?>
        </main>
        <aside class="aside">
        <h2>Lista zwierząt czekających na adopcję</h2>
        <ol>
        <?php
        $sql = "SELECT imie, gatunek, wiek FROM zwierzeta WHERE adoptowany = 0 ORDER BY wiek";
        $wynik = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_row($wynik)) {
            if($row[0] != null){
                echo "<li>{$row[0]} - {$row[1]} - {$row[2]} lat</li>";
            }
        }
        ?>
        </ol>
        </aside>
        <footer class="footer"></footer>
    </div>
</body>
</html>
<?php
mysqli_close();
?>