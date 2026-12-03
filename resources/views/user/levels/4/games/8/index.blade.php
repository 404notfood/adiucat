@php
$level = 4;
$index = 8;
$name = 'Estació Autobuses';

$exercices = [
    "01" => [
        "text" => "El nom antic de Tarragona era _TROU_.",
        "answers" => ["Tarraco","Terragona ","Terra Dragona",],
        "answer" => 0
    ],
    "02" => [
        "text" => "A Tarragona, si vols una cervesa amb llimonada, demana _TROU_.",
        "answers" => ["una panxa ","un xampú ","una dutxa ",],
        "answer" => 1
    ],
    "03" => [
        "text" => "Tot passejant per Tarragona, et pots trobar la rèplica d'una romana molt famosa, _TROU_.",
        "answers" => ["la lloba capitolina alletant Ròmul i Rem","la capella Sixtina, això sí, en miniatura","la Bocca della Verità, però tancada",],
        "answer" => 0
    ],
    "04" => [
        "text" => "El concurs de castells de Tarragona té lloc cada dos anys_TROU_.",
        "answers" => ["al castell ","a la platja ","a la plaça de braus",],
        "answer" => 2
    ],
    "05" => [
        "text" => "La plaça de l'Esperidió de Tarragona té el nom _TROU_.",
        "answers" => ["d'un home d'una força increïble de la fi del segle XIX","d'un edifici romà especialment ben conservat","d'una especialitat gastronòmica tarragonina ",],
        "answer" => 0
    ],
    "06" => [
        "text" => "Cada any, el festival Tarraco Viva celebra a Tarragona _TROU_.",
        "answers" => ["el pessebre vivent","el body painting","l'època romana",],
        "answer" => 2
    ],
    "07" => [
        "text" => "A Tarragona, si dius que vas « a tocar ferro », vol dir que_TROU_.",
        "answers" => ["puges la Rambla fins al balcó del Mediterrani ","baixes a la cripta de la catedral ","vas a l'aeroport a agafar l'avió",],
        "answer" => 0
    ],
    "08" => [
        "text" => "Si vols tornar amb un vi de Tarragona, compraràs un _TROU_.",
        "answers" => ["Priorat","Vi dolç","Costers del Segre",],
        "answer" => 0
    ],
    "09" => [
        "text" => "On es disputaven les curses de carros?",
        "answers" => ["A l’aqüeducte","Al circ","A l’amfiteatre",],
        "answer" => 1
    ],
    "10" => [
        "text" => "Un casteller no se separa mai de _TROU_.",
        "answers" => ["les seves espardenyes","les seves ulleres","la seva faixa",],
        "answer" => 2
    ]
];
@endphp

@extends("layouts.exercice-qcm-texte-texte",array("exercices" => $exercices, "level" => $level, "index" => $index,
"name" => $name, 'step' => $index))
