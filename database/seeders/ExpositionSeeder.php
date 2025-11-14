<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Exposition;
use Illuminate\Support\Facades\DB;

class ExpositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $expositions = [
            //  Geschiedenis
            [
                'title' => 'Industriële Revolutie',
                'category' => 'geschiedenis',
                'year' => 1760,
                'image' => 'images/industrial-revolution-block.jpg',
                'description' => 'De Industriële Revolutie (ca. 1760–1840) markeerde de overgang van handwerk naar mechanische productie, aangestuurd door de stoommachine. Textiel, ijzer en later spoorwegen groeiden explosief, met Groot‑Brittannië als voortrekker. De verstedelijking nam sterk toe en arbeidsomstandigheden veranderden ingrijpend. De technologische vernieuwingen legden de basis voor de moderne industriële economie.',
            ],
            [
                'title' => 'Val van het Romeinse Rijk',
                'category' => 'geschiedenis',
                'year' => 476,
                'image' => 'images/romeinse-rijk-block-2.jpg',
                'description' => 'De val van het West‑Romeinse Rijk in 476 n.Chr. werd bezegeld toen de Germaanse leider Odoaker de laatste keizer, Romulus Augustulus, afzette. Eeuwenlange interne crises, economische druk en migraties van “barbaarse” volkeren hadden het rijk al uitgehold. Het Oost‑Romeinse (Byzantijnse) Rijk bleef nog bijna duizend jaar bestaan. De val betekende een politieke versnippering van West‑Europa en luidde de middeleeuwen in.',
            ],
            [
                'title' => 'Ottomaanse Rijk',
                'category' => 'geschiedenis',
                'year' => 1299,
                'image' => 'images/ottoman-empire-block.png',
                'description' => 'Het Ottomaanse Rijk ontstond rond 1299 in Anatolië en groeide uit tot een wereldrijk dat de Balkan, het Midden‑Oosten en Noord‑Afrika omvatte. In 1453 veroverde sultan Mehmet II Constantinopel, waarmee het Byzantijnse Rijk ten einde kwam. Het rijk kende een veelzijdige, meertalige samenleving met het millet‑systeem en periodes van hervorming zoals de Tanzimat. Na geleidelijke verzwakking viel het in 1922 uiteen, met de oprichting van de Republiek Turkije.',
            ],

            //  Figuren
            [
                'title' => 'Napoleon Bonaparte',
                'category' => 'figuren',
                'year' => 1769,
                'image' => 'images/napoleon.jpg',
                'description' => 'Napoleon Bonaparte (1769–1821) was een Franse generaal die in 1799 de macht greep en zich later tot keizer kroonde. Hij hervormde het bestuur en recht met de Code Napoléon en bouwde een sterk gecentraliseerde staat. Zijn oorlogen herschiepen de kaart van Europa, maar eindigden in nederlagen bij Leipzig en Waterloo. Napoleons erfenis leeft voort in moderne wetgeving en bestuurlijke structuren.',
            ],
            [
                'title' => 'Winston Churchill',
                'category' => 'figuren',
                'year' => 1874,
                'image' => 'images/churchill.jpg',
                'description' => 'Winston Churchill (1874–1965) was de Britse premier tijdens de cruciale fase van de Tweede Wereldoorlog (1940–1945). Met krachtige toespraken en diplomatie hield hij het Verenigd Koninkrijk in het verzet en smeedde hij de alliantie met de VS en de Sovjet‑Unie. Na de oorlog diende hij nogmaals als premier (1951–1955) en ontving hij de Nobelprijs voor Literatuur. Churchills leiderschap was inspirerend maar zijn koloniale opvattingen en beleid blijven onderwerp van debat.',
            ],
            [
                'title' => 'Fatih Sultan Mehmet',
                'category' => 'figuren',
                'year' => 1432,
                'image' => 'images/fatih-sultan-mehmet.jpg',
                'description' => 'Mehmet II (1432–1481), ook wel Fatih (“de Veroveraar”), werd beroemd door de verovering van Constantinopel in 1453. Daarmee beëindigde hij het Byzantijnse Rijk en maakte hij de stad tot het Ottomaanse centrum, Istanboel. Hij organiseerde bestuur en recht, stimuleerde handel en beschermde kunst en wetenschap. Zijn succes markeerde een keerpunt in de wereldgeschiedenis en versterkte de positie van het Ottomaanse Rijk.',
            ],

            //  Gevechten 
            [
                'title' => 'Slag bij Hastings',
                'category' => 'gevechten',
                'year' => 1066,
                'image' => 'images/hastings.jpg',
                'description' => 'De Slag bij Hastings (1066) bracht Willem de Veroveraar de Engelse troon. Zijn Normandische troepen overwonnen koning Harold II na een lange strijd, geholpen door tactieken zoals schijnterugtochten. De dood van Harold betekende het einde van de Angelsaksische heerschappij. De Normandische verovering veranderde recht, taal en bestuur van Engeland blijvend.',
            ],
            [
                'title' => 'Slag bij Agincourt',
                'category' => 'gevechten',
                'year' => 1415,
                'image' => 'images/agincourt.jpg',
                'description' => 'Bij Agincourt (1415), tijdens de Honderdjarige Oorlog, versloeg het Engelse leger van Hendrik V een veel grotere Franse strijdmacht. Modderige omstandigheden en het massale gebruik van de Engelse langeboog waren doorslaggevend. De Franse adel leed enorme verliezen, wat het Engelse prestige versterkte. De overwinning effende de weg naar het Verdrag van Troyes (1420).',
            ],
            [
                'title' => 'Slag bij Nicopolis',
                'category' => 'gevechten',
                'year' => 1396,
                'image' => 'images/nicopolis.jpg',
                'description' => 'De Slag bij Nicopolis (1396) was een grote kruistocht tegen de Ottomanen onder sultan Bayezid I. Een coalitie van Europese ridders leed een zware nederlaag, mede door overhaaste aanvallen en superieure Ottomaanse tactiek. Het resultaat verstevigde de Ottomaanse greep op de Balkan. De slag geldt als het einde van de grote middeleeuwse kruistochten in Zuidoost‑Europa.',
            ],
        ];

        foreach ($expositions as $expo) {
            Exposition::updateOrCreate(
                [
                    'title' => $expo['title'],
                    'category' => $expo['category'],
                ],
                [
                    'year' => $expo['year'] ?? null,
                    'image' => $expo['image'] ?? null,
                    'description' => $expo['description'] ?? null,
                ]
            );
        }
    }
}

