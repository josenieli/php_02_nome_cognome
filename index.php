<?php

$users = [
    ['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'NB'],
    ['name' => 'Mario', 'surname' => 'Rossi', 'gender' => 'M'],
    ['name' => 'Anna', 'surname' => 'Verdi', 'gender' => 'F'],
    ['name' => 'Maria', 'surname' => 'fifi', 'gender' => 'F']
];

foreach ($users as $user) {
    $saluto = "Buongiorno ";
    if ($user['gender'] === 'M') {
        $saluto = " Buongiorno Sig. ";
    } elseif ($user['gender'] === 'F') {
        $saluto = " Buongiorno Sig.ra ";
    }
    echo $saluto . $user['name'] . " " . $user['surname'] ;
    }


