<?php 
    $film = [
    'titre' => 'Inception',
    'acteurs' => ['DiCaprio', 'Hardy', 'Page']
];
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

//exo suivent

$joueur = ['nom' => 'Mario', 'items' => ['champignon', 'étoile']];

echo $joueur['nom'];
$joueur['nom'] = 'luigi';
$joueur ['items'][] = 'mer';


print_r($joueur);