<?php

namespace Database\Seeders;

/** Seeds 30 public Brazil road-trip routes. */
class BrazilRoadTripRouteSeeder extends RoadTripRouteSeeder
{
    protected function routes(): array
    {
        return [
            ['BR: Rio to Paraty (Costa Verde)', 'Rio-Santos coastal highway.', [['Rio de Janeiro', -22.9068, -43.1729], ['Mangaratiba', -22.9600, -44.0400], ['Angra dos Reis', -23.0067, -44.3181], ['Paraty', -23.2178, -44.7131]]],
            ['BR: Rio to Búzios (Lakes Region)', 'Beach towns east of Rio.', [['Rio de Janeiro', -22.9068, -43.1729], ['Saquarema', -22.9200, -42.5100], ['Cabo Frio', -22.8794, -42.0186], ['Búzios', -22.7469, -41.8819]]],
            ['BR: Rio to Petrópolis', 'Serra mountain climb to the Imperial City.', [['Rio de Janeiro', -22.9068, -43.1729], ['Duque de Caxias', -22.7856, -43.3117], ['Petrópolis', -22.5112, -43.1779]]],
            ['BR: São Paulo to Santos', 'Serra do Mar descent via Anchieta.', [['São Paulo', -23.5505, -46.6333], ['São Bernardo', -23.6914, -46.5646], ['Cubatão', -23.8950, -46.4250], ['Santos', -23.9608, -46.3336]]],
            ['BR: São Paulo to Campos do Jordão', 'Brazilian Switzerland.', [['São Paulo', -23.5505, -46.6333], ['São José dos Campos', -23.2237, -45.9009], ['Campos do Jordão', -22.7396, -45.5911]]],
            ['BR: São Paulo to Ubatuba', 'Tamoios Highway to the north coast.', [['São Paulo', -23.5505, -46.6333], ['Caraguatatuba', -23.6203, -45.4130], ['Ubatuba', -23.4336, -45.0838]]],
            ['BR: São Paulo to Ribeirão Preto', 'Bandeirantes corridor through coffee country.', [['São Paulo', -23.5505, -46.6333], ['Campinas', -22.9099, -47.0626], ['Araraquara', -21.7947, -48.1756], ['Ribeirão Preto', -21.1775, -47.8103]]],
            ['BR: Curitiba to Morretes by Road', 'Graciosa road through the Atlantic forest.', [['Curitiba', -25.4284, -49.2733], ['Quatro Barras', -25.3660, -49.0780], ['Morretes', -25.4770, -48.8340], ['Paranaguá', -25.5160, -48.5090]]],
            ['BR: Curitiba to Foz do Iguaçu Start', 'West Paraná highway to Ponta Grossa and Guarapuava.', [['Curitiba', -25.4284, -49.2733], ['Ponta Grossa', -25.0916, -50.1668], ['Guarapuava', -25.3907, -51.4628]]],
            ['BR: Florianópolis to Garopaba', 'Santa Catarina beach coast.', [['Florianópolis', -27.5954, -48.5480], ['Palhoça', -27.6450, -48.6700], ['Garopaba', -28.0250, -48.6150], ['Imbituba', -28.2400, -48.6700]]],
            ['BR: Porto Alegre to Gramado', 'Serra Gaúcha German heritage towns.', [['Porto Alegre', -30.0346, -51.2177], ['Novo Hamburgo', -29.6783, -51.1306], ['Canela', -29.3650, -50.8120], ['Gramado', -29.3788, -50.8742]]],
            ['BR: Porto Alegre to Torres', 'Coastal highway to cliffs and canyons.', [['Porto Alegre', -30.0346, -51.2177], ['Osório', -29.8880, -50.2670], ['Torres', -29.3350, -49.7270]]],
            ['BR: Belo Horizonte to Ouro Preto', 'Colonial gold towns.', [['Belo Horizonte', -19.9167, -43.9345], ['Itabirito', -20.2530, -43.8000], ['Ouro Preto', -20.3856, -43.5035]]],
            ['BR: Belo Horizonte to Tiradentes', 'Estrada Real to baroque Tiradentes.', [['Belo Horizonte', -19.9167, -43.9345], ['Congonhas', -20.4990, -43.8590], ['São João del-Rei', -21.1360, -44.2610], ['Tiradentes', -21.1100, -44.1740]]],
            ['BR: Belo Horizonte to Serra do Cipó', 'Canyons and waterfalls north of BH.', [['Belo Horizonte', -19.9167, -43.9345], ['Lagoa Santa', -19.6280, -43.8960], ['Serra do Cipó', -19.2600, -43.5300]]],
            ['BR: Vitória to Guarapari', 'Espírito Santo beach drive.', [['Vitória', -20.3155, -40.3128], ['Vila Velha', -20.3297, -40.2925], ['Guarapari', -20.6772, -40.5093], ['Anchieta', -20.8040, -40.6450]]],
            ['BR: Salvador to Praia do Forte', 'Linha Verde coconut coast.', [['Salvador', -12.9777, -38.5016], ['Lauro de Freitas', -12.8980, -38.3210], ['Praia do Forte', -12.5760, -38.0030], ['Sauípe', -12.4300, -37.9500]]],
            ['BR: Salvador to Morro de São Paulo Ferry Port', 'Recôncavo and Valença.', [['Salvador', -12.9777, -38.5016], ['Santo Antônio de Jesus', -12.9660, -39.2610], ['Valença', -13.3700, -39.0730]]],
            ['BR: Porto Seguro to Trancoso', 'Bahia coastal and Quadrado.', [['Porto Seguro', -16.4435, -39.0643], ['Arraial d\'Ajuda', -16.4840, -39.0750], ['Trancoso', -16.5900, -39.0960]]],
            ['BR: Recife to Porto de Galinhas', 'Pernambuco reef coast.', [['Recife', -8.0476, -34.8770], ['Cabo de Santo Agostinho', -8.2870, -35.0350], ['Porto de Galinhas', -8.5070, -35.0020]]],
            ['BR: Recife to Olinda to João Pessoa', 'Northeast coast to the easternmost point.', [['Recife', -8.0476, -34.8770], ['Goiana', -7.5600, -34.9960], ['João Pessoa', -7.1195, -34.8450]]],
            ['BR: Natal to Pipa', 'Dunes and dolphins.', [['Natal', -5.7945, -35.2110], ['Nísia Floresta', -6.0910, -35.2070], ['Pipa', -6.2290, -35.0470]]],
            ['BR: Fortaleza to Jericoacoara Gateway', 'Ceará coast to Jijoca.', [['Fortaleza', -3.7319, -38.5267], ['Paracuru', -3.4140, -39.0300], ['Itarema', -2.9200, -39.9150], ['Jijoca de Jericoacoara', -2.7940, -40.5130]]],
            ['BR: Fortaleza to Canoa Quebrada', 'Cliffs and dunes east of the city.', [['Fortaleza', -3.7319, -38.5267], ['Aquiraz', -3.9010, -38.3890], ['Aracati', -4.5580, -37.7690], ['Canoa Quebrada', -4.5300, -37.7060]]],
            ['BR: São Luís to Barreirinhas', 'Lençóis Maranhenses access.', [['São Luís', -2.5307, -44.3068], ['Rosário', -2.9340, -44.2540], ['Barreirinhas', -2.7560, -42.8260]]],
            ['BR: Brasília to Pirenópolis', 'Cerrado waterfalls.', [['Brasília', -15.7939, -47.8828], ['Anápolis', -16.3281, -48.9534], ['Pirenópolis', -15.8510, -48.9580]]],
            ['BR: Brasília to Chapada dos Veadeiros', 'Cerrado highlands.', [['Brasília', -15.7939, -47.8828], ['Alto Paraíso de Goiás', -14.1340, -47.5130], ['Vale da Lua', -14.1830, -47.5160]]],
            ['BR: Goiânia to Caldas Novas', 'Hot springs resort.', [['Goiânia', -16.6869, -49.2648], ['Piracanjuba', -17.3010, -49.0120], ['Caldas Novas', -17.7440, -48.6250]]],
            ['BR: Campo Grande to Bonito', 'Pantanal gateway crystal rivers.', [['Campo Grande', -20.4697, -54.6201], ['Jardim', -21.4810, -56.1380], ['Bonito', -21.1261, -56.4836]]],
            ['BR: Manaus to Presidente Figueiredo', 'Waterfall country north of the Amazon capital.', [['Manaus', -3.1190, -60.0217], ['Rio Preto da Eva', -2.6990, -59.7000], ['Presidente Figueiredo', -2.0300, -60.0240]]],
        ];
    }
}
