<?php
require_once 'modele/ModeleFront.php';

$modF = new ModeleFront();

var_dump($modF->getLesCategories());

var_dump($modF->getLesProduitsDeCategorie('CH'));
?>