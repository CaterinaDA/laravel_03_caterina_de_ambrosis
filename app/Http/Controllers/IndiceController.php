<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndiceController extends Controller
{
    public function viaggi()
    {
        $viaggi = [
            ['id' => 1, 'titolo' => 'Weekend a Lisbona', 'preview' => 'Cosa vedere in 3 giorni a Lisbona.', 'testo' => 'Lisbona è perfetta per un weekend lungo: quartieri come Alfama e Bairro Alto, il tram 28, il Castello di São Jorge e le viste panoramiche dai miradouros. Non dimenticare di assaggiare i pastel de nata a Belém e fare una passeggiata lungo il Tago.', 'img' => '/media/lisbona.jpg'],
            ['id' => 2, 'titolo' => 'Una settimana a Santorini', 'preview' => 'Perchè scegliere una settimana a Santorini...', 'testo' => 'Santorini è una delle isole più iconiche della Grecia: acque blu incredibilmente limpide, case bianche a picco sulla Caldera e tramonti famosi in tutto il mondo. In una settimana puoi esplorare Oia e Fira, rilassarti sulle spiagge nere di Perissa, visitare il sito archeologico di Akrotiri e fare una gita in barca fino al vulcano. La cucina locale, con pomodorini, feta e pesce fresco, completa un viaggio indimenticabile', 'img' => '/media/santorini.jpg'],
            ['id' => 3, 'titolo' => 'Tokyo per la prima volta', 'preview' => 'Guida essenziale per non perdersi tra quartieri, metro e cultura giapponese.', 'testo' => 'Tokyo può sembrare enorme e caotica, ma organizzando le giornate per zone (Shibuya, Shinjuku, Asakusa, Akihabara) diventa gestibile. La metro è puntualissima, conviene usare una card ricaricabile. Rispetta le regole locali e prova la cucina giapponese oltre il sushi classico.', 'img' => '/media/tokyo.jpg'],
        ];
        return view('viaggi', ['viaggi' => $viaggi]);
    }

    public function travel($id)
    {
        $viaggi = [
            ['id' => 1, 'titolo' => 'Weekend a Lisbona', 'preview' => 'Cosa vedere in 3 giorni a Lisbona.', 'testo' => 'Lisbona è perfetta per un weekend lungo: quartieri come Alfama e Bairro Alto, il tram 28, il Castello di São Jorge e le viste panoramiche dai miradouros. Non dimenticare di assaggiare i pastel de nata a Belém e fare una passeggiata lungo il Tago.', 'img' => '/media/lisbona.jpg'],
            ['id' => 2, 'titolo' => 'Una settimana a Santorini', 'preview' => 'Perchè scegliere una settimana a Santorini...', 'testo' => 'Santorini è una delle isole più iconiche della Grecia: acque blu incredibilmente limpide, case bianche a picco sulla Caldera e tramonti famosi in tutto il mondo. In una settimana puoi esplorare Oia e Fira, rilassarti sulle spiagge nere di Perissa, visitare il sito archeologico di Akrotiri e fare una gita in barca fino al vulcano. La cucina locale, con pomodorini, feta e pesce fresco, completa un viaggio indimenticabile', 'img' => '/media/santorini.jpg'],
            ['id' => 3, 'titolo' => 'Tokyo per la prima volta', 'preview' => 'Guida essenziale per non perdersi tra quartieri, metro e cultura giapponese.', 'testo' => 'Tokyo può sembrare enorme e caotica, ma organizzando le giornate per zone (Shibuya, Shinjuku, Asakusa, Akihabara) diventa gestibile. La metro è puntualissima, conviene usare una card ricaricabile. Rispetta le regole locali e prova la cucina giapponese oltre il sushi classico.', 'img' => '/media/tokyo.jpg'],
        ];
        foreach ($viaggi as $viaggio) {
            if ($id == $viaggio['id']) {
                return view('viaggi.travel', ['viaggio' => $viaggio]);
            }
        }
    }
}
