<?php

namespace Database\Seeders;

/** Seeds 30 public Sweden road-trip routes. */
class SwedenRoadTripRouteSeeder extends RoadTripRouteSeeder
{
    protected function routes(): array
    {
        return [
            ['SE: Stockholm to Uppsala', 'Capital to the university city.', [['Stockholm', 59.3293, 18.0686], ['Märsta', 59.6250, 17.8540], ['Uppsala', 59.8586, 17.6389]]],
            ['SE: Stockholm Archipelago to Vaxholm', 'Gateway to the islands.', [['Stockholm', 59.3293, 18.0686], ['Lidingö', 59.3650, 18.1500], ['Vaxholm', 59.4020, 18.3500]]],
            ['SE: Stockholm to Sigtuna and Gripsholm', 'Viking-age town and castle.', [['Stockholm', 59.3293, 18.0686], ['Sigtuna', 59.6170, 17.7230], ['Strängnäs', 59.3770, 17.0310], ['Gripsholm Castle', 59.2540, 17.2160]]],
            ['SE: Stockholm to Örebro', 'E20 west through Mälaren.', [['Stockholm', 59.3293, 18.0686], ['Södertälje', 59.1955, 17.6253], ['Eskilstuna', 59.3710, 16.5077], ['Örebro', 59.2753, 15.2134]]],
            ['SE: Gothenburg to Marstrand', 'West coast archipelago.', [['Gothenburg', 57.7089, 11.9746], ['Kungälv', 57.8700, 11.9800], ['Marstrand', 57.8870, 11.5850]]],
            ['SE: Bohuslän Coast: Gothenburg to Smögen', 'Granite coast fishing villages.', [['Gothenburg', 57.7089, 11.9746], ['Tjörn', 58.0100, 11.6000], ['Lysekil', 58.2750, 11.4360], ['Smögen', 58.3560, 11.2200]]],
            ['SE: Gothenburg to Borås and Ulricehamn', 'Västergötland lakes.', [['Gothenburg', 57.7089, 11.9746], ['Borås', 57.7210, 12.9401], ['Ulricehamn', 57.7900, 13.4150]]],
            ['SE: Gothenburg to Halmstad Coast', 'Halland beaches.', [['Gothenburg', 57.7089, 11.9746], ['Kungsbacka', 57.4870, 12.0760], ['Varberg', 57.1057, 12.2508], ['Halmstad', 56.6745, 12.8578]]],
            ['SE: Malmö to Ystad and Österlen', 'Skåne coastal artists\' road.', [['Malmö', 55.6050, 13.0038], ['Trelleborg', 55.3750, 13.1570], ['Ystad', 55.4295, 13.8200], ['Simrishamn', 55.5560, 14.3500]]],
            ['SE: Malmö to Helsingborg', 'Öresund coast and Kullaberg.', [['Malmö', 55.6050, 13.0038], ['Landskrona', 55.8700, 12.8300], ['Helsingborg', 56.0465, 12.6945]]],
            ['SE: Helsingborg to Kullaberg', 'Peninsula nature reserve.', [['Helsingborg', 56.0465, 12.6945], ['Höganäs', 56.2000, 12.5560], ['Kullaberg', 56.2980, 12.4510]]],
            ['SE: Kalmar to Öland Bridge and Borgholm', 'Long bridge to the island.', [['Kalmar', 56.6634, 16.3567], ['Öland Bridge', 56.6650, 16.4400], ['Borgholm', 56.8780, 16.6560]]],
            ['SE: Öland Island Length', 'Windmills and Alvar plain.', [['Färjestaden', 56.6500, 16.4500], ['Eketorp', 56.2860, 16.4900], ['Ottenby', 56.2000, 16.4000]]],
            ['SE: Gotland: Visby to Fårö', 'Medieval walled town to rauk stacks.', [['Visby', 57.6348, 18.2948], ['Slite', 57.7060, 18.8000], ['Fårösund', 57.8700, 19.0500], ['Fårö Lighthouse', 57.9200, 19.1000]]],
            ['SE: Linköping to Norrköping and Söderköping', 'Göta Canal towns.', [['Linköping', 58.4108, 15.6214], ['Norrköping', 58.5877, 16.1924], ['Söderköping', 58.4800, 16.3200]]],
            ['SE: Göta Canal: Motala to Vadstena', 'Lake Vättern shoreline.', [['Motala', 58.5380, 15.0370], ['Borensberg', 58.5640, 15.2970], ['Vadstena', 58.4480, 14.8860]]],
            ['SE: Jönköping to Gränna', 'Polkagris town on Vättern.', [['Jönköping', 57.7826, 14.1618], ['Huskvarna', 57.7900, 14.2800], ['Gränna', 58.0260, 14.4570]]],
            ['SE: Dalarna: Mora to Rättvik', 'Siljan lake ring.', [['Mora', 61.0070, 14.5400], ['Leksand', 60.7300, 14.9900], ['Rättvik', 60.8900, 15.1200]]],
            ['SE: Falun to Dalarna Handicrafts Villages', 'Copper mine to Dala horses.', [['Falun', 60.6065, 15.6264], ['Nusnäs', 60.8300, 14.8500], ['Mora', 61.0070, 14.5400]]],
            ['SE: Sundsvall to Höga Kusten', 'High Coast UNESCO bridge.', [['Sundsvall', 62.3908, 17.3069], ['Härnösand', 62.6320, 17.9400], ['Höga Kusten Bridge', 62.8100, 18.0800], ['Örnsköldsvik', 63.2900, 18.7150]]],
            ['SE: Östersund to Åre', 'Jämtland mountains.', [['Östersund', 63.1792, 14.6357], ['Mörsil', 63.3100, 13.6700], ['Åre', 63.3990, 13.0820]]],
            ['SE: Åre to Trondheim Border', 'E14 to the Norwegian border.', [['Åre', 63.3990, 13.0820], ['Duved', 63.3900, 12.9300], ['Storlien', 63.3100, 12.1100]]],
            ['SE: Umeå to Skellefteå', 'Norrland coast on E4.', [['Umeå', 63.8258, 20.2630], ['Lövånger', 64.3640, 21.3000], ['Skellefteå', 64.7507, 20.9528]]],
            ['SE: Luleå to Boden and Gammelstad', 'Church town World Heritage.', [['Luleå', 65.5848, 22.1547], ['Gammelstad', 65.6400, 22.0200], ['Boden', 65.8250, 21.6890]]],
            ['SE: Kiruna to Abisko', 'Arctic Circle road to the lights.', [['Kiruna', 67.8558, 20.2253], ['Torneträsk', 68.2300, 19.4700], ['Abisko', 68.3500, 18.8300]]],
            ['SE: Jokkmokk to Gällivare', 'Sami culture and Arctic Circle.', [['Jokkmokk', 66.6067, 19.8220], ['Arctic Circle', 66.5630, 20.0000], ['Gällivare', 67.1380, 20.6600]]],
            ['SE: Karlstad to Lake Vänern Shores', 'Värmland lakes.', [['Karlstad', 59.3793, 13.5036], ['Kristinehamn', 59.3090, 14.1080], ['Mariestad', 58.7090, 13.8230]]],
            ['SE: Vänersborg to Trollhättan Falls', 'Götaälv valley.', [['Vänersborg', 58.3800, 12.3230], ['Trollhättan', 58.2837, 12.2886], ['Lilla Edet', 58.1340, 12.1260]]],
            ['SE: Ystad to Kivik and Brösarp Hills', 'Skåne apple orchards.', [['Ystad', 55.4295, 13.8200], ['Brösarp', 55.7200, 14.1000], ['Kivik', 55.6770, 14.2400]]],
            ['SE: Stockholm to Nynäshamn', 'Southern coast to the Gotland ferry.', [['Stockholm', 59.3293, 18.0686], ['Haninge', 59.1700, 18.1400], ['Nynäshamn', 58.9030, 17.9500]]],
        ];
    }
}
