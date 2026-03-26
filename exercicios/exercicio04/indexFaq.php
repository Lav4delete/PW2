<?php

require __DIR__ . "/../../source/autoload.php";

use source\Models\Faq\Type;
use source\Models\Faq\Question;

$typeOne = new Type(1, "inscrições");
$typeTwo = new Type(2, "Sobre o Evento");

$questionOne = new Question(1, "Qual a data do evento?", "20/05", 2);
$questionTwo = new Question(2,"Qual o lugar do evento?", "No campus IFSUL - charqueadas", 2);

$typeOne->show();
$typeTwo->show();

$questionOne->show();
$questionTwo->show();

