
<?php

$file = __DIR__ . "/data/livres.json";


function readjson($filename) {

    if (!file_exists($filename)) {
        return [];
    }

    $json_content = file_get_contents($filename);

    return json_decode($json_content, true);
}



function avaliablebooks($arr_livres) {

    $undisponible = 0;

    foreach ($arr_livres as $livre) {

        if ($livre["disponibilite"] == false) {
            $undisponible++;
        }

    }

    return $undisponible;
}


function countBooks($livres) {

    return count($livres);

}



function booksdatefilter($arr_livres, $dateyear) {

    $book_publish = [];

    foreach ($arr_livres as $livre) {

        if ($livre["annee"] == $dateyear) {

            $book_publish[] = $livre;

        }

    }

    return $book_publish;

}



function booksfilterwithtagory($arr_livres, $categoryname) {

    $books_categ = [];

    foreach ($arr_livres as $livre) {

        if ($livre["categorie"] == $categoryname) {

            $books_categ[] = $livre;

        }

    }

    return $books_categ;

}



$livres = readjson($file);
$allbooks=countBooks($livres);
$undispo=avaliablebooks($livres) ;



require ( "renderpage.php");

?>





