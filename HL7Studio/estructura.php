<?php

function listar($dir,$nivel=0){

    $files=scandir($dir);

    foreach($files as $file){

        if($file=="." || $file==".."){
            continue;
        }

        echo str_repeat("    ",$nivel).$file."<br>";

        if(is_dir($dir.DIRECTORY_SEPARATOR.$file)){

            listar($dir.DIRECTORY_SEPARATOR.$file,$nivel+1);

        }

    }

}

listar(__DIR__);