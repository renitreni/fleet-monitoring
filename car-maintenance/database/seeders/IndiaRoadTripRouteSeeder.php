<?php

namespace Database\Seeders;

/** Seeds 30 public India road-trip routes. */
class IndiaRoadTripRouteSeeder extends RoadTripRouteSeeder
{
    protected function routes(): array
    {
        return [
            ['IN: Delhi to Agra (Yamuna Expressway)', 'Taj Mahal run.', [['Delhi', 28.6139, 77.2090], ['Mathura', 27.4924, 77.6737], ['Agra', 27.1767, 78.0081]]],
            ['IN: Delhi to Jaipur', 'Golden Triangle leg.', [['Delhi', 28.6139, 77.2090], ['Manesar', 28.3500, 76.9400], ['Shahpura', 27.3860, 75.9600], ['Jaipur', 26.9124, 75.7873]]],
            ['IN: Jaipur to Jodhpur', 'Rajasthan heritage highway.', [['Jaipur', 26.9124, 75.7873], ['Ajmer', 26.4499, 74.6399], ['Pali', 25.7711, 73.3234], ['Jodhpur', 26.2389, 73.0243]]],
            ['IN: Jodhpur to Jaisalmer', 'Into the Thar Desert.', [['Jodhpur', 26.2389, 73.0243], ['Pokaran', 26.9200, 71.9200], ['Jaisalmer', 26.9157, 70.9083]]],
            ['IN: Udaipur to Mount Abu', 'Lake city to Rajasthan hill station.', [['Udaipur', 24.5854, 73.7125], ['Kumbhalgarh', 25.1530, 73.5870], ['Mount Abu', 24.5926, 72.7156]]],
            ['IN: Delhi to Rishikesh', 'Foothills of the Himalaya.', [['Delhi', 28.6139, 77.2090], ['Meerut', 28.9845, 77.7064], ['Haridwar', 29.9457, 78.1642], ['Rishikesh', 30.0869, 78.2676]]],
            ['IN: Chandigarh to Manali (NH3)', 'Himachal highway.', [['Chandigarh', 30.7333, 76.7794], ['Bilaspur', 31.3400, 76.7600], ['Mandi', 31.7080, 76.9320], ['Manali', 32.2396, 77.1887]]],
            ['IN: Manali to Leh Start: Manali to Keylong', 'Rohtang and Atal Tunnel.', [['Manali', 32.2396, 77.1887], ['Atal Tunnel', 32.4200, 77.1380], ['Keylong', 32.5700, 77.0300]]],
            ['IN: Shimla to Kalpa', 'Hindustan-Tibet Road.', [['Shimla', 31.1048, 77.1734], ['Narkanda', 31.2650, 77.4570], ['Rampur', 31.4500, 77.6300], ['Kalpa', 31.5380, 78.2580]]],
            ['IN: Srinagar to Leh', 'Zoji La pass legend.', [['Srinagar', 34.0837, 74.7973], ['Sonamarg', 34.3000, 75.2900], ['Kargil', 34.5539, 76.1349], ['Lamayuru', 34.2900, 76.7800]]],
            ['IN: Leh to Pangong Lake', 'Chang La high pass.', [['Leh', 34.1526, 77.5770], ['Karu', 34.0500, 77.7200], ['Chang La', 34.0500, 77.9700], ['Pangong Lake', 33.7595, 78.6674]]],
            ['IN: Leh to Nubra Valley', 'Khardung La crossing.', [['Leh', 34.1526, 77.5770], ['Khardung La', 34.2780, 77.6040], ['Diskit', 34.5400, 77.5600], ['Hunder', 34.5900, 77.4800]]],
            ['IN: Mumbai to Pune (Expressway)', 'Sahyadri ghats.', [['Mumbai', 19.0760, 72.8777], ['Lonavala', 18.7546, 73.4062], ['Pune', 18.5204, 73.8567]]],
            ['IN: Mumbai to Alibag and Murud', 'Konkan coast drive.', [['Mumbai Gateway', 18.9220, 72.8347], ['Alibag', 18.6414, 72.8722], ['Murud', 18.3270, 72.9650]]],
            ['IN: Pune to Goa', 'Western Ghats to beaches.', [['Pune', 18.5204, 73.8567], ['Kolhapur', 16.7050, 74.2433], ['Amboli', 15.9570, 74.0000], ['Panaji', 15.4909, 73.8278]]],
            ['IN: Goa North to South', 'Beach coast tour.', [['Arambol', 15.6870, 73.7040], ['Calangute', 15.5440, 73.7550], ['Panaji', 15.4909, 73.8278], ['Palolem', 15.0100, 74.0230]]],
            ['IN: Bangalore to Mysore', 'Cauvery heartland.', [['Bangalore', 12.9716, 77.5946], ['Ramanagara', 12.7200, 77.2800], ['Srirangapatna', 12.4150, 76.6950], ['Mysore', 12.2958, 76.6394]]],
            ['IN: Mysore to Ooty', 'Bandipur forest road.', [['Mysore', 12.2958, 76.6394], ['Bandipur', 11.6700, 76.6300], ['Gudalur', 11.5000, 76.4900], ['Ooty', 11.4102, 76.6950]]],
            ['IN: Bangalore to Coorg', 'Coffee country.', [['Bangalore', 12.9716, 77.5946], ['Kushalnagar', 12.4600, 75.9600], ['Madikeri', 12.4244, 75.7382]]],
            ['IN: Chennai to Pondicherry (ECR)', 'East Coast Road.', [['Chennai', 13.0827, 80.2707], ['Mahabalipuram', 12.6208, 80.1920], ['Marakkanam', 12.2000, 79.9500], ['Pondicherry', 11.9416, 79.8083]]],
            ['IN: Madurai to Rameswaram', 'Pamban bridge road.', [['Madurai', 9.9252, 78.1198], ['Ramanathapuram', 9.3700, 78.8300], ['Pamban Bridge', 9.2810, 79.2160], ['Rameswaram', 9.2876, 79.3129]]],
            ['IN: Madurai to Kanyakumari', 'Southern tip of India.', [['Madurai', 9.9252, 78.1198], ['Tirunelveli', 8.7139, 77.7567], ['Nagercoil', 8.1833, 77.4119], ['Kanyakumari', 8.0883, 77.5385]]],
            ['IN: Kochi to Munnar', 'Western Ghats tea hills.', [['Kochi', 9.9312, 76.2673], ['Kothamangalam', 10.0600, 76.6300], ['Adimali', 10.0100, 76.9500], ['Munnar', 10.0889, 77.0595]]],
            ['IN: Kochi to Alleppey to Kovalam', 'Backwater coast.', [['Kochi', 9.9312, 76.2673], ['Alleppey', 9.4981, 76.3388], ['Kollam', 8.8932, 76.6141], ['Kovalam', 8.4004, 76.9787]]],
            ['IN: Hyderabad to Warangal', 'Kakatiya heritage.', [['Hyderabad', 17.3850, 78.4867], ['Bhongir', 17.5100, 78.8900], ['Warangal', 17.9689, 79.5941]]],
            ['IN: Visakhapatnam to Araku Valley', 'Eastern Ghats rail-side drive.', [['Visakhapatnam', 17.6868, 83.2185], ['Anantagiri', 18.0700, 82.9700], ['Araku Valley', 18.3333, 82.8800]]],
            ['IN: Kolkata to Digha', 'Bay of Bengal getaway.', [['Kolkata', 22.5726, 88.3639], ['Kolaghat', 22.4300, 87.8700], ['Contai', 21.7800, 87.7500], ['Digha', 21.6260, 87.5490]]],
            ['IN: Siliguri to Darjeeling and Gangtok', 'Himalayan tea hills.', [['Siliguri', 26.7271, 88.3953], ['Darjeeling', 27.0360, 88.2627], ['Rangpo', 27.1800, 88.5300], ['Gangtok', 27.3389, 88.6065]]],
            ['IN: Guwahati to Shillong and Cherrapunji', 'Meghalaya clouds.', [['Guwahati', 26.1445, 91.7362], ['Shillong', 25.5788, 91.8933], ['Cherrapunji', 25.2700, 91.7300]]],
            ['IN: Ahmedabad to Rann of Kutch', 'Gujarat to the white salt desert.', [['Ahmedabad', 23.0225, 72.5714], ['Bhuj', 23.2420, 69.6669], ['White Rann', 23.8400, 69.6600]]],
        ];
    }
}
