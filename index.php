<?php
  // Haetaan tietokantayhteyden tiedot ympäristömuuttujista.
  $db_database = $_SERVER["DB_DATABASE"];
  $db_username = $_SERVER["DB_USERNAME"];
  $db_password = $_SERVER["DB_PASSWORD"];

  // Alustetaan PDO-yhteyden asetukset.
  $dsn = "mysql:host=localhost;dbname=$db_database;charset=utf8mb4"; 
  $options = [ 
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
    PDO::ATTR_EMULATE_PREPARES   => false, 
  ]; 
   
  try { 

    // Avataan tietokantayhteys. 
    $pdo = new PDO($dsn, $db_username, $db_password, $options);

    // Tarkistetaan onko lomaketta täytetty.
    if (isset($_POST['laheta']) && !empty($_POST['laheta'])) {
      
        // Noudetaan tiedot.
        $nimi = $_POST['nimi'];
        $toive = $_POST['toive'];
        $hinta = isset($_POST['hinta']) && !empty($_POST['hinta']) ? $_POST['hinta'] : NULL;
        $linkki = isset($_POST['linkki']) && !empty($_POST['linkki']) ? $_POST['linkki'] : NULL;

        // Tarkistetaan, että pakolliset ovat määritelty.
        if (!empty($nimi) && !empty($toive)) {

          // Lisätään rivi tietokantaan;
          $stmt = $pdo->prepare("INSERT INTO lahjatoive (nimi, toive, hinta, linkki) VALUES (?,?,?,?)"); 
          $stmt->execute([$nimi, $toive, $hinta, $linkki]);

          // Tyhjennetään lomakkeen kentät.
          $nimi = "";
          $toive = "";
          $hinta = "";
          $linkki = "";

        } else {

          // Pakollisia kenttiä ei oltu määritelty. 
          $virhe = "Syötä vähintään nimi ja lahjatoive.";

        }
    }

    // Tarkistetaan, ollaanko poistamassa riviä.
    if (isset($_GET['poista'])) {

      // Noudetaan poistettavan toiveen id.
      $id = $_GET['poista'];

      // Poistetaan lahjatoive.
      $stmt = $pdo->prepare("DELETE FROM lahjatoive WHERE id = ?"); 
      $stmt->execute([$id]);
    }

    // Haetaan lahjatoiveet.
    $stmt = $pdo->prepare("SELECT id, nimi, toive, hinta, linkki 
                           FROM   lahjatoive"); 
    $stmt->execute(); 
    $lahjatoiveet = $stmt->fetchAll();

  } catch (PDOException $e) { 

    // Tietokannan käsittelyssä tapahtui virhe, 
    // tulostetaan virheilmoitus ja kuollaan pois. 
    echo $e->getMessage(); 
    die();

  } 

?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
    <title>Joululahjojen toivelista</title>
  </head>
  <body>
    <h1>Joululahjojen toivelista</h1>

    <div class="lahjatoiveet">

<?php
    foreach ($lahjatoiveet as $lahjatoive) {
      $lahjatoive_hinta = number_format($lahjatoive['hinta'], 2, ',', ' ');
      echo "      <div class='lahjatoive'>", PHP_EOL;
      echo "        <div class='lahjatoive-nimi'>$lahjatoive[nimi]</div>", PHP_EOL;
      echo "        <div class='lahjatoive-toive'>$lahjatoive[toive]</div>", PHP_EOL;
      if (!empty($lahjatoive['hinta'])) {
        echo "        <div class='lahjatoive-hinta'>$lahjatoive_hinta €</div>", PHP_EOL;
      } else {
        echo "        <div class='lahjatoive-hinta'></div>", PHP_EOL;
      }      
      if (!empty($lahjatoive['linkki'])) {
        echo "        <div class='lahjatoive-linkki'><a target='_blank' href='$lahjatoive[linkki]'>🛒</a></div>", PHP_EOL;
      } else {
        echo "        <div class='lahjatoive-linkki'></div>", PHP_EOL;
      }
      echo "        <div class='lahjatoive-poista'><a href='?poista=$lahjatoive[id]'>🗑️</a></div>", PHP_EOL;      
      echo "      </div>", PHP_EOL;
    }
?>
    </div>
    
    <div class="toivelomake">    
      <div class="virheteksti"><?= $virhe ?></div>  
      <form action="" method="POST">
        <div>
          <label for="nimi">Nimi:</label>
          <input type="text" name="nimi" id="nimi" value="<?= $nimi ?>">
        </div>
        <div>
          <label for="toive">Lahjatoive:</label>
          <input type="text" name="toive" id="toive" value="<?= $toive ?>">
        </div>
        <div>
          <label for="hinta">Hinta:</label>
          <input type="number" name="hinta" id="hinta" step="0.01" value="<?= $hinta ?>">
        </div>
        <div>
          <label for="linkki">Linkki:</label>
          <input type="text" name="linkki" id="linkki" value="<?= $linkki ?>">
        </div>
        <div>        
          <input type="submit" name="laheta" value="LISÄÄ TOIVE">
        </div>             
      </form>      
    </div>
  </body>
</html>