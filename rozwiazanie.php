<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Brak danych. Wróć do formularza.");
}

$nr = $_POST['zadanie'] ?? '';

echo "<h1>Wynik zadania $nr</h1>";
echo "<a href='index.php'>&laquo; Powrót</a><hr>";

switch ($nr) {
    case '1':
        $login = htmlspecialchars($_POST['login']);
        $haslo_sha = sha1($_POST['haslo']);
        $zapamietaj = isset($_POST['pamietaj']) ? "Zaznaczono" : "Nie zaznaczono";
        
        echo "Login: $login <br>";
        echo "Hasło (SHA1): $haslo_sha <br>";
        echo "Zapamiętaj mnie: $zapamietaj";
        break;

    case '2':
        $pseudo = htmlspecialchars($_POST['pseudo']);
        $koment = $_POST['koment']; // Zostawiamy tagi HTML celowo
        
        echo "<p>Autor: $pseudo</p>";
        echo "<p>Wersja z HTML: $koment</p>";
        echo "<p>Wersja tekstowa: " . htmlspecialchars($koment) . "</p>";
        break;

    case '3':
        echo "Źródło: " . ($_POST['skad'] ?? 'Brak') . "<br>";
        echo "Płeć: " . ($_POST['plec'] ?? 'Brak') . "<br>";
        echo "Zgody: " . (isset($_POST['zgody']) ? implode(", ", $_POST['zgody']) : "Brak");
        break;

    case '4':
        $tlo = $_POST['tlo'];
        $tekst = $_POST['tekst'];
        if (ctype_xdigit($tlo) && ctype_xdigit($tekst)) {
            echo "<p style='width:50%; height:50%; margin:50px auto; border:2px dashed red; background:#$tlo; color:#$tekst; padding:20px;'>
                  Jan Kowalski</p>";
        } else {
            echo "Błędne kody kolorów!";
        }
        break;

    case '5':
        $cena = (float)str_replace(',', '.', $_POST['cena']);
        $km = (float)$_POST['km'];
        $spalanie = (float)str_replace(',', '.', $_POST['spalanie']);
        
        $suma = ($km / 100) * $spalanie * $cena;
        echo "Cena: $cena | KM: $km | Spalanie: $spalanie <br>";
        echo "<strong>Koszt przejazdu: " . round($suma, 2) . " zł</strong>";
        break;

    case '6':
        $km = (float)$_POST['odleglosc'];
        $koszt = $km * 0.50;
        if (isset($_POST['ciepla'])) $koszt *= 1.15;
        
        echo "Dystans: $km km <br>";
        echo "Koszt dowozu: " . number_format($koszt, 2) . " zł";
        break;

    default:
        echo "Nieznane zadanie.";
}
?>