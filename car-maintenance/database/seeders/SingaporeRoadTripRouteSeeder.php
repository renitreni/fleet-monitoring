<?php

namespace Database\Seeders;

/** Seeds 30 public Singapore road-trip routes. */
class SingaporeRoadTripRouteSeeder extends RoadTripRouteSeeder
{
    protected function routes(): array
    {
        return [
            ['SG: Changi Airport to Marina Bay', 'East Coast Parkway run into the city.', [['Changi Airport', 1.3644, 103.9915], ['East Coast Park', 1.3010, 103.9120], ['Marina Bay Sands', 1.2834, 103.8607]]],
            ['SG: Marina Bay to Sentosa', 'Downtown skyline to the resort island.', [['Marina Bay Sands', 1.2834, 103.8607], ['VivoCity', 1.2644, 103.8222], ['Sentosa Merlion', 1.2540, 103.8239]]],
            ['SG: Orchard Road to Botanic Gardens', 'Shopping belt to UNESCO gardens.', [['Orchard ION', 1.3040, 103.8318], ['Tanglin Gate', 1.3100, 103.8160], ['Singapore Botanic Gardens', 1.3138, 103.8159]]],
            ['SG: Woodlands Checkpoint to Mandai Wildlife', 'North Singapore zoo corridor.', [['Woodlands Checkpoint', 1.4467, 103.7694], ['Sembawang Park', 1.4650, 103.8350], ['Singapore Zoo', 1.4043, 103.7930]]],
            ['SG: Tuas Second Link to Jurong Bird Park', 'West coast industrial and nature.', [['Tuas Second Link', 1.3480, 103.6360], ['Jurong Lake Gardens', 1.3390, 103.7290], ['Jurong Bird Park', 1.3187, 103.7064]]],
            ['SG: East Coast Park Cycle Drive', 'Coastal stretch from Marina to Bedok.', [['Marina Barrage', 1.2810, 103.8710], ['Parkland Green', 1.3010, 103.9120], ['Bedok Jetty', 1.3210, 103.9390]]],
            ['SG: Pulau Ubin Ferry Run', 'Changi Point to Ubin.', [['Changi Point Ferry', 1.3890, 103.9890], ['Changi Beach Park', 1.3910, 104.0020], ['Pulau Ubin Jetty', 1.4040, 103.9640]]],
            ['SG: Little India to Chinatown', 'Heritage districts tour.', [['Little India', 1.3066, 103.8518], ['Bugis', 1.3009, 103.8559], ['Chinatown', 1.2833, 103.8440]]],
            ['SG: Gardens by the Bay to Haw Par Villa', 'Garden icon to cultural theme park.', [['Gardens by the Bay', 1.2816, 103.8636], ['Alexandra', 1.2870, 103.8050], ['Haw Par Villa', 1.2823, 103.7814]]],
            ['SG: MacRitchie Reservoir Loop', 'Treetop walk access via Thomson.', [['Thomson Road', 1.3410, 103.8330], ['MacRitchie Carpark', 1.3440, 103.8350], ['TreeTop Walk', 1.3600, 103.8100]]],
            ['SG: Punggol Waterway Drive', 'Northeast new-town waterfront.', [['Punggol MRT', 1.4052, 103.9024], ['Punggol Waterway Park', 1.4110, 103.9170], ['Coney Island', 1.4090, 103.9230]]],
            ['SG: Tampines to Pasir Ris Park', 'Eastern heartlands.', [['Tampines Hub', 1.3540, 103.9400], ['Pasir Ris Town', 1.3730, 103.9490], ['Pasir Ris Park', 1.3820, 103.9540]]],
            ['SG: Bukit Timah Hill Route', 'Rainforest peak approach.', [['Beauty World', 1.3410, 103.7760], ['Bukit Timah Nature Reserve', 1.3540, 103.7760], ['Hillview', 1.3620, 103.7620]]],
            ['SG: Kranji Countryside', 'Farms and war memorial.', [['Kranji MRT', 1.4250, 103.7620], ['Kranji War Memorial', 1.4260, 103.7570], ['Sungei Buloh', 1.4470, 103.7300]]],
            ['SG: Southern Ridges Link', 'Mount Faber to HortPark.', [['Mount Faber', 1.2704, 103.8180], ['Telok Blangah Hill', 1.2740, 103.8100], ['HortPark', 1.2810, 103.8040]]],
            ['SG: Katong Heritage Drive', 'Peranakan shophouses and laksa.', [['Katong', 1.3050, 103.9050], ['Joo Chiat', 1.3100, 103.9010], ['Geylang Serai', 1.3160, 103.8980]]],
            ['SG: Jurong East to Sentosa via AYE', 'Across the island on AYE.', [['Jurong East', 1.3330, 103.7420], ['Clementi', 1.3150, 103.7650], ['Sentosa Gateway', 1.2640, 103.8230]]],
            ['SG: Seletar Aerospace Loop', 'Northeast aviation hub.', [['Seletar Mall', 1.3910, 103.8760], ['Seletar Airport', 1.4170, 103.8690], ['Yio Chu Kang', 1.3820, 103.8450]]],
            ['SG: Kallang River to Stadium', 'Sports hub riverside.', [['Kallang Riverside', 1.3040, 103.8670], ['Singapore Sports Hub', 1.3030, 103.8750], ['Geylang Bahru', 1.3200, 103.8720]]],
            ['SG: Labrador Park to Pasir Panjang', 'Southwest coast war trail.', [['Labrador Park', 1.2700, 103.8020], ['Pasir Panjang', 1.2790, 103.7890], ['Reflections at Bukit Chandu', 1.2760, 103.7840]]],
            ['SG: Lim Chu Kang to Sungei Buloh', 'Northwest wetlands.', [['Lim Chu Kang', 1.4300, 103.7100], ['Neo Tiew', 1.4220, 103.7320], ['Sungei Buloh Entrance', 1.4470, 103.7300]]],
            ['SG: Bishan to Ang Mo Kio Park', 'Central-north greenery.', [['Bishan Park', 1.3600, 103.8420], ['Ang Mo Kio Hub', 1.3700, 103.8490], ['AMK Town Garden', 1.3750, 103.8580]]],
            ['SG: Holland Village to Dempsey Hill', 'Cafe-hopping circuit.', [['Holland Village', 1.3110, 103.7960], ['Botanic Gardens', 1.3138, 103.8159], ['Dempsey Hill', 1.3050, 103.8100]]],
            ['SG: Lorong Halus Wetland', 'Serangoon Reservoir edge.', [['Hougang', 1.3720, 103.8930], ['Lorong Halus', 1.3910, 103.9210], ['Punggol Point', 1.4170, 103.9110]]],
            ['SG: Bedok Reservoir Loop', 'Residential east scenic loop.', [['Bedok Reservoir Road', 1.3400, 103.9300], ['Reservoir Park', 1.3380, 103.9330], ['Simei', 1.3430, 103.9530]]],
            ['SG: Siloso to Tanjong Beach', 'Sentosa beach drive.', [['Siloso Beach', 1.2500, 103.8100], ['Palawan Beach', 1.2540, 103.8190], ['Tanjong Beach', 1.2490, 103.8290]]],
            ['SG: Yishun to Lower Seletar', 'Northern reservoirs.', [['Yishun Dam', 1.4150, 103.8570], ['Lower Seletar Reservoir', 1.4170, 103.8470], ['Sembawang Hot Spring', 1.4510, 103.8200]]],
            ['SG: Clarke Quay to Fort Canning', 'Heritage river walk by car.', [['Clarke Quay', 1.2906, 103.8465], ['Fort Canning', 1.2955, 103.8450], ['National Museum', 1.2966, 103.8485]]],
            ['SG: Island Wide Crossing Changi to Tuas', 'East-to-west via PIE.', [['Changi Village', 1.3890, 103.9870], ['Paya Lebar', 1.3180, 103.8920], ['Bukit Batok', 1.3490, 103.7490], ['Tuas Checkpoint', 1.3430, 103.6370]]],
            ['SG: Changi Beach to Tanah Merah', 'Coastal road past the ferry terminal.', [['Changi Beach Park', 1.3910, 104.0020], ['Changi Business Park', 1.3340, 103.9630], ['Tanah Merah Ferry', 1.3390, 103.9890]]],
        ];
    }
}
