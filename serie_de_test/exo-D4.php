<?php
    /* $age = (int)readline("votr âge : ");
    if($age > 12){
        echo 'enfant';

    }elseif ($age < 12 && $age > 17){
        echo 'Ado';
    }else {
        echo 'Adulte';
    }
    
    echo 'Âge invalide';
 */

    // Correction :

$age = (int)readline("Votre âge : ");

if ($age < 0) {
    echo 'Âge invalide' . PHP_EOL;
} elseif ($age < 12) {
    echo 'Enfant' . PHP_EOL;
} elseif ($age <= 17) {
    echo 'Ado' . PHP_EOL;
} else {
    echo 'Adulte' . PHP_EOL;
}