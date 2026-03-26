<?php

require __DIR__ . "/../../source/autoload.php";

use source\Models\Course\Instructor;
use source\Models\Course\Course;

$instrutor = new Instructor( degree:"Desing", bio:"trazendo a arte através da programação", name: "Lavínia", email:"lav@gmail.com", id:1);

$instrutor->show();

$curso = new Course(id:1, title:"Programação Web 2", hours:40, instructor:$instrutor);

$curso->show();