<?php

namespace Database\Seeders;

/** Seeds 30 public USA road-trip routes. */
class UsaRoadTripRouteSeeder extends RoadTripRouteSeeder
{
    /** @return array<int, array{0: string, 1: string, 2: array<int, array{0: string, 1: float, 2: float}>}> */
    protected function routes(): array
    {
        return [
            ['Pacific Coast Highway: San Francisco to Monterey', 'Classic California coastline drive through Santa Cruz.', [['San Francisco', 37.7749, -122.4194], ['Santa Cruz', 36.9741, -122.0308], ['Monterey', 36.6002, -121.8947]]],
            ['Big Sur Coast: Monterey to San Simeon', 'Dramatic cliffs and Bixby Bridge along Highway 1.', [['Monterey', 36.6002, -121.8947], ['Bixby Bridge', 36.3715, -121.9019], ['Pfeiffer Beach', 36.2370, -121.8160], ['San Simeon', 35.6439, -121.1906]]],
            ['Santa Barbara to San Diego Coast', 'Southern California beach towns.', [['Santa Barbara', 34.4208, -119.6982], ['Santa Monica', 34.0195, -118.4912], ['Laguna Beach', 33.5427, -117.7854], ['San Diego', 32.7157, -117.1611]]],
            ['Yosemite Gateway: Sacramento to Yosemite Valley', 'Sierra foothills to granite cliffs.', [['Sacramento', 38.5816, -121.4944], ['Sonora', 37.9841, -120.3822], ['Yosemite Valley', 37.7456, -119.5936]]],
            ['Lake Tahoe Loop Start: Reno to South Lake Tahoe', 'Alpine lakes and Sierra passes.', [['Reno', 39.5296, -119.8138], ['Carson City', 39.1638, -119.7674], ['South Lake Tahoe', 38.9399, -119.9772]]],
            ['Las Vegas to Grand Canyon West Rim', 'Desert highways via Hoover Dam.', [['Las Vegas', 36.1699, -115.1398], ['Hoover Dam', 36.0161, -114.7377], ['Grand Canyon West', 36.0107, -113.8110]]],
            ['Grand Canyon South Rim from Flagstaff', 'Ponderosa pines to the canyon rim.', [['Flagstaff', 35.1983, -111.6513], ['Valle', 35.6531, -112.1396], ['Grand Canyon Village', 36.0544, -112.1401]]],
            ['Monument Valley Run: Page to Monument Valley', 'Red rock buttes of the Navajo Nation.', [['Page', 36.9147, -111.4558], ['Kayenta', 36.7278, -110.2543], ['Monument Valley', 36.9980, -110.0985]]],
            ['Utah Mighty Five: Moab to Capitol Reef', 'Arches, canyonlands and red rock desert.', [['Moab', 38.5733, -109.5498], ['Hanksville', 38.3722, -110.7132], ['Capitol Reef', 38.2872, -111.2615]]],
            ['Zion to Bryce Canyon', 'Scenic Byway 12 hoodoos and canyons.', [['Zion Canyon', 37.2982, -113.0263], ['Mount Carmel Junction', 37.2603, -112.6699], ['Bryce Canyon', 37.5930, -112.1871]]],
            ['Route 66: Santa Monica to Barstow', 'Start of the Mother Road.', [['Santa Monica Pier', 34.0092, -118.4973], ['Pasadena', 34.1478, -118.1445], ['San Bernardino', 34.1083, -117.2898], ['Barstow', 34.8958, -117.0173]]],
            ['Route 66: Albuquerque to Amarillo', 'High plains and neon motels.', [['Albuquerque', 35.0844, -106.6504], ['Santa Rosa', 34.9387, -104.6825], ['Tucumcari', 35.1717, -103.7249], ['Amarillo', 35.2220, -101.8313]]],
            ['Route 66: St. Louis to Springfield MO', 'Gateway Arch to Ozark roadside stops.', [['St. Louis', 38.6270, -90.1994], ['Cuba, MO', 38.0631, -91.4030], ['Springfield, MO', 37.2090, -93.2923]]],
            ['Route 66: Chicago to Springfield IL', 'Where the Mother Road begins.', [['Chicago', 41.8781, -87.6298], ['Pontiac', 40.8809, -88.6298], ['Springfield, IL', 39.7817, -89.6501]]],
            ['Pacific Northwest: Seattle to Olympic National Park', 'Ferry country to rainforest.', [['Seattle', 47.6062, -122.3321], ['Port Angeles', 48.1181, -123.4307], ['Hurricane Ridge', 47.9695, -123.4986]]],
            ['Columbia River Gorge: Portland to The Dalles', 'Waterfalls and historic highway.', [['Portland', 45.5152, -122.6784], ['Multnomah Falls', 45.5762, -122.1158], ['Hood River', 45.7054, -121.5215], ['The Dalles', 45.5946, -121.1787]]],
            ['Oregon Coast: Astoria to Newport', 'Haystack Rock and sea-side towns.', [['Astoria', 46.1879, -123.8313], ['Cannon Beach', 45.8918, -123.9615], ['Tillamook', 45.4562, -123.8426], ['Newport', 44.6368, -124.0535]]],
            ['Glacier Going-to-the-Sun: Kalispell to St. Mary', 'Alpine Montana highway.', [['Kalispell', 48.1920, -114.3168], ['West Glacier', 48.4950, -113.9810], ['Logan Pass', 48.6963, -113.7188], ['St. Mary', 48.7478, -113.4366]]],
            ['Yellowstone Gateway: Bozeman to Old Faithful', 'Geysers and bison country.', [['Bozeman', 45.6770, -111.0429], ['Gardiner', 45.0316, -110.7066], ['Canyon Village', 44.7358, -110.4960], ['Old Faithful', 44.4605, -110.8281]]],
            ['Grand Teton Run: Jackson to Colter Bay', 'Teton Range panoramas.', [['Jackson', 43.4799, -110.7624], ['Moose', 43.6540, -110.7142], ['Colter Bay', 43.9050, -110.6360]]],
            ['Black Hills: Rapid City to Mount Rushmore & Custer', 'Needles Highway and presidents in stone.', [['Rapid City', 44.0805, -103.2310], ['Mount Rushmore', 43.8791, -103.4591], ['Custer State Park', 43.7664, -103.4132]]],
            ['Colorado Rockies: Denver to Rocky Mountain NP', 'Trail Ridge Road above the treeline.', [['Denver', 39.7392, -104.9903], ['Estes Park', 40.3772, -105.5217], ['Alpine Visitor Center', 40.4374, -105.7449]]],
            ['San Juan Skyway: Durango to Ouray', 'Million Dollar Highway.', [['Durango', 37.2753, -107.8801], ['Silverton', 37.8117, -107.6645], ['Ouray', 38.0228, -107.6714]]],
            ['Texas Hill Country: Austin to Fredericksburg', 'Wineries, wildflowers and barbecue.', [['Austin', 30.2672, -97.7431], ['Johnson City', 30.2766, -98.4119], ['Fredericksburg', 30.2752, -98.8720]]],
            ['Gulf Coast: New Orleans to Mobile', 'Bayous and beach towns on I-10.', [['New Orleans', 29.9511, -90.0715], ['Bay St. Louis', 30.3088, -89.3300], ['Biloxi', 30.3960, -88.8853], ['Mobile', 30.6954, -88.0399]]],
            ['Blue Ridge Parkway: Asheville to Mount Mitchell', 'Appalachian ridge-top driving.', [['Asheville', 35.5951, -82.5515], ['Craggy Gardens', 35.7060, -82.3830], ['Mount Mitchell', 35.7648, -82.2652]]],
            ['Great Smoky Mountains: Gatlinburg to Cherokee', 'Newfound Gap crossing.', [['Gatlinburg', 35.7143, -83.5102], ['Newfound Gap', 35.6112, -83.4250], ['Cherokee', 35.4859, -83.3112]]],
            ['Florida Keys: Miami to Key West', 'Overseas Highway across the islands.', [['Miami', 25.7617, -80.1918], ['Key Largo', 25.0865, -80.4473], ['Marathon', 24.7137, -81.0900], ['Key West', 24.5551, -81.7800]]],
            ['New England Fall Foliage: Boston to Portland ME', 'Coastal Massachusetts, NH and Maine.', [['Boston', 42.3601, -71.0589], ['Portsmouth', 43.0718, -70.7626], ['Kennebunkport', 43.3618, -70.4761], ['Portland, ME', 43.6591, -70.2568]]],
            ['Hudson Valley: New York City to Albany', 'River towns and Catskill views.', [['New York City', 40.7128, -74.0060], ['Poughkeepsie', 41.7004, -73.9210], ['Hudson', 42.2529, -73.7910], ['Albany', 42.6526, -73.7562]]],
        ];
    }
}
