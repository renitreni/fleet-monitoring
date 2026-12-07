<?php

namespace Database\Seeders;

/** Seeds 30 public Israel road-trip routes. */
class IsraelRoadTripRouteSeeder extends RoadTripRouteSeeder
{
    protected function routes(): array
    {
        return [
            ['IL: Tel Aviv to Jerusalem', 'Route 1 up to the Judean hills.', [['Tel Aviv', 32.0853, 34.7818], ['Latrun', 31.8380, 34.9780], ['Jerusalem', 31.7683, 35.2137]]],
            ['IL: Tel Aviv to Haifa Coast', 'Route 2 along the Mediterranean.', [['Tel Aviv', 32.0853, 34.7818], ['Netanya', 32.3215, 34.8532], ['Caesarea', 32.5000, 34.8930], ['Haifa', 32.7940, 34.9896]]],
            ['IL: Haifa to Rosh Hanikra', 'Northern coast to the grottoes.', [['Haifa', 32.7940, 34.9896], ['Acre', 32.9281, 35.0820], ['Nahariya', 33.0058, 35.0940], ['Rosh Hanikra', 33.0900, 35.1090]]],
            ['IL: Haifa to Tiberias', 'Carmel to the Sea of Galilee.', [['Haifa', 32.7940, 34.9896], ['Nazareth', 32.6996, 35.3035], ['Mount Tabor', 32.6870, 35.3900], ['Tiberias', 32.7959, 35.5300]]],
            ['IL: Sea of Galilee Loop', 'Around the Kinneret.', [['Tiberias', 32.7959, 35.5300], ['Capernaum', 32.8810, 35.5750], ['Ein Gev', 32.7880, 35.6350], ['Tzemach', 32.7000, 35.5800]]],
            ['IL: Golan Heights: Katzrin to Mount Hermon', 'Volcanic plateau and wineries.', [['Katzrin', 32.9900, 35.6900], ['Nimrod Fortress', 33.2500, 35.7130], ['Majdal Shams', 33.2650, 35.7690], ['Mount Hermon Ski', 33.3100, 35.7700]]],
            ['IL: Tiberias to Safed', 'Mystic mountain city.', [['Tiberias', 32.7959, 35.5300], ['Rosh Pina', 32.9680, 35.5450], ['Safed', 32.9646, 35.4960]]],
            ['IL: Upper Galilee: Kiryat Shmona to Metula', 'Hula Valley and Tel Dan.', [['Kiryat Shmona', 33.2074, 35.5700], ['Tel Dan', 33.2490, 35.6520], ['Banias', 33.2490, 35.6930], ['Metula', 33.2800, 35.5780]]],
            ['IL: Jerusalem to Dead Sea', 'Descent to the lowest point on earth.', [['Jerusalem', 31.7683, 35.2137], ['Jericho', 31.8570, 35.4610], ['Qumran', 31.7410, 35.4590], ['Ein Gedi', 31.4530, 35.3880]]],
            ['IL: Dead Sea to Masada', 'Ancient fortress at sunrise.', [['Ein Gedi', 31.4530, 35.3880], ['Masada', 31.3156, 35.3536], ['Ein Bokek', 31.2000, 35.3600]]],
            ['IL: Dead Sea to Arad and Beersheba', 'Desert highway up the cliffs.', [['Ein Bokek', 31.2000, 35.3600], ['Arad', 31.2589, 35.2128], ['Beersheba', 31.2530, 34.7915]]],
            ['IL: Beersheba to Mitzpe Ramon', 'Negev highlands.', [['Beersheba', 31.2530, 34.7915], ['Sde Boker', 30.8700, 34.7860], ['Mitzpe Ramon', 30.6100, 34.8010]]],
            ['IL: Mitzpe Ramon to Eilat', 'Arava road south.', [['Mitzpe Ramon', 30.6100, 34.8010], ['Ein Yahav', 30.6500, 35.2200], ['Yotvata', 29.8870, 35.0700], ['Eilat', 29.5577, 34.9519]]],
            ['IL: Eilat Red Sea Coast', 'Coral Beach and Timna.', [['Eilat Marina', 29.5460, 34.9480], ['Coral Beach', 29.5100, 34.9200], ['Timna Park', 29.7900, 34.9500]]],
            ['IL: Jerusalem to Hebron Hills', 'Judean heartland.', [['Jerusalem', 31.7683, 35.2137], ['Bethlehem', 31.7054, 35.2024], ['Efrat', 31.6560, 35.1500]]],
            ['IL: Jerusalem to Ein Karem and Beit Shemesh', 'Valley of the Cross to Elah.', [['Jerusalem', 31.7683, 35.2137], ['Ein Karem', 31.7650, 35.1590], ['Beit Shemesh', 31.7470, 34.9880]]],
            ['IL: Tel Aviv to Beersheba', 'Route 40 to the Negev.', [['Tel Aviv', 32.0853, 34.7818], ['Ashdod', 31.8040, 34.6550], ['Kiryat Gat', 31.6100, 34.7640], ['Beersheba', 31.2530, 34.7915]]],
            ['IL: Ashkelon to Tel Aviv Coast', 'Southern coastal trip.', [['Ashkelon', 31.6688, 34.5743], ['Ashdod', 31.8040, 34.6550], ['Rishon LeZion', 31.9730, 34.7925], ['Jaffa', 32.0540, 34.7510]]],
            ['IL: Wine Route: Zichron Yaakov to Hadera', 'Carmel coastal vineyards.', [['Zichron Yaakov', 32.5700, 34.9500], ['Binyamina', 32.5190, 34.9440], ['Hadera', 32.4340, 34.9190]]],
            ['IL: Carmel Druze Villages', 'Daliyat and Isfiya.', [['Haifa Carmel Center', 32.8000, 34.9780], ['Isfiya', 32.7200, 35.0540], ['Daliyat al-Karmel', 32.6930, 35.0450], ['Muhraka', 32.7280, 35.0400]]],
            ['IL: Nazareth to Beit She\'an', 'Jezreel Valley road.', [['Nazareth', 32.6996, 35.3035], ['Afula', 32.6080, 35.2890], ['Beit She\'an', 32.5000, 35.5000]]],
            ['IL: Jordan Valley Road 90', 'North-south valley ride.', [['Beit She\'an', 32.5000, 35.5000], ['Gilgal', 32.0200, 35.4300], ['Jericho', 31.8570, 35.4610]]],
            ['IL: Herzliya to Caesarea', 'Shoreline cities.', [['Herzliya', 32.1624, 34.8447], ['Netanya', 32.3215, 34.8532], ['Caesarea', 32.5000, 34.8930]]],
            ['IL: Sharon Plain: Kfar Saba to Netanya', 'Central Israel orchards.', [['Kfar Saba', 32.1750, 34.9070], ['Tel Mond', 32.2500, 34.9190], ['Netanya', 32.3215, 34.8532]]],
            ['IL: Modi\'in to Latrun and Ramle', 'Crossroads of history.', [['Modi\'in', 31.8980, 35.0100], ['Latrun', 31.8380, 34.9780], ['Ramle', 31.9300, 34.8710]]],
            ['IL: Ramon Crater Loop', 'Makhtesh road with ibex.', [['Mitzpe Ramon', 30.6100, 34.8010], ['Ramon Crater Edge', 30.5800, 34.8350], ['Be\'er Ora', 29.7200, 34.9000]]],
            ['IL: Ein Avdat to Ein Hatzeva', 'Desert oasis path.', [['Ein Avdat', 30.8030, 34.7640], ['Avdat', 30.7900, 34.7700], ['Ein Hatzeva', 30.7800, 35.2400]]],
            ['IL: Acre to Safed Mountain Road', 'Crusader city to Galilean peaks.', [['Acre', 32.9281, 35.0820], ['Karmiel', 32.9190, 35.2920], ['Meron', 32.9890, 35.4010], ['Safed', 32.9646, 35.4960]]],
            ['IL: Kinneret to Beit She\'an Valley', 'Jordan river south.', [['Tzemach', 32.7000, 35.5800], ['Gesher', 32.6300, 35.5600], ['Beit She\'an', 32.5000, 35.5000]]],
            ['IL: Tel Aviv to Caesarea via Route 4', 'Old coastal road.', [['Tel Aviv', 32.0853, 34.7818], ['Herzliya', 32.1624, 34.8447], ['Hadera', 32.4340, 34.9190]]],
        ];
    }
}
