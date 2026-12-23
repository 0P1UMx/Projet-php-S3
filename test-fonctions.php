<?php
// Vérifications manuelles de tronquer() pour quelques cas normaux et limites.
require_once __DIR__ . '/includes/fonctions.php';

var_dump(tronquer('Probabilités et statistiques', 15));
var_dump(tronquer('Court', 80));
var_dump(tronquer('Unmotbeaucouptroplongpourlalimite', 10));

// Dates proches, anciennes, invalides et futures pour depuisQuand().
var_dump(depuisQuand(date('Y-m-d H:i:s', time() - 30 * 60)));
var_dump(depuisQuand(date('Y-m-d H:i:s', time() - 3 * 3600)));
var_dump(depuisQuand(date('Y-m-d H:i:s', time() - 3 * 86400)));
var_dump(depuisQuand('date invalide'));
var_dump(depuisQuand(date('Y-m-d H:i:s', time() + 3600)));
