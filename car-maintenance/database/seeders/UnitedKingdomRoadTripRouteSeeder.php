<?php

namespace Database\Seeders;

/** Seeds 30 public United Kingdom road-trip routes. */
class UnitedKingdomRoadTripRouteSeeder extends RoadTripRouteSeeder
{
    protected function routes(): array
    {
        return [
            ['UK: London to Brighton', 'Classic London-to-Brighton run.', [['London Westminster', 51.5014, -0.1419], ['Crawley', 51.1092, -0.1872], ['Brighton Pier', 50.8143, -0.1370]]],
            ['UK: London to Oxford and the Cotswolds', 'Dreaming spires to honey-stone villages.', [['London', 51.5074, -0.1278], ['Oxford', 51.7520, -1.2577], ['Burford', 51.8080, -1.6370], ['Bourton-on-the-Water', 51.8860, -1.7590]]],
            ['UK: London to Canterbury and Dover', 'Kent to the white cliffs.', [['London', 51.5074, -0.1278], ['Canterbury', 51.2802, 1.0789], ['White Cliffs of Dover', 51.1279, 1.3693]]],
            ['UK: Cotswolds Villages Loop', 'Chipping Campden to Bibury.', [['Chipping Campden', 52.0490, -1.7800], ['Stow-on-the-Wold', 51.9300, -1.7220], ['Bibury', 51.7600, -1.8330], ['Cirencester', 51.7190, -1.9690]]],
            ['UK: Bath to Stonehenge', 'Roman baths to ancient stones.', [['Bath', 51.3811, -2.3590], ['Devizes', 51.3500, -1.9950], ['Stonehenge', 51.1789, -1.8262]]],
            ['UK: Cornwall Coast: Truro to Land\'s End', 'Atlantic coast and tin mine ruins.', [['Truro', 50.2632, -5.0510], ['St Ives', 50.2110, -5.4800], ['Land\'s End', 50.0657, -5.7132]]],
            ['UK: Devon to Cornwall: Exeter to Padstow', 'Dartmoor and the north Cornish coast.', [['Exeter', 50.7184, -3.5339], ['Okehampton', 50.7380, -3.9990], ['Bodmin', 50.4670, -4.7180], ['Padstow', 50.5420, -4.9380]]],
            ['UK: Jurassic Coast: Exmouth to Weymouth', 'Dorset and East Devon fossils coast.', [['Exmouth', 50.6190, -3.4130], ['Lyme Regis', 50.7250, -2.9360], ['Durdle Door', 50.6210, -2.2770], ['Weymouth', 50.6140, -2.4560]]],
            ['UK: New Forest and Southampton', 'Wild ponies and ancient woodland.', [['Southampton', 50.9097, -1.4044], ['Lyndhurst', 50.8720, -1.5920], ['Lymington', 50.7580, -1.5390]]],
            ['UK: Snowdonia: Betws-y-Coed to Snowdon', 'Welsh mountains.', [['Betws-y-Coed', 53.0925, -3.8030], ['Capel Curig', 53.0900, -3.9340], ['Pen-y-Pass', 53.0820, -4.0230], ['Caernarfon', 53.1390, -4.2770]]],
            ['UK: Brecon Beacons: Abergavenny to Brecon', 'Black Mountains road.', [['Abergavenny', 51.8240, -3.0170], ['Crickhowell', 51.8590, -3.1370], ['Brecon', 51.9460, -3.3910]]],
            ['UK: Cardiff to Pembrokeshire', 'South Wales coast road.', [['Cardiff', 51.4816, -3.1791], ['Swansea', 51.6214, -3.9436], ['Tenby', 51.6730, -4.7040], ['St Davids', 51.8820, -5.2650]]],
            ['UK: Peak District: Buxton to Castleton', 'Dales and caverns.', [['Buxton', 53.2590, -1.9100], ['Winnats Pass', 53.3340, -1.8040], ['Castleton', 53.3430, -1.7780]]],
            ['UK: Manchester to Lake District', 'M6 north to Windermere.', [['Manchester', 53.4808, -2.2426], ['Lancaster', 54.0466, -2.8007], ['Kendal', 54.3280, -2.7450], ['Windermere', 54.3800, -2.9060]]],
            ['UK: Lake District: Windermere to Keswick', 'Fells and lakes.', [['Windermere', 54.3800, -2.9060], ['Ambleside', 54.4320, -2.9610], ['Thirlmere', 54.5360, -3.0630], ['Keswick', 54.6010, -3.1340]]],
            ['UK: York to Whitby via North York Moors', 'Moorland heather to the abbey.', [['York', 53.9590, -1.0815], ['Pickering', 54.2460, -0.7770], ['Goathland', 54.3980, -0.7140], ['Whitby', 54.4858, -0.6206]]],
            ['UK: Yorkshire Dales: Skipton to Hawes', 'Limestone valleys.', [['Skipton', 53.9620, -2.0170], ['Malham', 54.0620, -2.1530], ['Buckden', 54.2000, -2.0200], ['Hawes', 54.3050, -2.1990]]],
            ['UK: Hadrian\'s Wall: Carlisle to Newcastle', 'Roman frontier road.', [['Carlisle', 54.8925, -2.9329], ['Housesteads', 55.0230, -2.3270], ['Hexham', 54.9710, -2.1010], ['Newcastle', 54.9783, -1.6178]]],
            ['UK: Northumberland Coast: Alnwick to Berwick', 'Castles and beaches.', [['Alnwick Castle', 55.4160, -1.7060], ['Bamburgh', 55.6070, -1.7090], ['Holy Island Causeway', 55.6680, -1.8000], ['Berwick-upon-Tweed', 55.7710, -2.0060]]],
            ['UK: Edinburgh to St Andrews', 'Forth Road Bridge and Fife.', [['Edinburgh', 55.9533, -3.1883], ['Forth Bridge', 56.0010, -3.3880], ['Kirkcaldy', 56.1100, -3.1600], ['St Andrews', 56.3398, -2.7967]]],
            ['UK: Glasgow to Loch Lomond and Glencoe', 'Bonnie banks to the glen.', [['Glasgow', 55.8642, -4.2518], ['Balloch', 56.0000, -4.5820], ['Tyndrum', 56.4310, -4.7160], ['Glencoe', 56.6820, -5.1000]]],
            ['UK: Fort William to Skye', 'Road to the Isles and the bridge.', [['Fort William', 56.8198, -5.1052], ['Eilean Donan', 57.2740, -5.5160], ['Skye Bridge', 57.2740, -5.7210], ['Portree', 57.4120, -6.1940]]],
            ['UK: North Coast 500 East: Inverness to John o\' Groats', 'Highland coast road.', [['Inverness', 57.4778, -4.2247], ['Dornoch', 57.8800, -4.0300], ['Wick', 58.4390, -3.0940], ['John o\' Groats', 58.6373, -3.0689]]],
            ['UK: Cairngorms: Aviemore to Braemar', 'Royal Deeside highlands.', [['Aviemore', 57.1950, -3.8260], ['Tomintoul', 57.2510, -3.3770], ['Braemar', 57.0060, -3.3970]]],
            ['UK: Aberdeen Castle Trail', 'Granite city to Craigievar.', [['Aberdeen', 57.1497, -2.0943], ['Crathes Castle', 57.0750, -2.4000], ['Craigievar Castle', 57.1360, -2.6870]]],
            ['UK: Belfast to Giant\'s Causeway', 'Causeway Coastal Route.', [['Belfast', 54.5973, -5.9301], ['Carnlough', 54.9940, -5.9930], ['Ballycastle', 55.2040, -6.2500], ['Giant\'s Causeway', 55.2408, -6.5116]]],
            ['UK: Norfolk Broads and Coast', 'Norwich to Holkham.', [['Norwich', 52.6309, 1.2974], ['Wroxham', 52.7120, 1.4000], ['Cromer', 52.9320, 1.3000], ['Holkham Beach', 52.9650, 0.8070]]],
            ['UK: Cambridge to Ely and Newmarket', 'Fens and cathedral.', [['Cambridge', 52.2053, 0.1218], ['Ely', 52.3980, 0.2620], ['Newmarket', 52.2440, 0.4080]]],
            ['UK: Birmingham to Stratford-upon-Avon', 'Shakespeare country.', [['Birmingham', 52.4862, -1.8904], ['Warwick', 52.2820, -1.5850], ['Stratford-upon-Avon', 52.1917, -1.7083]]],
            ['UK: Liverpool to Chester', 'Mersey to Roman walled city.', [['Liverpool', 53.4084, -2.9916], ['Ellesmere Port', 53.2790, -2.8970], ['Chester', 53.1930, -2.8930]]],
        ];
    }
}
