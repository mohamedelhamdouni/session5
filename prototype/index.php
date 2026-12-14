
<?php




function get_data() {

    $fichier = __DIR__ . '/data/projects.json';

   
    if (!file_exists($fichier)) {
        return [];
    }

   
    $contenu_json = file_get_contents($fichier);

   
    $articles = json_decode($contenu_json, true);

  
    return $articles;
}

$projects=get_data();



require ("index_templete.php");

