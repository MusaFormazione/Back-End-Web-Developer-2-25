<?php

// ============================================================================
// Dati di partenza per l'esercizio "Capitan Babbo Navale"
// Potete copiare questi array dentro un blocco @php ... @endphp nelle viste
// oppure usarli direttamente nelle rotte in routes/web.php (o in config/).
// ============================================================================

$ciurma = [
    [
        'nome' => 'Capitan Babbo Navale',
        'ruolo' => 'Capitano della Renna Nera',
        'descrizione' => 'Solca i mari ghiacciati da secoli con la sua barba bianca intrecciata e una bussola che punta sempre verso il camino più vicino.',
    ],
    [
        'nome' => 'Rudolph Occhio-di-Faro',
        'ruolo' => 'Vedetta di prua',
        'descrizione' => 'Con il suo naso luminoso guida la nave-slitta anche nelle tempeste di neve più fitte senza mai urtare un iceberg.',
    ],
    [
        'nome' => 'Gingillo il Quartiermastro',
        'ruolo' => 'Responsabile dei pacchi e del bottino',
        'descrizione' => 'Tiene i conti dei dobloni di cioccolato e verifica che nessun regalo finisca fuori bordo durante gli arrembaggi.',
    ],
    [
        'nome' => 'Biscottina Manolesta',
        'ruolo' => 'Nostromo e maestra di nodi',
        'descrizione' => 'Riesce a impacchettare un galeone intero con un solo fiocco rosso e un nodo parlato in meno di trenta secondi.',
    ],
];

$missioni = [
    [
        'id' => 1,
        'titolo' => 'Arrembaggio al Galeone dei Panettoni',
        'categoria' => 'dolci',
        'descrizione' => 'Intercettare al largo dello Stretto di Cannella il mercantile carico di panettoni artigianali e riportarne una scorta al Polo Nord.',
        'dobloni_cioccolato' => 350,
        'disponibile' => true,
        'tempesta_neve' => false,
        'nota_capitano' => 'Attenzione: controllare che siano tutti senza canditi, altrimenti la ciurma si ammutina.',
    ],
    [
        'id' => 2,
        'titolo' => 'Sbarco segreto sull\'Isola dei Giocattoli',
        'categoria' => 'isole',
        'descrizione' => 'Raggiungere all\'alba la baia nascosta e recuperare tre casse di trenini di legno smarrite durante la spedizione dello scorso inverno.',
        'dobloni_cioccolato' => 500,
        'disponibile' => true,
        'tempesta_neve' => true,
        'nota_capitano' => 'Portate ramponi, sciabole di zucchero e lanterne antivento.',
    ],
    [
        'id' => 3,
        'titolo' => 'Consegna lampo sui tetti di Tortuga',
        'categoria' => 'regali',
        'descrizione' => 'Calare i pacchi nei camini del porto prima dell\'alta marea senza svegliare i pappagalli di guardia.',
        'dobloni_cioccolato' => 280,
        'disponibile' => true,
        'tempesta_neve' => false,
    ],
    [
        'id' => 4,
        'titolo' => 'Scorta alla Flotta del Torrone',
        'categoria' => 'galeoni',
        'descrizione' => 'Proteggere tre brigantini carichi di torrone morbido dagli assalti dei corsari del Grinch lungo la rotta del Sud.',
        'dobloni_cioccolato' => 620,
        'disponibile' => false,
        'tempesta_neve' => true,
        'nota_capitano' => 'Ciurma già al completo: servono solo cannoni ad acqua calda di riserva.',
    ],
    [
        'id' => 5,
        'titolo' => 'Caccia al Relitto delle Letterine',
        'categoria' => 'regali',
        'descrizione' => 'Recuperare il baule impermeabile pieno di letterine caduto in mare durante una burrasca di dicembre.',
        'dobloni_cioccolato' => 410,
        'disponibile' => true,
        'tempesta_neve' => true,
    ],
    [
        'id' => 6,
        'titolo' => 'Rifornimento all\'Atollo dello Zenzero',
        'categoria' => 'dolci',
        'descrizione' => 'Caricare nella stiva spezie, cannella e biscotti allo zenzero per tutta la traversata della Vigilia.',
        'dobloni_cioccolato' => 190,
        'disponibile' => true,
        'tempesta_neve' => false,
    ],
    [
        'id' => 7,
        'titolo' => 'Rotta dell\'Iceberg Scintillante',
        'categoria' => 'isole',
        'descrizione' => 'Mappare il passaggio segreto tra i ghiacci per accorciare di due ore la consegna dei regali nell\'emisfero nord.',
        'dobloni_cioccolato' => 470,
        'disponibile' => false,
        'tempesta_neve' => true,
        'nota_capitano' => 'Spedizione affidata direttamente a Rudolph per la visibilità ridotta.',
    ],
    [
        'id' => 8,
        'titolo' => 'Ispezione del Galeone Fantasma di Mezzanotte',
        'categoria' => 'galeoni',
        'descrizione' => 'Avvistata una nave piena di lucine intermittenti alla deriva: salire a bordo e verificare se trasporta regali dimenticati.',
        'dobloni_cioccolato' => 540,
        'disponibile' => true,
        'tempesta_neve' => false,
    ],
];
