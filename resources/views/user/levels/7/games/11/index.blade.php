@php

$level = 7;
$index = 11;
$name = 'Camp Nou';

$exercices = [
    '01' => [
        'text'     => "En Roger i en Josep van viatjar el mes passat a València. Van visitar l’aquàrium, que els va agradar molt, però no van poder anar al museu de la Ciència, perquè estava tancat. Van aprofitar el cap de setmana per passejar pel centre de la ciutat i comprar regals per als seus familiars. El temps era agradable : feia sol, es van poder treure les jaquetes, però no van tenir calor.",
        'question' => 'En Roger i en Josep van visitar el museu de la Ciència de València.',
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '02' => [
        'text'     => "En Roger i en Josep van viatjar el mes passat a València. Van visitar l’aquàrium, que els va agradar molt, però no van poder anar al museu de la Ciència, perquè estava tancat. Van aprofitar el cap de setmana per passejar pel centre de la ciutat i comprar regals per als seus familiars. El temps era agradable : feia sol, es van poder treure les jaquetes, però no van tenir calor.",
        'question' => 'En Roger i en Josep aniran aviat a València.',
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '03' => [
        'text'     => "En Roger i en Josep van viatjar el mes passat a València. Van visitar l’aquàrium, que els va agradar molt, però no van poder anar al museu de la Ciència, perquè estava tancat. Van aprofitar el cap de setmana per passejar pel centre de la ciutat i comprar regals per als seus familiars. El temps era agradable : feia sol, es van poder treure les jaquetes, però no van tenir calor.",
        'question' => 'Feia bo quan en Roger i en Josep van anar a València. ',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '04' => [
        'text'     => "En Roger i en Josep van viatjar el mes passat a València. Van visitar l’aquàrium, que els va agradar molt, però no van poder anar al museu de la Ciència, perquè estava tancat. Van aprofitar el cap de setmana per passejar pel centre de la ciutat i comprar regals per als seus familiars. El temps era agradable : feia sol, es van poder treure les jaquetes, però no van tenir calor.",
        'question' => 'En Roger i en Josep van tenir fred a València. ',
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '05' => [
        'text'     => "En Roger i en Josep van viatjar el mes passat a València. Van visitar l’aquàrium, que els va agradar molt, però no van poder anar al museu de la Ciència, perquè estava tancat. Van aprofitar el cap de setmana per passejar pel centre de la ciutat i comprar regals per als seus familiars. El temps era agradable : feia sol, es van poder treure les jaquetes, però no van tenir calor.",
        'question' => 'En Roger i en Josep van visitar l’aquàrium de València. ',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '06' => [
        'text'     => "A Barcelona, hi ha placetes amb cafès i restaurants on podràs passar un bon moment prenent-te un cafè amb llet o una cervesa. Si vols tastar bons sucs de fruita, comprar dolços o menjar a qualsevol hora, al barri gòtic o al Raval sempre hi trobaràs quelcom que t'agradi. Si tens fred, o al contrari massa calor, podràs anar a visitar un dels museus del centre antic de la ciutat, com per exemple el museu Picasso, el museu marítim.",
        'question' => 'Aquest text dóna consells per gaudir de Barcelona',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '07' => [
        'text'     => "A Barcelona, hi ha placetes amb cafès i restaurants on podràs passar un bon moment prenent-te un cafè amb llet o una cervesa. Si vols tastar bons sucs de fruita, comprar dolços o menjar a qualsevol hora, al barri gòtic o al Raval sempre hi trobaràs quelcom que t'agradi. Si tens fred, o al contrari massa calor, podràs anar a visitar un dels museus del centre antic de la ciutat, com per exemple el museu Picasso, el museu marítim.",
        'question' => "Aquest text explica records d'un viatge a Barcelona",
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '08' => [
        'text'     => "A Barcelona, hi ha placetes amb cafès i restaurants on podràs passar un bon moment prenent-te un cafè amb llet o una cervesa. Si vols tastar bons sucs de fruita, comprar dolços o menjar a qualsevol hora, al barri gòtic o al Raval sempre hi trobaràs quelcom que t'agradi. Si tens fred, o al contrari massa calor, podràs anar a visitar un dels museus del centre antic de la ciutat, com per exemple el museu Picasso, el museu marítim.",
        'question' => 'A Barcelona, és fàcil de trobar llocs on menjar i beure a tota hora ',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '09' => [
        'text'     => "A Barcelona, hi ha placetes amb cafès i restaurants on podràs passar un bon moment prenent-te un cafè amb llet o una cervesa. Si vols tastar bons sucs de fruita, comprar dolços o menjar a qualsevol hora, al barri gòtic o al Raval sempre hi trobaràs quelcom que t'agradi. Si tens fred, o al contrari massa calor, podràs anar a visitar un dels museus del centre antic de la ciutat, com per exemple el museu Picasso, el museu marítim.",
        'question' => 'El museu Picasso és al centre antic de Barcelona',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '10' => [
        'text'     => "A Barcelona, hi ha placetes amb cafès i restaurants on podràs passar un bon moment prenent-te un cafè amb llet o una cervesa. Si vols tastar bons sucs de fruita, comprar dolços o menjar a qualsevol hora, al barri gòtic o al Raval sempre hi trobaràs quelcom que t'agradi. Si tens fred, o al contrari massa calor, podràs anar a visitar un dels museus del centre antic de la ciutat, com per exemple el museu Picasso, el museu marítim.",
        'question' => 'Al museu marítim de Barcelona, hi fa molt fred ',
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '11' => [
        'text'     => "- Què et sembla si anem a passar un cap de setmana en un poblet a la vora del mar?
<br/>- Jo preferiria anar uns dies a la muntanya.
<br/>- A la muntanya, en plen estiu?
<br/>- Sí, a la platja hi haurà molts turistes i no podrem estar tranquils. Si anem a la muntanya, podrem fer llargues passejades, i tindrem un temps més fresc que a la platja.
<br/>- Et proposo que anem uns dies a la muntanya aquest estiu, i a la tardor anirem a la vora del mar quan encara no faci fred. Què et sembla?
<br/>- Perfecte! Així passarem dos caps de setmana lluny de casa, descansarem, passejarem i ens ho passarem molt bé.",
        'question' => "Els personatges s'expliquen les seves vacances passades.",
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '12' => [
        'text'     => "- Què et sembla si anem a passar un cap de setmana en un poblet a la vora del mar?
<br/>- Jo preferiria anar uns dies a la muntanya.
<br/>- A la muntanya, en plen estiu?
<br/>- Sí, a la platja hi haurà molts turistes i no podrem estar tranquils. Si anem a la muntanya, podrem fer llargues passejades, i tindrem un temps més fresc que a la platja.
<br/>- Et proposo que anem uns dies a la muntanya aquest estiu, i a la tardor anirem a la vora del mar quan encara no faci fred. Què et sembla?
<br/>- Perfecte! Així passarem dos caps de setmana lluny de casa, descansarem, passejarem i ens ho passarem molt bé.",
        'question' => 'Els personatges organitzen les seves pròximes vacances. ',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '13' => [
        'text'     => "- Què et sembla si anem a passar un cap de setmana en un poblet a la vora del mar?
<br/>- Jo preferiria anar uns dies a la muntanya.
<br/>- A la muntanya, en plen estiu?
<br/>- Sí, a la platja hi haurà molts turistes i no podrem estar tranquils. Si anem a la muntanya, podrem fer llargues passejades, i tindrem un temps més fresc que a la platja.
<br/>- Et proposo que anem uns dies a la muntanya aquest estiu, i a la tardor anirem a la vora del mar quan encara no faci fred. Què et sembla?
<br/>- Perfecte! Així passarem dos caps de setmana lluny de casa, descansarem, passejarem i ens ho passarem molt bé.",
        'question' => 'Un dels personatges vol anar a passar uns dies a la platja.',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '14' => [
        'text'     => "- Què et sembla si anem a passar un cap de setmana en un poblet a la vora del mar?
<br/>- Jo preferiria anar uns dies a la muntanya.
<br/>- A la muntanya, en plen estiu?
<br/>- Sí, a la platja hi haurà molts turistes i no podrem estar tranquils. Si anem a la muntanya, podrem fer llargues passejades, i tindrem un temps més fresc que a la platja.
<br/>- Et proposo que anem uns dies a la muntanya aquest estiu, i a la tardor anirem a la vora del mar quan encara no faci fred. Què et sembla?
<br/>- Perfecte! Així passarem dos caps de setmana lluny de casa, descansarem, passejarem i ens ho passarem molt bé.",
        'question' => 'Un dels personatges vol anar a passar uns dies a la muntanya.',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '15' => [
        'text'     => "- Què et sembla si anem a passar un cap de setmana en un poblet a la vora del mar?
<br/>- Jo preferiria anar uns dies a la muntanya.
<br/>- A la muntanya, en plen estiu?
<br/>- Sí, a la platja hi haurà molts turistes i no podrem estar tranquils. Si anem a la muntanya, podrem fer llargues passejades, i tindrem un temps més fresc que a la platja.
<br/>- Et proposo que anem uns dies a la muntanya aquest estiu, i a la tardor anirem a la vora del mar quan encara no faci fred. Què et sembla?
<br/>- Perfecte! Així passarem dos caps de setmana lluny de casa, descansarem, passejarem i ens ho passarem molt bé.",
        'question' => 'Els personatges passaran uns dies a la platja aquest estiu.',
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '16' => [
        'text'     => "- Què et sembla si anem a passar un cap de setmana en un poblet a la vora del mar?
<br/>- Jo preferiria anar uns dies a la muntanya.
<br/>- A la muntanya, en plen estiu?
<br/>- Sí, a la platja hi haurà molts turistes i no podrem estar tranquils. Si anem a la muntanya, podrem fer llargues passejades, i tindrem un temps més fresc que a la platja.
<br/>- Et proposo que anem uns dies a la muntanya aquest estiu, i a la tardor anirem a la vora del mar quan encara no faci fred. Què et sembla?
<br/>- Perfecte! Així passarem dos caps de setmana lluny de casa, descansarem, passejarem i ens ho passarem molt bé.",
        'question' => 'Els personatges passaran uns dies a la muntanya aquest hivern',
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '17' => [
        'text'     => "- Bon dia, posi'm mig quilo d'aquestes maduixes si us plau.
<br/>- Seran boníssimes amb una miqueta de sucre i de suc de llimona. Vol que li posi una llimona?
<br/>- No cal, gràcies, a casa tenim un llimoner.
<br/>- Que bé! Vol alguna cosa més?
<br/>- Res més, gràcies. Té canvi? Només tinc un bitllet de deu euros, em sap greu.
<br/>- Sí, sí, no es preocupi. Tingui, vuit euros, que fan deu.
<br/>- Gràcies. Sap a quina hora obren la parada de peix d'aquí al costat?
<br/>- Els dilluns estan tancats. Però hi ha una peixateria quan sortiu a mà dreta. Tenen bons productes.
<br/>- Gràcies, adéu, fins aviat.
<br/>- Bona setmana, adéu.",
        'question' => 'Es una escena entre un venedor i un comprador en una peixateria. ',
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '18' => [
        'text'     => "- Bon dia, posi'm mig quilo d'aquestes maduixes si us plau.
<br/>- Seran boníssimes amb una miqueta de sucre i de suc de llimona. Vol que li posi una llimona?
<br/>- No cal, gràcies, a casa tenim un llimoner.
<br/>- Que bé! Vol alguna cosa més?
<br/>- Res més, gràcies. Té canvi? Només tinc un bitllet de deu euros, em sap greu.
<br/>- Sí, sí, no es preocupi. Tingui, vuit euros, que fan deu.
<br/>- Gràcies. Sap a quina hora obren la parada de peix d'aquí al costat?
<br/>- Els dilluns estan tancats. Però hi ha una peixateria quan sortiu a mà dreta. Tenen bons productes.
<br/>- Gràcies, adéu, fins aviat.
<br/>- Bona setmana, adéu.",
        'question' => 'El comprador compra per deu euros de maduixes.',
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
    '19' => [
        'text'     => "- Bon dia, posi'm mig quilo d'aquestes maduixes si us plau.
<br/>- Seran boníssimes amb una miqueta de sucre i de suc de llimona. Vol que li posi una llimona?
<br/>- No cal, gràcies, a casa tenim un llimoner.
<br/>- Que bé! Vol alguna cosa més?
<br/>- Res més, gràcies. Té canvi? Només tinc un bitllet de deu euros, em sap greu.
<br/>- Sí, sí, no es preocupi. Tingui, vuit euros, que fan deu.
<br/>- Gràcies. Sap a quina hora obren la parada de peix d'aquí al costat?
<br/>- Els dilluns estan tancats. Però hi ha una peixateria quan sortiu a mà dreta. Tenen bons productes.
<br/>- Gràcies, adéu, fins aviat.
<br/>- Bona setmana, adéu.",
        'question' => 'El comprador compra per dos euros de fruita.',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '20' => [
        'text'     => "- Bon dia, posi'm mig quilo d'aquestes maduixes si us plau.
<br/>- Seran boníssimes amb una miqueta de sucre i de suc de llimona. Vol que li posi una llimona?
<br/>- No cal, gràcies, a casa tenim un llimoner.
<br/>- Que bé! Vol alguna cosa més?
<br/>- Res més, gràcies. Té canvi? Només tinc un bitllet de deu euros, em sap greu.
<br/>- Sí, sí, no es preocupi. Tingui, vuit euros, que fan deu.
<br/>- Gràcies. Sap a quina hora obren la parada de peix d'aquí al costat?
<br/>- Els dilluns estan tancats. Però hi ha una peixateria quan sortiu a mà dreta. Tenen bons productes.
<br/>- Gràcies, adéu, fins aviat.
<br/>- Bona setmana, adéu.",
        'question' => 'La parada de peix del costat està tancada. ',
        'answers' => ['Sí', 'No'],
        'answer' => 0,
    ],
    '21' => [
        'text'     => "- Bon dia, posi'm mig quilo d'aquestes maduixes si us plau.
<br/>- Seran boníssimes amb una miqueta de sucre i de suc de llimona. Vol que li posi una llimona?
<br/>- No cal, gràcies, a casa tenim un llimoner.
<br/>- Que bé! Vol alguna cosa més?
<br/>- Res més, gràcies. Té canvi? Només tinc un bitllet de deu euros, em sap greu.
<br/>- Sí, sí, no es preocupi. Tingui, vuit euros, que fan deu.
<br/>- Gràcies. Sap a quina hora obren la parada de peix d'aquí al costat?
<br/>- Els dilluns estan tancats. Però hi ha una peixateria quan sortiu a mà dreta. Tenen bons productes.
<br/>- Gràcies, adéu, fins aviat.
<br/>- Bona setmana, adéu.",
        'question' => "L'escena té lloc un diumenge.",
        'answers' => ['Sí', 'No'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte-question', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
