<?php 
    $film = [
    'titre' => 'Inception',
    'acteurs' => ['DiCaprio', 'Hardy', 'Page']
];
$joueur = ['nom' => '']
// echo $film['acteurs'][1] . PHP_EOL;
// $film = ['acteurs'][2] = 'Cotillard';
// $film.acteurs.push('Caine');
// print_r($film);


// correction

echo $film['acteurs'][1] . PHP_EOL;
$film['acteurs'][2] = 'Cotillard';
$film['acteurs'][] = 'Caine';
$film['titre'] = 'Interstellar';
print_r($film);