
<?php

function get_data(){
    $file_path=__DIR__."/data/products.json";

    if(!file_exists($file_path)){
        return [];
    }
    $json_content=file_get_contents($file_path);
    return json_decode($json_content,true);
}



$products=get_data();


require ("index_templete.php");
?>
