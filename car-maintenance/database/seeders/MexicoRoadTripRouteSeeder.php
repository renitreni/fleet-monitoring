<?php

namespace Database\Seeders;

/** Seeds 30 public Mexico road-trip routes. */
class MexicoRoadTripRouteSeeder extends RoadTripRouteSeeder
{
    protected function routes(): array
    {
        return [
            ['MX: Mexico City to Teotihuacán', 'Pyramids of the Sun and Moon.', [['Zócalo', 19.4326, -99.1332], ['Ecatepec', 19.6010, -99.0600], ['Teotihuacán', 19.6925, -98.8438]]],
            ['MX: Mexico City to Puebla', 'Volcano views via Paso de Cortés.', [['Mexico City', 19.4326, -99.1332], ['Amecameca', 19.1250, -98.7690], ['Cholula', 19.0640, -98.3030], ['Puebla', 19.0414, -98.2063]]],
            ['MX: Mexico City to Cuernavaca and Taxco', 'Silver city route.', [['Mexico City', 19.4326, -99.1332], ['Cuernavaca', 18.9242, -99.2216], ['Taxco', 18.5560, -99.6060]]],
            ['MX: Mexico City to Valle de Bravo', 'Lake and mountain getaway.', [['Mexico City', 19.4326, -99.1332], ['Toluca', 19.2826, -99.6557], ['Valle de Bravo', 19.1950, -100.1320]]],
            ['MX: Mexico City to Tepoztlán', 'Magical town below the pyramid.', [['Mexico City', 19.4326, -99.1332], ['Milpa Alta', 19.1930, -99.0230], ['Tepoztlán', 18.9850, -99.0990]]],
            ['MX: Guadalajara to Tequila', 'Blue agave landscape.', [['Guadalajara', 20.6597, -103.3496], ['Amatitán', 20.8330, -103.7140], ['Tequila', 20.8820, -103.8370]]],
            ['MX: Guadalajara to Puerto Vallarta', 'Highway 70 to the Pacific.', [['Guadalajara', 20.6597, -103.3496], ['Ahualulco', 20.6910, -103.9600], ['Tepic Junction', 21.0000, -104.8000], ['Puerto Vallarta', 20.6534, -105.2253]]],
            ['MX: Puerto Vallarta to Sayulita', 'Riviera Nayarit beaches.', [['Puerto Vallarta', 20.6534, -105.2253], ['Bucerías', 20.7550, -105.3300], ['Punta Mita', 20.7650, -105.5150], ['Sayulita', 20.8690, -105.4400]]],
            ['MX: Guanajuato to San Miguel de Allende', 'Colonial silver cities.', [['Guanajuato', 21.0190, -101.2574], ['Dolores Hidalgo', 21.1560, -100.9330], ['San Miguel de Allende', 20.9144, -100.7452]]],
            ['MX: Querétaro to Bernal and Sierra Gorda', 'Peña de Bernal monolith.', [['Querétaro', 20.5888, -100.3899], ['Peña de Bernal', 20.7410, -99.9480], ['Jalpan', 21.2160, -99.4720]]],
            ['MX: Oaxaca to Hierve el Agua', 'Petrified waterfalls.', [['Oaxaca', 17.0732, -96.7266], ['Mitla', 16.9230, -96.3600], ['Hierve el Agua', 16.8650, -96.2760]]],
            ['MX: Oaxaca to Puerto Escondido', 'Sierra Sur to the coast.', [['Oaxaca', 17.0732, -96.7266], ['Miahuatlán', 16.3330, -96.5970], ['San José del Pacífico', 16.1700, -96.4900], ['Puerto Escondido', 15.8620, -97.0670]]],
            ['MX: Puerto Escondido to Huatulco', 'Oaxacan Pacific coast.', [['Puerto Escondido', 15.8620, -97.0670], ['Mazunte', 15.6670, -96.5530], ['Huatulco', 15.7690, -96.1370]]],
            ['MX: San Cristóbal to Palenque', 'Chiapas waterfalls and jungle ruins.', [['San Cristóbal', 16.7370, -92.6376], ['Agua Azul', 17.2630, -92.1160], ['Palenque', 17.5090, -92.0450]]],
            ['MX: Cancún to Tulum', 'Riviera Maya highway 307.', [['Cancún', 21.1619, -86.8515], ['Playa del Carmen', 20.6296, -87.0739], ['Akumal', 20.3900, -87.3170], ['Tulum', 20.2114, -87.4654]]],
            ['MX: Cancún to Chichén Itzá', 'Mayan wonder inland.', [['Cancún', 21.1619, -86.8515], ['Valladolid', 20.6896, -88.2020], ['Chichén Itzá', 20.6843, -88.5678]]],
            ['MX: Mérida to Uxmal', 'Puuc route ruins.', [['Mérida', 20.9674, -89.5926], ['Muna', 20.4820, -89.7140], ['Uxmal', 20.3600, -89.7710]]],
            ['MX: Mérida to Celestún', 'Flamingo lagoon.', [['Mérida', 20.9674, -89.5926], ['Hunucmá', 21.0100, -89.8750], ['Celestún', 20.8600, -90.4000]]],
            ['MX: Tulum to Bacalar', 'Lagoon of seven colors.', [['Tulum', 20.2114, -87.4654], ['Felipe Carrillo Puerto', 19.5790, -88.0440], ['Bacalar', 18.6770, -88.3950]]],
            ['MX: Mazatlán to Durango Devil\'s Backbone', 'Highway 40 Espinazo del Diablo.', [['Mazatlán', 23.2494, -106.4111], ['Villa Unión', 23.2000, -106.2300], ['El Palmito', 23.5600, -105.5000], ['Durango', 24.0277, -104.6532]]],
            ['MX: Los Cabos Corridor', 'Cabo San Lucas to San José.', [['Cabo San Lucas', 22.8905, -109.9167], ['Cabo Corridor', 22.9400, -109.7300], ['San José del Cabo', 23.0610, -109.7040]]],
            ['MX: La Paz to Todos Santos', 'Baja Sur desert and Pacific.', [['La Paz', 24.1426, -110.3128], ['El Triunfo', 23.8000, -110.1000], ['Todos Santos', 23.4500, -110.2230]]],
            ['MX: Tijuana to Ensenada', 'Baja coast wine run.', [['Tijuana', 32.5149, -117.0382], ['Rosarito', 32.3500, -117.0600], ['La Misión', 32.1000, -116.8900], ['Ensenada', 31.8667, -116.5960]]],
            ['MX: Ensenada to Valle de Guadalupe', 'Baja wine country.', [['Ensenada', 31.8667, -116.5960], ['El Sauzal', 31.9100, -116.6900], ['Valle de Guadalupe', 32.0800, -116.6200]]],
            ['MX: Monterrey to Chipinque and Santiago', 'Sierra Madre foothills.', [['Monterrey', 25.6866, -100.3161], ['Chipinque', 25.6140, -100.3570], ['Santiago NL', 25.4240, -100.1520]]],
            ['MX: Monterrey to Saltillo and Parras', 'Wine-growing desert oasis.', [['Monterrey', 25.6866, -100.3161], ['Saltillo', 25.4390, -100.9737], ['Parras', 25.4400, -102.1800]]],
            ['MX: Veracruz to Xalapa', 'Coffee highlands.', [['Veracruz', 19.1738, -96.1342], ['Cardel', 19.3500, -96.3500], ['Xalapa', 19.5438, -96.9102]]],
            ['MX: Mexico City to Pachuca and Mineral del Chico', 'Hidalgo mining towns.', [['Mexico City', 19.4326, -99.1332], ['Pachuca', 20.1011, -98.7591], ['Mineral del Chico', 20.2140, -98.7330]]],
            ['MX: Acapulco to Zihuatanejo', 'Costa Grande coast highway.', [['Acapulco', 16.8531, -99.8237], ['Tecpan', 17.2200, -100.6300], ['Zihuatanejo', 17.6420, -101.5510]]],
            ['MX: Mexico City to Tula', 'Toltec warriors of Tula.', [['Mexico City', 19.4326, -99.1332], ['Tepeji', 19.9060, -99.3480], ['Tula', 20.0540, -99.3410]]],
        ];
    }
}
