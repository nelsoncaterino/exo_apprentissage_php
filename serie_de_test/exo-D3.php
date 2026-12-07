<?php
    $eleve = [
        'prenom' => 'otto',
        'notes' => [8, 14, 11]
    ];

    $eleve = [
            'notes' => [0][10]
    ];
    eleve.notes.push[16]


    // corection :

    echo $eleve['notes'][1];        // 1. affiche 14 (indice 1 = 2e note)
    $eleve['notes'][0] = 10;        // 2. on MODIFIE une case, on ne recrée pas le tableau
    $eleve['notes'][] = 16;         // 3. [] vide = ajouter à la fin (l'équivalent de push)
    print_r($eleve['notes']);       // 4. affiche [10, 14, 11, 16]