<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/chi-siamo', function () {
    return view('chi-siamo');
})->name('chi-siamo');

Route::get('/servizi', function () {
    $articoli = [
        [
            'id' => 1,
            'titolo' => 'Crisi climatica: oltre i titoli',
            'sottotitolo' => 'Analisi sulle cause e conseguenze globali',
            'contenuto' => 'Il cambiamento climatico è una sfida epocale che richiede risposte concrete...',
            'autore' => 'Redazione Ambiente',
        ],
        [
            'id' => 2,
            'titolo' => 'Tecnologia e società: un equilibrio fragile',
            'sottotitolo' => 'Come l’innovazione digitale cambia la vita',
            'contenuto' => 'L’intelligenza artificiale, i social e la sorveglianza digitale stanno ridefinendo il nostro modo di vivere...',
            'autore' => 'Redazione Tech',
        ],
        [
            'id' => 3,
            'titolo' => 'Intelligenza artificiale: opportunità e rischi',
            'sottotitolo' => 'Come l’AI sta trasformando il lavoro e la società',
            'contenuto' => 'Dalla medicina alla giustizia, l’intelligenza artificiale sta rivoluzionando interi settori. Ma quali sono i limiti etici e i pericoli di un uso incontrollato?',
            'autore' => 'Redazione Innovazione',
        ],
        [
            'id' => 4,
            'titolo' => 'Cultura digitale: generazione connessa',
            'sottotitolo' => 'L’impatto dei social media sulle nuove generazioni',
            'contenuto' => 'La vita online è diventata parte integrante dell’identità giovanile. Tra creatività e dipendenza, quali sono le sfide educative del futuro?',
            'autore' => 'Redazione Società',
        ],
    ];
    
    return view('servizi', compact('articoli'));
})->name('servizi');

Route::get('/articoli/{id}', function ($id) {
    $articoli = [
        [
            'id' => 1,
            'titolo' => 'Crisi climatica: oltre i titoli',
            'sottotitolo' => 'Analisi sulle cause e conseguenze globali',
            'contenuto' => 'Il cambiamento climatico è una sfida epocale che richiede risposte concrete...',
            'autore' => 'Redazione Ambiente',
        ],
        [
            'id' => 2,
            'titolo' => 'Tecnologia e società: un equilibrio fragile',
            'sottotitolo' => 'Come l’innovazione digitale cambia la vita',
            'contenuto' => 'L’intelligenza artificiale, i social e la sorveglianza digitale stanno ridefinendo il nostro modo di vivere...',
            'autore' => 'Redazione Tech',
        ],
        [
            'id' => 3,
            'titolo' => 'Intelligenza artificiale: opportunità e rischi',
            'sottotitolo' => 'Come l’AI sta trasformando il lavoro e la società',
            'contenuto' => 'Dalla medicina alla giustizia, l’intelligenza artificiale sta rivoluzionando interi settori. Ma quali sono i limiti etici e i pericoli di un uso incontrollato?',
            'autore' => 'Redazione Innovazione',
        ],
        [
            'id' => 4,
            'titolo' => 'Cultura digitale: generazione connessa',
            'sottotitolo' => 'L’impatto dei social media sulle nuove generazioni',
            'contenuto' => 'La vita online è diventata parte integrante dell’identità giovanile. Tra creatività e dipendenza, quali sono le sfide educative del futuro?',
            'autore' => 'Redazione Società',
        ],
    ];
    
    $articolo = null;
    foreach ($articoli as $articolo) {
        if ($articolo['id'] == $id) {
            $articolo = $articolo;
            break;
        }
    }
    return view('articolo', ['articolo' => $articolo]);
})->name('articoli');


