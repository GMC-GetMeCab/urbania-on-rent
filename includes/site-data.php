<?php
// Shared content used across the homepage, fleet, blog and article pages.

$site_phone_display = '+91 72908 85949';
$site_phone_tel     = '+917290885949';
$site_whatsapp      = '917290885949';
$site_email         = 'rentonurbania@gmail.com';
$site_address       = 'B-26, Rajeev Nagar, Near Radhey Krishna Mandir, Begumpur, New Delhi - 110086 (Opp. Rohini Sec-22)';
$site_url           = 'https://urbaniaonrentdelhi.co.in';

function wa_link($text) {
    global $site_whatsapp;
    return 'https://wa.me/' . $site_whatsapp . '?text=' . rawurlencode($text);
}

$fleet = [
    ['slug' => '9-seater', 'name' => '9 Seater Urbania (Maharaja)', 'seats' => 9, 'price' => 45, 'img' => 'images/urbania-4.webp', 'tag' => 'Ultra luxury',
     'type' => 'luxury', 'url' => '9-seater-urbania-maharaja-delhi.php',
     'alt' => '9 seater Force Urbania Luxury Maharaja on rent in Delhi NCR with extra-wide seats – luxury Urbania hire for VIP & family trips',
     'best' => 'VIP guests, honeymoon couples, premium family tours',
     'features' => ['Extra-wide Maharaja seats', 'Privacy partition', 'Smart TV & premium WiFi', 'Mini bar & mood lighting']],
    ['slug' => '12-seater', 'name' => '12 Seater Urbania (Maharaja)', 'seats' => 12, 'price' => 45, 'img' => 'images/urbania-1.webp', 'tag' => 'Custom interior',
     'type' => 'luxury', 'url' => '12-seater-urbania-luxury-delhi.php',
     'alt' => '12 seater Force Urbania Luxury Maharaja on rent in Delhi NCR with captain seats – premium Urbania for weddings & corporate tours',
     'best' => 'Destination weddings, film crews, premium group events',
     'features' => ['Captain seats with armrests', 'Premium entertainment', 'Reclining seats', 'Designer interiors']],
    ['slug' => '16-seater', 'name' => '16 Seater Urbania', 'seats' => 16, 'price' => 40, 'img' => 'images/urbania-5.webp', 'tag' => '2x1 seating',
     'type' => 'normal', 'url' => '16-seater-urbania-normal-delhi.php',
     'alt' => '16 seater Force Urbania Normal on rent in Delhi NCR with 2x1 pushback seats – budget Urbania for group tours & pilgrimages',
     'best' => 'Senior citizens, long-distance tours, corporate delegations',
     'features' => ['2x1 pushback seats', 'Walk-through aisle', 'Entertainment system', 'Charging points']],
];

// Blog posts. `route` links each guide to its booking page.
$blogs = [
    'delhi-to-jaipur'    => ['title' => 'The Ultimate Delhi to Jaipur Road Trip Guide', 'dest' => 'Jaipur', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Rajasthan', 'dist' => '280 km', 'time' => '4 hrs', 'read' => 5, 'route' => 'delhi-to-jaipur-urbania.php',
        'excerpt' => 'The new expressway, a Neemrana Fort stop, and why a luxury Force Urbania on rent in Delhi is the best way to tour the Pink City.'],
    'delhi-to-agra'      => ['title' => 'Journey to the Taj: Delhi to Agra Guide', 'dest' => 'Agra', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Uttar Pradesh', 'dist' => '210 km', 'time' => '3 hrs', 'read' => 4, 'route' => 'delhi-to-agra-urbania.php',
        'excerpt' => 'Cruise the Yamuna Expressway, catch a sunrise Taj Mahal view, and plan the perfect day trip with Urbania hire in Delhi.'],
    'delhi-to-manali'    => ['title' => 'Escaping to the Hills: Delhi to Manali', 'dest' => 'Manali', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '530 km', 'time' => '11 hrs', 'read' => 7, 'route' => 'delhi-to-manali-urbania.php',
        'excerpt' => 'Atal Tunnel, Solang snow points and smooth mountain hairpins in a luxury Urbania rental built for the hills.'],
    'delhi-to-shimla'    => ['title' => 'The Queen of Hills: Delhi to Shimla Guide', 'dest' => 'Shimla', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '340 km', 'time' => '7 hrs', 'read' => 5, 'route' => 'delhi-to-shimla-urbania.php',
        'excerpt' => 'Colonial charm on Mall Road, Kufri adventure parks, and booking an AC Force Urbania on rent in Delhi for the drive up.'],
    'delhi-to-rishikesh' => ['title' => 'Spiritual & Adventure: Delhi to Rishikesh', 'dest' => 'Rishikesh', 'cat' => 'spiritual', 'tag' => 'Adventure', 'region' => 'Uttarakhand', 'dist' => '240 km', 'time' => '4.5 hrs', 'read' => 5, 'route' => 'delhi-to-rishikesh-urbania.php',
        'excerpt' => 'Ganga rafting, cliff jumping and yoga ashrams — plus a reliable Urbania with driver in Delhi for weekend group trips.'],
    'delhi-to-haridwar'  => ['title' => 'Divine Pilgrimage: Delhi to Haridwar', 'dest' => 'Haridwar', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Uttarakhand', 'dist' => '220 km', 'time' => '4 hrs', 'read' => 4, 'route' => 'delhi-to-haridwar-urbania.php',
        'excerpt' => 'Har Ki Pauri, sacred temples and ghat timings — with comfortable, elder-friendly Urbania for rent in Delhi.'],
    'delhi-to-amritsar'  => ['title' => 'Delhi to Amritsar Road Trip: Golden Temple Guide', 'dest' => 'Amritsar', 'cat' => 'spiritual', 'tag' => 'Spiritual', 'region' => 'Punjab', 'dist' => '450 km', 'time' => '7.5 hrs', 'read' => 6, 'route' => 'delhi-to-amritsar-urbania.php',
        'excerpt' => 'Drive the GT Road, stop for Murthal parathas, witness the Wagah Border ceremony, and book a luxury Urbania in Delhi.'],
    'delhi-to-udaipur'   => ['title' => 'Venice of the East: Delhi to Udaipur Road Trip', 'dest' => 'Udaipur', 'cat' => 'heritage', 'tag' => 'Royal Luxury', 'region' => 'Rajasthan', 'dist' => '660 km', 'time' => '10.5 hrs', 'read' => 7, 'route' => 'delhi-to-udaipur-urbania.php',
        'excerpt' => 'Royal palaces, sunset boats on Lake Pichola and Aravalli routes in a luxury Force Urbania from Delhi.'],
    'delhi-to-nainital'  => ['title' => 'Emerald Lakes of Kumaon: Delhi to Nainital', 'dest' => 'Nainital', 'cat' => 'hill', 'tag' => 'Lakes', 'region' => 'Uttarakhand', 'dist' => '300 km', 'time' => '7 hrs', 'read' => 5, 'route' => 'delhi-to-nainital-urbania.php',
        'excerpt' => 'Naini Lake boating, Snow View cable cars and pine-forest viewpoints — reserve a premium Urbania for outstation from Delhi.'],
    'delhi-to-mussoorie' => ['title' => 'Misty Valleys: Delhi to Mussoorie Road Trip', 'dest' => 'Mussoorie', 'cat' => 'hill', 'tag' => 'Hills', 'region' => 'Uttarakhand', 'dist' => '290 km', 'time' => '6 hrs', 'read' => 5, 'route' => 'delhi-to-mussoorie-urbania.php',
        'excerpt' => 'Kempty Falls, Landour bakeries and Lal Tibba views, driven comfortably in an Urbania for group tours from Delhi.'],
    'delhi-to-varanasi'  => ['title' => 'Ancient Kashi: Delhi to Varanasi Road Trip', 'dest' => 'Varanasi', 'cat' => 'spiritual', 'tag' => 'Expressway', 'region' => 'Uttar Pradesh', 'dist' => '820 km', 'time' => '12 hrs', 'read' => 8, 'route' => 'delhi-to-varanasi-urbania.php',
        'excerpt' => 'Agra-Lucknow and Purvanchal Expressways, Dashashwamedh Aarti and the Kashi Vishwanath Corridor by Urbania rental from Delhi NCR.'],
    'delhi-to-chardham'  => ['title' => 'Sacred Himalayan Circuit: Char Dham Yatra Guide', 'dest' => 'Char Dham', 'cat' => 'spiritual', 'tag' => 'Sacred Circuit', 'region' => 'Uttarakhand', 'dist' => '1,600+ km', 'time' => '10–12 days', 'read' => 10, 'route' => 'char-dham-urbania-package.php',
        'excerpt' => 'Yamunotri, Gangotri, Kedarnath and Badrinath — a full itinerary and why Force Urbania on rent in Delhi is the safest yatra vehicle.'],
    'delhi-to-khatu-shyam' => ['title' => 'Delhi to Khatu Shyam Ji by Force Urbania: Darshan Guide', 'dest' => 'Khatu Shyam', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Rajasthan', 'dist' => '265 km', 'time' => '5.5 hrs', 'read' => 5, 'route' => 'delhi-to-khatu-shyam-urbania-on-rent.php',
        'excerpt' => 'Shyam Baba darshan, the Phalgun mela crowds and a Salasar Balaji add-on, travelling together in a Force Urbania on rent in Delhi.'],
    'delhi-to-vrindavan' => ['title' => 'Delhi to Vrindavan & Mathura: Braj Yatra by Force Urbania', 'dest' => 'Vrindavan', 'cat' => 'spiritual', 'tag' => 'Braj Yatra', 'region' => 'Uttar Pradesh', 'dist' => '165 km', 'time' => '3 hrs', 'read' => 5, 'route' => 'delhi-to-vrindavan-urbania-on-rent.php',
        'excerpt' => 'Banke Bihari, Prem Mandir, Mathura and Govardhan in one easy day or weekend trip by Force Urbania hire from Delhi.'],
    'delhi-to-ayodhya' => ['title' => 'Delhi to Ayodhya Ram Mandir Yatra by Force Urbania', 'dest' => 'Ayodhya', 'cat' => 'spiritual', 'tag' => 'Ram Janmabhoomi', 'region' => 'Uttar Pradesh', 'dist' => '690 km', 'time' => '11 hrs', 'read' => 6, 'route' => 'delhi-to-ayodhya-urbania-on-rent.php',
        'excerpt' => 'Expressways all the way to Shri Ram Janmabhoomi, Hanuman Garhi and the Saryu aarti, in a comfortable Force Urbania from Delhi.'],
    'delhi-to-jim-corbett' => ['title' => 'Delhi to Jim Corbett: Weekend Safari Trip by Force Urbania', 'dest' => 'Jim Corbett', 'cat' => 'hill', 'tag' => 'Wildlife', 'region' => 'Uttarakhand', 'dist' => '255 km', 'time' => '5.5 hrs', 'read' => 5, 'route' => 'delhi-to-jim-corbett-urbania-on-rent.php',
        'excerpt' => 'India\'s oldest national park, jungle safaris, Garjia Devi and riverside resorts, a perfect group weekend by Force Urbania from Delhi.'],
    'delhi-to-dharamshala' => ['title' => 'Delhi to Dharamshala & McLeod Ganj by Force Urbania', 'dest' => 'Dharamshala', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '480 km', 'time' => '9.5 hrs', 'read' => 5, 'route' => 'delhi-to-dharamshala-urbania.php',
        'excerpt' => 'Tibetan monasteries, Bhagsu waterfall, the Triund trek and Dhauladhar views, on a hill trip by Force Urbania hire from Delhi.'],
    'delhi-to-jaisalmer' => ['title' => 'Delhi to Jaisalmer: The Golden City Road Trip by Force Urbania', 'dest' => 'Jaisalmer', 'cat' => 'heritage', 'tag' => 'Desert', 'region' => 'Rajasthan', 'dist' => '770 km', 'time' => '13 hrs', 'read' => 6, 'route' => 'delhi-to-jaisalmer-urbania.php',
        'excerpt' => 'The living Golden Fort, havelis, Gadisar Lake and a night at the Sam sand dunes, on a desert road trip by Force Urbania from Delhi.'],
    'delhi-to-ranthambore' => ['title' => 'Delhi to Ranthambore: Tiger Safari Trip by Force Urbania', 'dest' => 'Ranthambore', 'cat' => 'heritage', 'tag' => 'Tigers & Forts', 'region' => 'Rajasthan', 'dist' => '380 km', 'time' => '6 hrs', 'read' => 5, 'route' => 'delhi-to-ranthambore-urbania.php',
        'excerpt' => 'Tiger safaris, the UNESCO-listed Ranthambore Fort and Trinetra Ganesh, via the new Delhi–Mumbai Expressway in a Force Urbania.'],
    'delhi-to-kasol' => ['title' => 'Delhi to Kasol & Parvati Valley by Force Urbania', 'dest' => 'Kasol', 'cat' => 'hill', 'tag' => 'Parvati Valley', 'region' => 'Himachal', 'dist' => '520 km', 'time' => '11 hrs', 'read' => 5, 'route' => 'delhi-to-kasol-urbania-on-rent.php',
        'excerpt' => 'Riverside cafes, Manikaran Sahib, the Kheerganga trek and Tosh: a Parvati Valley group trip by Force Urbania hire from Delhi.'],
    'delhi-to-lansdowne' => ['title' => 'Delhi to Lansdowne: A Quiet Hill Weekend by Force Urbania', 'dest' => 'Lansdowne', 'cat' => 'hill', 'tag' => 'Quiet Hills', 'region' => 'Uttarakhand', 'dist' => '260 km', 'time' => '6 hrs', 'read' => 4, 'route' => 'delhi-to-lansdowne-urbania-on-rent.php',
        'excerpt' => 'A peaceful cantonment hill town with pine forests, Bhulla Tal and Tip-n-Top views, an easy weekend by Force Urbania from Delhi.'],
    'delhi-to-vaishno-devi' => ['title' => 'Delhi to Vaishno Devi (Katra) Yatra by Force Urbania', 'dest' => 'Vaishno Devi', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Jammu & Kashmir', 'dist' => '650 km', 'time' => '12 hrs', 'read' => 6, 'route' => 'delhi-to-vaishno-devi-urbania-on-rent.php',
        'excerpt' => 'Overnight drive to Katra, yatra registration, the trek, battery cars and helicopter options, and Bhairon Baba darshan for the whole family.'],
    'delhi-to-pushkar' => ['title' => 'Delhi to Pushkar & Ajmer Road Trip by Force Urbania', 'dest' => 'Pushkar', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Rajasthan', 'dist' => '410 km', 'time' => '7.5 hrs', 'read' => 5, 'route' => 'delhi-to-pushkar-urbania-on-rent.php',
        'excerpt' => 'The Brahma temple, the ghats of Pushkar Sarovar, Ajmer Sharif and the camel fair, in a relaxed Rajasthan weekend by Force Urbania.'],
    'delhi-to-dalhousie' => ['title' => 'Delhi to Dalhousie & Khajjiar by Force Urbania', 'dest' => 'Dalhousie', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '560 km', 'time' => '11 hrs', 'read' => 5, 'route' => 'delhi-to-dalhousie-urbania-on-rent.php',
        'excerpt' => 'Colonial churches, pine forests and the meadow of Khajjiar, the "Mini Switzerland of India", on a calm hill trip by Force Urbania.'],
    'delhi-to-auli' => ['title' => 'Delhi to Auli: Snow and Skiing Trip by Force Urbania', 'dest' => 'Auli', 'cat' => 'hill', 'tag' => 'Snow & Skiing', 'region' => 'Uttarakhand', 'dist' => '500 km', 'time' => '12 hrs', 'read' => 5, 'route' => 'delhi-to-auli-urbania-on-rent.php',
        'excerpt' => 'India’s best-known ski slopes, the Joshimath ropeway and Nanda Devi views: a winter snow trip from Delhi by Force Urbania.'],
    'delhi-to-chopta' => ['title' => 'Delhi to Chopta, Tungnath & Chandrashila by Force Urbania', 'dest' => 'Chopta', 'cat' => 'hill', 'tag' => 'Trek & Meadows', 'region' => 'Uttarakhand', 'dist' => '440 km', 'time' => '11 hrs', 'read' => 5, 'route' => 'delhi-to-chopta-urbania-on-rent.php',
        'excerpt' => 'The "Mini Switzerland of Uttarakhand", the world’s highest Shiva temple at Tungnath and sunrise from Chandrashila peak.'],
    'delhi-to-prayagraj' => ['title' => 'Delhi to Prayagraj: Triveni Sangam Yatra by Force Urbania', 'dest' => 'Prayagraj', 'cat' => 'spiritual', 'tag' => 'Sangam', 'region' => 'Uttar Pradesh', 'dist' => '680 km', 'time' => '10 hrs', 'read' => 5, 'route' => 'delhi-to-prayagraj-urbania-on-rent.php',
        'excerpt' => 'A holy dip at the Triveni Sangam, Hanuman Mandir and Anand Bhawan, with Ayodhya or Varanasi on the same trip.'],
    'delhi-to-lucknow' => ['title' => 'Delhi to Lucknow: Nawabi Food and Heritage Trip by Force Urbania', 'dest' => 'Lucknow', 'cat' => 'heritage', 'tag' => 'Nawabi Heritage', 'region' => 'Uttar Pradesh', 'dist' => '550 km', 'time' => '7 hrs', 'read' => 5, 'route' => 'delhi-to-lucknow-urbania-on-rent.php',
        'excerpt' => 'The Bara Imambara and Bhool Bhulaiya, Rumi Darwaza, Chowk’s kebabs and chikankari shopping, all on the expressway from Delhi.'],
    'delhi-to-mount-abu' => ['title' => 'Delhi to Mount Abu: Rajasthan’s Only Hill Station by Force Urbania', 'dest' => 'Mount Abu', 'cat' => 'hill', 'tag' => 'Rajasthan Hills', 'region' => 'Rajasthan', 'dist' => '750 km', 'time' => '12 hrs', 'read' => 5, 'route' => 'delhi-to-mount-abu-urbania-on-rent.php',
        'excerpt' => 'The marble Dilwara temples, Nakki Lake, Sunset Point and Guru Shikhar, on a long Rajasthan road trip by Force Urbania.'],
    'delhi-to-neemrana' => ['title' => 'Delhi to Neemrana: A Fort Weekend Close to Delhi by Force Urbania', 'dest' => 'Neemrana', 'cat' => 'heritage', 'tag' => 'Fort Getaway', 'region' => 'Rajasthan', 'dist' => '125 km', 'time' => '2.5 hrs', 'read' => 4, 'route' => 'delhi-to-neemrana-urbania-on-rent.php',
        'excerpt' => 'A 15th-century fort-palace, zip-lining and a stepwell, just two and a half hours from Delhi: perfect for team outings and family lunches.'],
    'delhi-to-bir-billing' => ['title' => 'Delhi to Bir Billing: Paragliding Capital of India by Force Urbania', 'dest' => 'Bir Billing', 'cat' => 'hill', 'tag' => 'Paragliding', 'region' => 'Himachal', 'dist' => '510 km', 'time' => '11 hrs', 'read' => 5, 'route' => 'delhi-to-bir-biling-urbania-on-rent.php',
        'excerpt' => 'Tandem paragliding from Billing, Tibetan monasteries in Bir and cafes with Dhauladhar views: an adventure trip for friends.'],
    'delhi-to-jodhpur' => ['title' => 'Delhi to Jodhpur Road Trip by Force Urbania: The Blue City', 'dest' => 'Jodhpur', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Rajasthan', 'dist' => '600 km', 'time' => '10 hrs', 'read' => 5, 'route' => 'delhi-to-jodhpur-urbania-on-rent.php',
        'excerpt' => 'Mehrangarh Fort, the blue lanes of the old city, Umaid Bhawan and Osian, on a comfortable Rajasthan road trip.'],
    'delhi-to-bikaner' => ['title' => 'Delhi to Bikaner Road Trip by Force Urbania: Forts, Havelis and Camels', 'dest' => 'Bikaner', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Rajasthan', 'dist' => '450 km', 'time' => '8 hrs', 'read' => 5, 'route' => 'delhi-to-bikaner-urbania-on-rent.php',
        'excerpt' => 'Junagarh Fort, the Karni Mata temple, the camel research farm and famous bhujia, on the way to the desert.'],
    'delhi-to-chittorgarh' => ['title' => 'Delhi to Chittorgarh Road Trip by Force Urbania: India’s Largest Fort', 'dest' => 'Chittorgarh', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Rajasthan', 'dist' => '580 km', 'time' => '10 hrs', 'read' => 5, 'route' => 'delhi-to-chittorgarh-urbania-on-rent.php',
        'excerpt' => 'The Vijay Stambh, Rani Padmini’s palace and stories of Rajput courage, on the way to Udaipur.'],
    'delhi-to-kumbhalgarh' => ['title' => 'Delhi to Kumbhalgarh and Ranakpur by Force Urbania', 'dest' => 'Kumbhalgarh', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Rajasthan', 'dist' => '650 km', 'time' => '11 hrs', 'read' => 5, 'route' => 'delhi-to-kumbhalgarh-urbania-on-rent.php',
        'excerpt' => 'The fort with the second-longest wall in the world and the marble Ranakpur Jain temple, near Udaipur.'],
    'delhi-to-sariska' => ['title' => 'Delhi to Sariska by Force Urbania: Tiger Reserve Weekend', 'dest' => 'Sariska', 'cat' => 'heritage', 'tag' => 'Wildlife', 'region' => 'Rajasthan', 'dist' => '200 km', 'time' => '4.5 hrs', 'read' => 4, 'route' => 'delhi-to-sariska-urbania-on-rent.php',
        'excerpt' => 'Jungle safaris, Bhangarh Fort and the Siliserh lake palace, all close to Delhi for a weekend.'],
    'delhi-to-khajuraho' => ['title' => 'Delhi to Khajuraho Road Trip by Force Urbania: Temples and Orchha', 'dest' => 'Khajuraho', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Madhya Pradesh', 'dist' => '620 km', 'time' => '11 hrs', 'read' => 6, 'route' => 'delhi-to-khajuraho-urbania-on-rent.php',
        'excerpt' => 'UNESCO temples, the light and sound show, Panna National Park and Orchha’s riverside palaces.'],
    'delhi-to-mehandipur-balaji' => ['title' => 'Delhi to Mehandipur Balaji Darshan by Force Urbania', 'dest' => 'Mehandipur Balaji', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Rajasthan', 'dist' => '250 km', 'time' => '5 hrs', 'read' => 4, 'route' => 'delhi-to-mehandipur-balaji-urbania-on-rent.php',
        'excerpt' => 'Darshan rules, busy days and how to add Khatu Shyam ji or Salasar Balaji on the same trip.'],
    'delhi-to-chintpurni' => ['title' => 'Delhi to Chintpurni and Jwala Ji: Himachal Devi Yatra by Force Urbania', 'dest' => 'Chintpurni', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Himachal', 'dist' => '410 km', 'time' => '8.5 hrs', 'read' => 5, 'route' => 'delhi-to-chintpurni-urbania-on-rent.php',
        'excerpt' => 'Chintpurni, Jwala Ji, Kangra and Chamunda Devi: the Himachal Shakti yatra in 3 to 4 days.'],
    'delhi-to-kurukshetra' => ['title' => 'Delhi to Kurukshetra Day Trip by Force Urbania: The Land of the Gita', 'dest' => 'Kurukshetra', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Haryana', 'dist' => '160 km', 'time' => '3 hrs', 'read' => 4, 'route' => 'delhi-to-kurukshetra-urbania-on-rent.php',
        'excerpt' => 'Brahma Sarovar, Jyotisar and the Krishna museum, an easy one-day yatra for families and schools.'],
    'delhi-to-chandigarh' => ['title' => 'Delhi to Chandigarh Weekend by Force Urbania: Rock Garden to Morni Hills', 'dest' => 'Chandigarh', 'cat' => 'heritage', 'tag' => 'City', 'region' => 'Punjab & Haryana', 'dist' => '250 km', 'time' => '5 hrs', 'read' => 4, 'route' => 'delhi-to-chandigarh-urbania-on-rent.php',
        'excerpt' => 'The Rock Garden, Sukhna Lake, Rose Garden, Pinjore and Morni Hills, in a relaxed weekend from Delhi.'],
    'delhi-to-kasauli' => ['title' => 'Delhi to Kasauli Weekend by Force Urbania', 'dest' => 'Kasauli', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '300 km', 'time' => '6 hrs', 'read' => 4, 'route' => 'delhi-to-kasauli-urbania-on-rent.php',
        'excerpt' => 'Monkey Point, Christ Church, the Gilbert Trail and quiet pine forests, the easiest hill weekend from Delhi.'],
    'delhi-to-palampur' => ['title' => 'Delhi to Palampur by Force Urbania: Tea Gardens and the Dhauladhars', 'dest' => 'Palampur', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '500 km', 'time' => '10 hrs', 'read' => 5, 'route' => 'delhi-to-palampur-urbania-on-rent.php',
        'excerpt' => 'Tea gardens, the Baijnath temple, Andretta artists’ village and Bir nearby, under snowy Dhauladhar peaks.'],
    'delhi-to-kausani' => ['title' => 'Delhi to Kausani by Force Urbania: 300 km of Himalayan Views', 'dest' => 'Kausani', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Uttarakhand', 'dist' => '410 km', 'time' => '10 hrs', 'read' => 5, 'route' => 'delhi-to-kausani-urbania-on-rent.php',
        'excerpt' => 'Sunrise over Trishul and Nanda Devi, the Anasakti Ashram, tea gardens and Baijnath temples.'],
    'delhi-to-ranikhet' => ['title' => 'Delhi to Ranikhet by Force Urbania: A Quiet Kumaon Cantonment', 'dest' => 'Ranikhet', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Uttarakhand', 'dist' => '360 km', 'time' => '9 hrs', 'read' => 4, 'route' => 'delhi-to-ranikhet-urbania-on-rent.php',
        'excerpt' => 'Pine forests, the golf course, Jhula Devi temple and Chaubatia orchards, in a calm Kumaon hill town.'],
    'delhi-to-binsar' => ['title' => 'Delhi to Binsar by Force Urbania: Forest Stays and Himalayan Views', 'dest' => 'Binsar', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Uttarakhand', 'dist' => '400 km', 'time' => '10 hrs', 'read' => 4, 'route' => 'delhi-to-binsar-urbania-on-rent.php',
        'excerpt' => 'Zero Point views, oak and rhododendron forest, birdwatching and quiet stays near Almora.'],
    'delhi-to-mukteshwar' => ['title' => 'Delhi to Mukteshwar by Force Urbania: Orchards, Temple and Cliff Views', 'dest' => 'Mukteshwar', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Uttarakhand', 'dist' => '340 km', 'time' => '8.5 hrs', 'read' => 4, 'route' => 'delhi-to-mukteshwar-urbania-on-rent.php',
        'excerpt' => 'The Mukteshwar Dham temple, Chauli ki Jali cliffs, orchards and Himalayan views, near Nainital.'],
    'delhi-to-bhimtal' => ['title' => 'Delhi to Bhimtal by Force Urbania: The Lake District of Kumaon', 'dest' => 'Bhimtal', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Uttarakhand', 'dist' => '300 km', 'time' => '7.5 hrs', 'read' => 4, 'route' => 'delhi-to-bhimtal-urbania-on-rent.php',
        'excerpt' => 'Bhimtal, Naukuchiatal and Sattal lakes, boating and quiet lake-side stays, a calmer option than Nainital.'],
    'delhi-to-dhanaulti' => ['title' => 'Delhi to Dhanaulti by Force Urbania: Snow and Deodar Forests near Mussoorie', 'dest' => 'Dhanaulti', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Uttarakhand', 'dist' => '320 km', 'time' => '8 hrs', 'read' => 4, 'route' => 'delhi-to-dhanaulti-urbania-on-rent.php',
        'excerpt' => 'Eco parks, Surkanda Devi temple and winter snow, a quieter neighbour of Mussoorie.'],
    'delhi-to-kanatal' => ['title' => 'Delhi to Kanatal by Force Urbania: Camping and Bonfires in the Hills', 'dest' => 'Kanatal', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Uttarakhand', 'dist' => '310 km', 'time' => '8 hrs', 'read' => 4, 'route' => 'delhi-to-kanatal-urbania-on-rent.php',
        'excerpt' => 'Camps, bonfires, Kodia forest treks and Surkanda Devi, a group-friendly hill weekend.'],
    'delhi-to-almora' => ['title' => 'Delhi to Almora by Force Urbania: Kasar Devi, Jageshwar and Kumaon Sunsets', 'dest' => 'Almora', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Uttarakhand', 'dist' => '380 km', 'time' => '9 hrs', 'read' => 5, 'route' => 'delhi-to-almora-urbania-on-rent.php',
        'excerpt' => 'An old Kumaon town of temples, sunsets and bal mithai, with Jageshwar Dham an hour away.'],
    'delhi-to-munsiyari' => ['title' => 'Delhi to Munsiyari by Force Urbania: Face to Face with the Panchachuli Peaks', 'dest' => 'Munsiyari', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Uttarakhand', 'dist' => '600 km', 'time' => '14 hrs', 'read' => 6, 'route' => 'delhi-to-munsiyari-urbania-on-rent.php',
        'excerpt' => 'A far Kumaon village facing the five Panchachuli peaks, with Birthi Falls and Khaliya Top on the way.'],
    'delhi-to-chakrata' => ['title' => 'Delhi to Chakrata by Force Urbania: Tiger Falls and Deodar Forests', 'dest' => 'Chakrata', 'cat' => 'hill', 'tag' => 'Quiet Hills', 'region' => 'Uttarakhand', 'dist' => '310 km', 'time' => '8 hrs', 'read' => 4, 'route' => 'delhi-to-chakrata-urbania-on-rent.php',
        'excerpt' => 'A quiet cantonment town above Dehradun with Tiger Falls, Deoban and few crowds.'],
    'delhi-to-narkanda' => ['title' => 'Delhi to Narkanda by Force Urbania: Hatu Peak, Snow and Apple Country', 'dest' => 'Narkanda', 'cat' => 'hill', 'tag' => 'Snow & Skiing', 'region' => 'Himachal', 'dist' => '420 km', 'time' => '10 hrs', 'read' => 5, 'route' => 'delhi-to-narkanda-urbania-on-rent.php',
        'excerpt' => 'Snow slopes, Hatu Peak temple and apple orchards, about 60 km beyond Shimla.'],
    'delhi-to-kufri' => ['title' => 'Delhi to Kufri by Force Urbania: Snow Point, Mahasu Peak and Fun World', 'dest' => 'Kufri', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '360 km', 'time' => '8.5 hrs', 'read' => 4, 'route' => 'delhi-to-kufri-urbania-on-rent.php',
        'excerpt' => 'Snow play, pony rides to Mahasu Peak and the Himalayan Nature Park, just past Shimla.'],
    'delhi-to-chail' => ['title' => 'Delhi to Chail by Force Urbania: A Royal Hill Retreat', 'dest' => 'Chail', 'cat' => 'hill', 'tag' => 'Quiet Hills', 'region' => 'Himachal', 'dist' => '350 km', 'time' => '8 hrs', 'read' => 4, 'route' => 'delhi-to-chail-urbania-on-rent.php',
        'excerpt' => 'The Maharaja of Patiala’s summer palace, one of the highest cricket grounds and pine forests.'],
    'delhi-to-tirthan-valley' => ['title' => 'Delhi to Tirthan Valley by Force Urbania: River Stays, Jibhi and Jalori Pass', 'dest' => 'Tirthan Valley', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '490 km', 'time' => '11 hrs', 'read' => 5, 'route' => 'delhi-to-tirthan-valley-urbania-on-rent.php',
        'excerpt' => 'Riverside cottages, the Great Himalayan National Park, Jibhi waterfall and Serolsar Lake.'],
    'delhi-to-spiti-valley' => ['title' => 'Delhi to Spiti Valley by Force Urbania: The Kinnaur–Kaza Road Trip', 'dest' => 'Spiti Valley', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '750 km', 'time' => '2–3 days', 'read' => 7, 'route' => 'delhi-to-spiti-valley-urbania-on-rent.php',
        'excerpt' => 'Monasteries, high villages and the cold desert of Spiti, done safely via Kinnaur.'],
    'delhi-to-kalpa' => ['title' => 'Delhi to Kalpa and Kinnaur by Force Urbania: Kinner Kailash, Sangla and Chitkul', 'dest' => 'Kalpa', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '600 km', 'time' => '2 days', 'read' => 6, 'route' => 'delhi-to-kalpa-urbania-on-rent.php',
        'excerpt' => 'Apple orchards, the holy Kinner Kailash range, Sangla valley and the last village Chitkul.'],
    'delhi-to-barog' => ['title' => 'Delhi to Barog by Force Urbania: Toy Train Tunnel and Pine Forests', 'dest' => 'Barog', 'cat' => 'hill', 'tag' => 'Quiet Hills', 'region' => 'Himachal', 'dist' => '320 km', 'time' => '6.5 hrs', 'read' => 4, 'route' => 'delhi-to-barog-urbania-on-rent.php',
        'excerpt' => 'A short hill break on the Kalka–Shimla highway, famous for the Barog railway tunnel.'],
    'delhi-to-patnitop' => ['title' => 'Delhi to Patnitop by Force Urbania: Meadows, Snow and a Vaishno Devi Add-on', 'dest' => 'Patnitop', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Jammu & Kashmir', 'dist' => '700 km', 'time' => '14 hrs', 'read' => 5, 'route' => 'delhi-to-patnitop-urbania-on-rent.php',
        'excerpt' => 'Sanasar meadows, Nathatop snow and pine forests, often combined with Vaishno Devi.'],
    'delhi-to-pahalgam' => ['title' => 'Delhi to Pahalgam by Force Urbania: Betaab, Aru and the Lidder Valley', 'dest' => 'Pahalgam', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Jammu & Kashmir', 'dist' => '900 km', 'time' => '2 days', 'read' => 6, 'route' => 'delhi-to-pahalgam-urbania-on-rent.php',
        'excerpt' => 'Pine forests, the Lidder river and the meadows of Betaab, Aru and Baisaran.'],
    'delhi-to-tehri-garhwal' => ['title' => 'Delhi to Tehri Lake by Force Urbania: Water Sports and Lake Camps', 'dest' => 'Tehri', 'cat' => 'hill', 'tag' => 'Lakes', 'region' => 'Uttarakhand', 'dist' => '330 km', 'time' => '7 hrs', 'read' => 4, 'route' => 'delhi-to-tehri-garhwal-urbania-on-rent.php',
        'excerpt' => 'Jet skis, boating and lakeside camps on one of Asia’s largest man-made lakes.'],
    'delhi-to-kullu' => ['title' => 'Delhi to Kullu by Force Urbania: Rafting, Shawls and the Dussehra Valley', 'dest' => 'Kullu', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '510 km', 'time' => '11 hrs', 'read' => 5, 'route' => 'delhi-to-kullu-urbania-on-rent.php',
        'excerpt' => 'River rafting on the Beas, Kullu shawls, Bijli Mahadev and the famous Kullu Dussehra.'],
    'delhi-to-morni-hills' => ['title' => 'Delhi to Morni Hills by Force Urbania: Haryana’s Only Hill Station', 'dest' => 'Morni Hills', 'cat' => 'hill', 'tag' => 'Hills', 'region' => 'Punjab & Haryana', 'dist' => '310 km', 'time' => '6 hrs', 'read' => 4, 'route' => 'delhi-to-morni-hills-urbania-on-rent.php',
        'excerpt' => 'Tikkar Tal lakes, a small fort and quiet forest roads near Panchkula.'],
    'delhi-to-naldehra' => ['title' => 'Delhi to Naldehra by Force Urbania: Golf, Deodars and Tattapani', 'dest' => 'Naldehra', 'cat' => 'hill', 'tag' => 'Quiet Hills', 'region' => 'Himachal', 'dist' => '370 km', 'time' => '8.5 hrs', 'read' => 4, 'route' => 'delhi-to-naldehra-urbania-on-rent.php',
        'excerpt' => 'An old golf course in deodar forest and hot springs at Tattapani, beyond Shimla.'],
    'delhi-to-chamba-hp' => ['title' => 'Delhi to Chamba by Force Urbania: Temples, Chaugan and the Ravi Valley', 'dest' => 'Chamba', 'cat' => 'hill', 'tag' => 'Himalayas', 'region' => 'Himachal', 'dist' => '580 km', 'time' => '13 hrs', 'read' => 5, 'route' => 'delhi-to-chamba-hp-urbania-on-rent.php',
        'excerpt' => 'Old stone temples, the Chaugan meadow and the Bhuri Singh museum, near Dalhousie and Khajjiar.'],
    'delhi-to-hemkunt-sahib' => ['title' => 'Delhi to Hemkunt Sahib by Force Urbania: Yatra Route and Valley of Flowers', 'dest' => 'Hemkunt Sahib', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Uttarakhand', 'dist' => '530 km', 'time' => '2 days', 'read' => 6, 'route' => 'delhi-to-hemkunt-sahib-urbania-on-rent.php',
        'excerpt' => 'Govindghat, the Ghangaria trek and the holy lake, with the Valley of Flowers on the same base.'],
    'delhi-to-gangotri' => ['title' => 'Delhi to Gangotri by Force Urbania: Source of the Ganga', 'dest' => 'Gangotri', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Uttarakhand', 'dist' => '480 km', 'time' => '11 hrs', 'read' => 5, 'route' => 'delhi-to-gangotri-urbania-on-rent.php',
        'excerpt' => 'Gangotri temple, Harsil valley and the road along the Bhagirathi, with Uttarkashi on the way.'],
    'delhi-to-yamunotri' => ['title' => 'Delhi to Yamunotri by Force Urbania: The First Dham of the Char Dham', 'dest' => 'Yamunotri', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Uttarakhand', 'dist' => '420 km', 'time' => '10 hrs', 'read' => 5, 'route' => 'delhi-to-yamunotri-urbania-on-rent.php',
        'excerpt' => 'The trek from Janki Chatti, Surya Kund, Divya Shila and Barkot, with route and season tips.'],
    'delhi-to-kedarnath' => ['title' => 'Delhi to Kedarnath by Force Urbania: Route to Gaurikund, Trek and Helicopter', 'dest' => 'Kedarnath', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Uttarakhand', 'dist' => '440 km', 'time' => '2 days', 'read' => 6, 'route' => 'delhi-to-kedarnath-urbania-on-rent.php',
        'excerpt' => 'The road to Sonprayag and Gaurikund, the 16 km trek, helicopter options and registration.'],
    'delhi-to-badrinath' => ['title' => 'Delhi to Badrinath by Force Urbania: Darshan, Mana Village and Route', 'dest' => 'Badrinath', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Uttarakhand', 'dist' => '570 km', 'time' => '2 days', 'read' => 6, 'route' => 'delhi-to-badrinath-urbania-on-rent.php',
        'excerpt' => 'Badrinath temple by road, Tapt Kund, Mana village and Vasudhara falls, with Joshimath on the way.'],
    'delhi-to-naina-devi' => ['title' => 'Delhi to Naina Devi by Force Urbania: Shaktipeeth Darshan on a Hilltop', 'dest' => 'Naina Devi', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Himachal', 'dist' => '360 km', 'time' => '8 hrs', 'read' => 4, 'route' => 'delhi-to-naina-devi-urbania-on-rent.php',
        'excerpt' => 'A hilltop Shaktipeeth with a ropeway, views of Gobind Sagar and Anandpur Sahib close by.'],
    'delhi-to-salasar' => ['title' => 'Delhi to Salasar Balaji by Force Urbania: Darshan with Khatu Shyam ji', 'dest' => 'Salasar Balaji', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Rajasthan', 'dist' => '330 km', 'time' => '6 hrs', 'read' => 4, 'route' => 'delhi-to-salasar-urbania-on-rent.php',
        'excerpt' => 'Salasar Balaji darshan, the Purnima fairs and how to add Khatu Shyam ji on the same trip.'],
    'delhi-to-nathdwara' => ['title' => 'Delhi to Nathdwara by Force Urbania: Shrinathji Darshan and the Statue of Belief', 'dest' => 'Nathdwara', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Rajasthan', 'dist' => '650 km', 'time' => '11 hrs', 'read' => 5, 'route' => 'delhi-to-nathdwara-urbania-on-rent.php',
        'excerpt' => 'Shrinathji’s eight daily darshans, the giant Shiva statue and Udaipur 50 km away.'],
    'delhi-to-govardhan' => ['title' => 'Delhi to Govardhan by Force Urbania: The 21 km Giriraj Parikrama', 'dest' => 'Govardhan', 'cat' => 'spiritual', 'tag' => 'Braj Yatra', 'region' => 'Uttar Pradesh', 'dist' => '160 km', 'time' => '3 hrs', 'read' => 4, 'route' => 'delhi-to-govardhan-urbania-on-rent.php',
        'excerpt' => 'The Govardhan parikrama, Radha Kund, Mansi Ganga and Mudiya Purnima, planned from Delhi.'],
    'delhi-to-chitrakoot' => ['title' => 'Delhi to Chitrakoot by Force Urbania: Ramghat, Kamadgiri and Gupt Godavari', 'dest' => 'Chitrakoot', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Uttar Pradesh', 'dist' => '700 km', 'time' => '12 hrs', 'read' => 5, 'route' => 'delhi-to-chitrakoot-urbania-on-rent.php',
        'excerpt' => 'Where Lord Ram spent his exile: Ramghat aarti, Kamadgiri parikrama and the Gupt Godavari caves.'],
    'delhi-to-naimisaradya' => ['title' => 'Delhi to Naimisharanya by Force Urbania: Chakra Tirth and Vyas Gaddi', 'dest' => 'Naimisharanya', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Uttar Pradesh', 'dist' => '460 km', 'time' => '8 hrs', 'read' => 4, 'route' => 'delhi-to-naimisaradya-urbania-on-rent.php',
        'excerpt' => 'The ancient forest of sages near Sitapur, with Chakra Tirth, Lalita Devi and Dadhichi Kund.'],
    'delhi-to-garh-mukteshwar' => ['title' => 'Delhi to Garh Mukteshwar by Force Urbania: Ganga Snan at Brajghat', 'dest' => 'Garh Mukteshwar', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Uttar Pradesh', 'dist' => '100 km', 'time' => '2 hrs', 'read' => 4, 'route' => 'delhi-to-garh-mukteshwar-urbania-on-rent.php',
        'excerpt' => 'The closest Ganga ghat to Delhi, the Kartik Purnima mela and Mukteshwar Mahadev.'],
    'delhi-to-ramdevra' => ['title' => 'Delhi to Ramdevra by Force Urbania: Baba Ramdev ji’s Samadhi and Jaisalmer', 'dest' => 'Ramdevra', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Rajasthan', 'dist' => '720 km', 'time' => '12.5 hrs', 'read' => 5, 'route' => 'delhi-to-ramdevra-urbania-on-rent.php',
        'excerpt' => 'Baba Ramdev ji’s samadhi at Runicha, the Bhadrapad mela, Pokhran and a Jaisalmer add-on.'],
    'delhi-to-paonta-sahib-himachal-pradesh' => ['title' => 'Delhi to Paonta Sahib by Force Urbania: Gurdwara on the Yamuna', 'dest' => 'Paonta Sahib', 'cat' => 'spiritual', 'tag' => 'Spiritual', 'region' => 'Himachal', 'dist' => '270 km', 'time' => '5 hrs', 'read' => 4, 'route' => 'delhi-to-paonta-sahib-himachal-pradesh-urbania-on-rent.php',
        'excerpt' => 'Gurdwara Paonta Sahib, where Guru Gobind Singh Ji lived, with Renuka Ji lake nearby.'],
    'delhi-to-anandpur-sahib' => ['title' => 'Delhi to Anandpur Sahib by Force Urbania: Khalsa’s Birthplace and Virasat-e-Khalsa', 'dest' => 'Anandpur Sahib', 'cat' => 'spiritual', 'tag' => 'Spiritual', 'region' => 'Punjab', 'dist' => '310 km', 'time' => '7 hrs', 'read' => 4, 'route' => 'delhi-to-anandpur-sahib-urbania-on-rent.php',
        'excerpt' => 'Takht Sri Kesgarh Sahib, the Virasat-e-Khalsa museum and Hola Mohalla.'],
    'delhi-to-mathura' => ['title' => 'Delhi to Mathura by Force Urbania: Krishna Janmabhoomi and Vishram Ghat', 'dest' => 'Mathura', 'cat' => 'spiritual', 'tag' => 'Braj Yatra', 'region' => 'Uttar Pradesh', 'dist' => '180 km', 'time' => '3 hrs', 'read' => 4, 'route' => 'delhi-to-mathura-urbania-on-rent.php',
        'excerpt' => 'Shri Krishna Janmabhoomi, Dwarkadhish temple, Vishram Ghat aarti and Janmashtami tips.'],
    'delhi-to-barsana' => ['title' => 'Delhi to Barsana by Force Urbania: Radha Rani Temple and Lathmar Holi', 'dest' => 'Barsana', 'cat' => 'spiritual', 'tag' => 'Braj Yatra', 'region' => 'Uttar Pradesh', 'dist' => '140 km', 'time' => '3 hrs', 'read' => 4, 'route' => 'delhi-to-barsana-urbania-on-rent.php',
        'excerpt' => 'Shri Radha Rani temple on the hill, Nandgaon, and the famous Lathmar Holi.'],
    'delhi-to-ujjain' => ['title' => 'Delhi to Ujjain by Force Urbania: Mahakal, Bhasma Aarti and Omkareshwar', 'dest' => 'Ujjain', 'cat' => 'spiritual', 'tag' => 'Pilgrimage', 'region' => 'Madhya Pradesh', 'dist' => '780 km', 'time' => '13 hrs', 'read' => 6, 'route' => 'delhi-to-ujjain-urbania-on-rent.php',
        'excerpt' => 'Mahakaleshwar jyotirlinga, the Mahakal Lok corridor, bhasma aarti booking and Omkareshwar.'],
    'delhi-to-devprayag' => ['title' => 'Delhi to Devprayag by Force Urbania: Where the Ganga Is Born', 'dest' => 'Devprayag', 'cat' => 'spiritual', 'tag' => 'Sacred Circuit', 'region' => 'Uttarakhand', 'dist' => '320 km', 'time' => '8 hrs', 'read' => 4, 'route' => 'delhi-to-devprayag-urbania-on-rent.php',
        'excerpt' => 'The sangam of the Alaknanda and Bhagirathi, Raghunath temple and a calm stop on the Char Dham road.'],
    'delhi-to-mandawa' => ['title' => 'Delhi to Mandawa by Force Urbania: Shekhawati’s Painted Havelis', 'dest' => 'Mandawa', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Rajasthan', 'dist' => '270 km', 'time' => '5.5 hrs', 'read' => 4, 'route' => 'delhi-to-mandawa-urbania-on-rent.php',
        'excerpt' => 'An open-air art gallery of painted havelis in Mandawa, Nawalgarh and Fatehpur.'],
    'delhi-to-bundi' => ['title' => 'Delhi to Bundi by Force Urbania: Stepwells, Murals and Taragarh Fort', 'dest' => 'Bundi', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Rajasthan', 'dist' => '460 km', 'time' => '9 hrs', 'read' => 5, 'route' => 'delhi-to-bundi-urbania-on-rent.php',
        'excerpt' => 'Blue-walled Bundi with the Chitrashala murals, Raniji ki Baori and a hilltop fort.'],
    'delhi-to-kota' => ['title' => 'Delhi to Kota by Force Urbania: Chambal Riverfront and Garh Palace', 'dest' => 'Kota', 'cat' => 'heritage', 'tag' => 'City', 'region' => 'Rajasthan', 'dist' => '500 km', 'time' => '8.5 hrs', 'read' => 4, 'route' => 'delhi-to-kota-urbania-on-rent.php',
        'excerpt' => 'The new Chambal Riverfront, Garh Palace, Seven Wonders Park and Garadia Mahadev.'],
    'delhi-to-bhangarh' => ['title' => 'Delhi to Bhangarh Fort by Force Urbania: History, Legends and Sariska', 'dest' => 'Bhangarh', 'cat' => 'heritage', 'tag' => 'Fort Getaway', 'region' => 'Rajasthan', 'dist' => '240 km', 'time' => '4.5 hrs', 'read' => 4, 'route' => 'delhi-to-bhangarh-urbania-on-rent.php',
        'excerpt' => 'The famous ruined fort, its legends and timings, with Sariska and Ajabgarh close by.'],
    'delhi-to-orchha' => ['title' => 'Delhi to Orchha by Force Urbania: Ram Raja Temple and Betwa Palaces', 'dest' => 'Orchha', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Madhya Pradesh', 'dist' => '440 km', 'time' => '7.5 hrs', 'read' => 5, 'route' => 'delhi-to-orchha-urbania-on-rent.php',
        'excerpt' => 'The Ram Raja temple, Jahangir Mahal, royal cenotaphs on the Betwa and Jhansi Fort.'],
    'delhi-to-gwalior' => ['title' => 'Delhi to Gwalior by Force Urbania: The Pearl Among Fortresses', 'dest' => 'Gwalior', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Madhya Pradesh', 'dist' => '330 km', 'time' => '5.5 hrs', 'read' => 4, 'route' => 'delhi-to-gwalior-urbania-on-rent.php',
        'excerpt' => 'Gwalior Fort, Jai Vilas Palace, the Saas Bahu temples and Tansen’s tomb.'],
    'delhi-to-fatehpur-sikri' => ['title' => 'Delhi to Fatehpur Sikri by Force Urbania: Akbar’s Red Sandstone City', 'dest' => 'Fatehpur Sikri', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Uttar Pradesh', 'dist' => '230 km', 'time' => '4 hrs', 'read' => 4, 'route' => 'delhi-to-fatehpur-sikri-urbania-on-rent.php',
        'excerpt' => 'Buland Darwaza, Jama Masjid, Salim Chishti’s dargah and the royal palaces, with Agra nearby.'],
    'delhi-to-bharatpur' => ['title' => 'Delhi to Bharatpur by Force Urbania: Keoladeo Bird Sanctuary', 'dest' => 'Bharatpur', 'cat' => 'heritage', 'tag' => 'Wildlife', 'region' => 'Rajasthan', 'dist' => '190 km', 'time' => '4 hrs', 'read' => 4, 'route' => 'delhi-to-bharatpur-urbania-on-rent.php',
        'excerpt' => 'Keoladeo National Park’s winter birds, cycle-rickshaw rides and Lohagarh Fort.'],
    'delhi-to-deeg' => ['title' => 'Delhi to Deeg by Force Urbania: The Water Palaces of the Jat Kings', 'dest' => 'Deeg', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Rajasthan', 'dist' => '150 km', 'time' => '4 hrs', 'read' => 4, 'route' => 'delhi-to-deeg-urbania-on-rent.php',
        'excerpt' => 'Deeg’s palaces, Mughal-style gardens and the rare fountain festival, near Govardhan.'],
    'delhi-to-alwar' => ['title' => 'Delhi to Alwar by Force Urbania: Bala Qila, Siliserh Lake and City Palace', 'dest' => 'Alwar', 'cat' => 'heritage', 'tag' => 'Fort Getaway', 'region' => 'Rajasthan', 'dist' => '164 km', 'time' => '3.5 hrs', 'read' => 4, 'route' => 'delhi-to-alwar-urbania-on-rent.php',
        'excerpt' => 'Bala Qila, the City Palace museum, Moosi Rani ki Chhatri and Siliserh Lake.'],
    'delhi-to-wagah-border' => ['title' => 'Delhi to Wagah Border by Force Urbania: The Beating Retreat Ceremony', 'dest' => 'Wagah Border', 'cat' => 'heritage', 'tag' => 'City', 'region' => 'Punjab & Haryana', 'dist' => '480 km', 'time' => '8.5 hrs', 'read' => 4, 'route' => 'delhi-to-wagah-border-urbania-on-rent.php',
        'excerpt' => 'The Attari–Wagah retreat ceremony, timings and entry tips, with the Golden Temple 30 km away.'],
    'delhi-to-ranakpur' => ['title' => 'Delhi to Ranakpur by Force Urbania: The Temple of 1,444 Pillars', 'dest' => 'Ranakpur', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Rajasthan', 'dist' => '700 km', 'time' => '11.5 hrs', 'read' => 5, 'route' => 'delhi-to-ranakpur-urbania-on-rent.php',
        'excerpt' => 'Ranakpur’s marble Jain temple, the Sun temple and Kumbhalgarh 50 km away.'],
    'delhi-to-osian' => ['title' => 'Delhi to Osian by Force Urbania: Desert Temples and Sand Dunes', 'dest' => 'Osian', 'cat' => 'heritage', 'tag' => 'Desert', 'region' => 'Rajasthan', 'dist' => '640 km', 'time' => '10.5 hrs', 'read' => 4, 'route' => 'delhi-to-osian-urbania-on-rent.php',
        'excerpt' => 'Old Sachiya Mata and Jain temples, sand dunes and desert camps near Jodhpur.'],
    'delhi-to-kangra' => ['title' => 'Delhi to Kangra by Force Urbania: Kangra Fort, Masroor Temples and the Toy Train', 'dest' => 'Kangra', 'cat' => 'heritage', 'tag' => 'Heritage', 'region' => 'Himachal', 'dist' => '470 km', 'time' => '10.5 hrs', 'read' => 5, 'route' => 'delhi-to-kangra-urbania-on-rent.php',
        'excerpt' => 'One of India’s oldest forts, the Masroor rock-cut temples, Brajeshwari Devi and the Kangra valley railway.'],
];

$blog_landmark_alts = [
    'delhi-to-jaipur'    => 'Hawa Mahal Palace of Winds in Jaipur, Rajasthan',
    'delhi-to-agra'      => 'Taj Mahal marble monument in Agra, Uttar Pradesh',
    'delhi-to-manali'    => 'Snow-covered mountain peaks in Manali, Himachal Pradesh',
    'delhi-to-shimla'    => 'Mall Road and Ridge hill station vista in Shimla, Himachal Pradesh',
    'delhi-to-rishikesh' => 'Laxman Jhula suspension bridge over river Ganga in Rishikesh, Uttarakhand',
    'delhi-to-haridwar'  => 'Ganga river ghats at Har Ki Pauri in Haridwar, Uttarakhand',
    'delhi-to-amritsar'  => 'Golden Temple sanctum and holy sarovar in Amritsar, Punjab',
    'delhi-to-udaipur'   => 'City Palace and Lake Pichola in Udaipur, Rajasthan',
    'delhi-to-nainital'  => 'Naini Lake and surrounding green hills in Nainital, Uttarakhand',
    'delhi-to-mussoorie' => 'Kempty Falls and scenic mountain valley in Mussoorie, Uttarakhand',
    'delhi-to-varanasi'  => 'Ganga Aarti evening prayer ritual at Dashashwamedh Ghat in Varanasi, Uttar Pradesh',
    'delhi-to-chardham'  => 'Ancient Kedarnath Temple against Himalayan snow peaks in Uttarakhand',
    'delhi-to-khatu-shyam' => 'Shri Khatu Shyam Ji temple sanctum in Sikar, Rajasthan',
    'delhi-to-vrindavan' => 'Prem Mandir white marble temple in Vrindavan, Uttar Pradesh',
    'delhi-to-ayodhya' => 'Shri Ram Janmabhoomi Mandir in Ayodhya, Uttar Pradesh',
    'delhi-to-jim-corbett' => 'Wild elephants in the grasslands of Dhikala, Jim Corbett National Park',
    'delhi-to-dharamshala' => 'View over McLeod Ganj and the Kangra valley, Dharamshala, Himachal Pradesh',
    'delhi-to-jaisalmer' => 'Jaisalmer Fort, the golden sandstone fort of Jaisalmer, Rajasthan',
    'delhi-to-ranthambore' => 'Bengal tiger in Ranthambore National Park, Rajasthan',
    'delhi-to-kasol' => 'Parvati valley near Kasol, Kullu district, Himachal Pradesh',
    'delhi-to-lansdowne' => 'Hills and winding road around Lansdowne in the monsoon, Uttarakhand',
    'delhi-to-vaishno-devi' => 'Shri Mata Vaishno Devi shrine in the Trikuta hills above Katra, Jammu & Kashmir',
    'delhi-to-pushkar' => 'Ghats on Pushkar Lake at sunset, Pushkar, Rajasthan',
    'delhi-to-dalhousie' => 'Pine-covered hills and town of Dalhousie, Himachal Pradesh',
    'delhi-to-auli' => 'Snow slopes of Auli with Himalayan peaks, Uttarakhand',
    'delhi-to-chopta' => 'Tungnath temple above Chopta, Uttarakhand',
    'delhi-to-prayagraj' => 'Boats at the Triveni Sangam, the meeting of the Ganga and Yamuna in Prayagraj',
    'delhi-to-lucknow' => 'Rumi Darwaza, the grand Nawabi gateway of Lucknow, Uttar Pradesh',
    'delhi-to-mount-abu' => 'Marble carvings of the Dilwara Jain temples, Mount Abu, Rajasthan',
    'delhi-to-neemrana' => 'View over the Aravalli plains from Neemrana, Rajasthan',
    'delhi-to-bir-billing' => 'Green Kangra valley around Bir seen from above, Himachal Pradesh',
    'delhi-to-jodhpur' => 'Mehrangarh Fort rising above the blue houses of Jodhpur, Rajasthan',
    'delhi-to-bikaner' => 'Junagarh Fort in Bikaner, Rajasthan',
    'delhi-to-chittorgarh' => 'Vijay Stambh (Tower of Victory) inside Chittorgarh Fort, Rajasthan',
    'delhi-to-kumbhalgarh' => 'Walls of Kumbhalgarh Fort winding over the Aravalli hills',
    'delhi-to-sariska' => 'Forest landscape of Sariska Tiger Reserve, Alwar, Rajasthan',
    'delhi-to-khajuraho' => 'Kandariya Mahadeva temple in Khajuraho, Madhya Pradesh',
    'delhi-to-mehandipur-balaji' => 'Shri Mehandipur Balaji temple, Dausa, Rajasthan',
    'delhi-to-chintpurni' => 'Chintpurni temple in Una district, Himachal Pradesh',
    'delhi-to-kurukshetra' => 'Brahma Sarovar tank in Kurukshetra, Haryana',
    'delhi-to-chandigarh' => 'Open-air courtyard inside Nek Chand’s Rock Garden, Chandigarh',
    'delhi-to-kasauli' => 'Pine-covered hills around Kasauli, Himachal Pradesh',
    'delhi-to-palampur' => 'Tea gardens of Palampur with the Dhauladhar range behind',
    'delhi-to-kausani' => 'Sunset behind the Himalayan peaks seen from Kausani, Uttarakhand',
    'delhi-to-ranikhet' => 'Kumaon Regiment parade at the Ranikhet cantonment, Uttarakhand',
    'delhi-to-binsar' => 'Forest and Himalayan view at Binsar Wildlife Sanctuary, Uttarakhand',
    'delhi-to-mukteshwar' => 'Mukteshwar temple and hills, Uttarakhand',
    'delhi-to-bhimtal' => 'Bhimtal lake with an island, Uttarakhand',
    'delhi-to-dhanaulti' => 'Deodar forest at Dhanaulti, Uttarakhand',
    'delhi-to-kanatal' => 'Hills and forests near Kanatal, Uttarakhand',
    'delhi-to-almora' => 'Almora town spread along a Kumaon ridge, Uttarakhand',
    'delhi-to-munsiyari' => 'Valley and mountains near Munsiyari, Uttarakhand',
    'delhi-to-chakrata' => 'Tiger Falls near Chakrata, Uttarakhand',
    'delhi-to-narkanda' => 'Snowy hills around Narkanda, Himachal Pradesh',
    'delhi-to-kufri' => 'Ponies on the open slopes of Mahasu Peak at Kufri, Himachal Pradesh',
    'delhi-to-chail' => 'Forested hills around Chail, Himachal Pradesh',
    'delhi-to-tirthan-valley' => 'Forest and river in the Great Himalayan National Park, Himachal Pradesh',
    'delhi-to-spiti-valley' => 'Spiti river near Kaza, Himachal Pradesh',
    'delhi-to-kalpa' => 'Kinner Kailash range above Kalpa, Himachal Pradesh',
    'delhi-to-barog' => 'Barog railway station on the Kalka–Shimla line',
    'delhi-to-patnitop' => 'Hills and forest at Patnitop, Jammu and Kashmir',
    'delhi-to-pahalgam' => 'Lidder river near Pahalgam, Kashmir',
    'delhi-to-tehri-garhwal' => 'Tehri Lake surrounded by hills, Uttarakhand',
    'delhi-to-kullu' => 'Kullu valley with the Beas river, Himachal Pradesh',
    'delhi-to-morni-hills' => 'Lake and hills at Morni, Haryana',
    'delhi-to-naldehra' => 'Naldehra golf course among deodar trees near Shimla',
    'delhi-to-chamba-hp' => 'Chamba town on the Ravi river, Himachal Pradesh',
    'delhi-to-hemkunt-sahib' => 'Gurdwara Hemkunt Sahib beside its glacial lake, Uttarakhand',
    'delhi-to-gangotri' => 'Bhagirathi (Ganga) river at Gangotri, Uttarakhand',
    'delhi-to-yamunotri' => 'Yamunotri temple in the Garhwal Himalaya',
    'delhi-to-kedarnath' => 'Kedarnath temple with snow peaks behind',
    'delhi-to-badrinath' => 'Badrinath temple in the Garhwal Himalaya',
    'delhi-to-naina-devi' => 'Hilltop of Shri Naina Devi in Bilaspur district, Himachal Pradesh',
    'delhi-to-salasar' => 'Salasar Balaji temple, Churu, Rajasthan',
    'delhi-to-nathdwara' => 'Statue of Belief, the giant Shiva statue at Nathdwara',
    'delhi-to-govardhan' => 'Govardhan hill in Braj, Uttar Pradesh',
    'delhi-to-chitrakoot' => 'Ramghat on the Mandakini river, Chitrakoot',
    'delhi-to-naimisaradya' => 'Old painting of sages in the Naimisharanya forest',
    'delhi-to-garh-mukteshwar' => 'Ganga at Garhmukteshwar, Uttar Pradesh',
    'delhi-to-ramdevra' => 'Baba Ramdev temple at Ramdevra, Rajasthan',
    'delhi-to-paonta-sahib-himachal-pradesh' => 'Paonta Sahib town on the Yamuna, Himachal Pradesh',
    'delhi-to-anandpur-sahib' => 'Takht Sri Kesgarh Sahib at Anandpur Sahib, Punjab',
    'delhi-to-mathura' => 'Ghats on the Yamuna in Mathura',
    'delhi-to-barsana' => 'Shri Radha Rani temple on Bhanugarh hill, Barsana',
    'delhi-to-ujjain' => 'Mahakaleshwar temple in Ujjain',
    'delhi-to-devprayag' => 'Confluence of the Alaknanda and Bhagirathi at Devprayag',
    'delhi-to-mandawa' => 'Painted walls of a haveli in Mandawa, Rajasthan',
    'delhi-to-bundi' => 'Garh Palace and Taragarh Fort above Bundi',
    'delhi-to-kota' => 'Jag Mandir on Kishore Sagar lake, Kota',
    'delhi-to-bhangarh' => 'Ruins of Bhangarh Fort, Rajasthan',
    'delhi-to-orchha' => 'Chaturbhuj Temple, Orchha, Madhya Pradesh',
    'delhi-to-gwalior' => 'Man Singh Palace at Gwalior Fort, Madhya Pradesh',
    'delhi-to-fatehpur-sikri' => 'Buland Darwaza at Fatehpur Sikri',
    'delhi-to-bharatpur' => 'Asian green bee-eaters in Keoladeo National Park, Bharatpur',
    'delhi-to-deeg' => 'Deeg Palace and its gardens, Rajasthan',
    'delhi-to-alwar' => 'Alwar city with the Aravalli hills, Rajasthan',
    'delhi-to-wagah-border' => 'Beating Retreat ceremony at the Attari–Wagah border',
    'delhi-to-ranakpur' => 'Marble Jain temple at Ranakpur, Rajasthan',
    'delhi-to-osian' => 'Old carved temples at Osian, Rajasthan',
    'delhi-to-kangra' => 'Kangra Fort above the river valley, Himachal Pradesh',
];

foreach ($blogs as $slug => &$b) {
    $b['slug'] = $slug;
    $b['url']  = 'blog-' . $slug . '.php';
    $b['img']  = 'images/blog_' . str_replace('delhi-to-', 'delhi_', $slug) . '.jpg';
    $b['alt']  = ($blog_landmark_alts[$slug] ?? ('Scenic landscape in ' . $b['dest'])) . ' – Delhi to ' . $b['dest'] . ' Urbania on rent for family & group tours';
}
unset($b);

// Normal vs Luxury Maharaja fleet groups. Prices always come from $fleet above.
$fleet_types = [
    'luxury' => ['label' => 'Luxury Maharaja Urbania', 'url' => 'force-urbania-luxury-maharaja-on-rent-delhi.php'],
    'normal' => ['label' => 'Normal Urbania', 'url' => 'force-urbania-normal-on-rent-delhi.php'],
];

function fleet_by_type($type) {
    global $fleet;
    return array_values(array_filter($fleet, function ($v) use ($type) { return $v['type'] === $type; }));
}

function fleet_min_price(array $vehicles) {
    return min(array_column($vehicles, 'price'));
}

// Delhi NCR pickup areas shown on the homepage and landing pages.
$ncr_areas = [
    'Delhi'     => ['url' => null, 'areas' => 'Rohini, Pitampura, Dwarka, Janakpuri, Lajpat Nagar, Connaught Place, Karol Bagh, Saket, Vasant Kunj, Mayur Vihar, Preet Vihar, IGI Airport'],
    'Gurgaon'   => ['url' => 'urbania-on-rent-gurgaon.php', 'areas' => 'Cyber City, Golf Course Road, Sohna Road, MG Road, DLF Phases 1–5, Udyog Vihar, Manesar'],
    'Noida'     => ['url' => 'urbania-on-rent-noida.php', 'areas' => 'Sector 18, Sector 62, Film City, Noida Extension, Greater Noida, Pari Chowk'],
    'Ghaziabad' => ['url' => null, 'areas' => 'Vaishali, Indirapuram, Kaushambi, Raj Nagar Extension, Crossings Republik'],
    'Faridabad' => ['url' => null, 'areas' => 'NIT, Sector 15, Ballabgarh, Surajkund, Greater Faridabad'],
];

// Vehicle + offer schema for a set of fleet entries.
function fleet_offer_schema(array $vehicles, $name) {
    global $site_url;
    $prices = array_column($vehicles, 'price');
    return '<script type="application/ld+json">' . json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $name,
        'serviceType' => 'Force Urbania rental with driver',
        'provider' => ['@id' => $site_url],
        'areaServed' => array_map(function ($c) { return ['@type' => 'City', 'name' => $c]; }, ['Delhi', 'Gurgaon', 'Noida', 'Greater Noida', 'Ghaziabad', 'Faridabad']),
        'offers' => [
            '@type' => 'AggregateOffer',
            'priceCurrency' => 'INR',
            'lowPrice' => min($prices),
            'highPrice' => max($prices),
            'offerCount' => count($vehicles),
            'offers' => array_map(function ($v) use ($site_url) {
                return [
                    '@type' => 'Offer',
                    'url' => $site_url . '/' . $v['url'],
                    'priceSpecification' => ['@type' => 'UnitPriceSpecification', 'price' => $v['price'], 'priceCurrency' => 'INR', 'unitText' => 'km'],
                    'itemOffered' => [
                        '@type' => 'Vehicle',
                        'name' => $v['name'],
                        'brand' => ['@type' => 'Brand', 'name' => 'Force Motors'],
                        'model' => 'Force Urbania',
                        'seatingCapacity' => $v['seats'],
                        'image' => $site_url . '/' . $v['img'],
                    ],
                ];
            }, $vehicles),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}

// Breadcrumb trail + BreadcrumbList schema. $items = [['Label', 'url.php'], ..., ['Current page', null]]
function render_crumbs(array $items) {
    global $site_url;
    $all = array_merge([['Home', 'index.php']], $items);
    echo '<nav class="pg-crumbs" aria-label="Breadcrumb">';
    foreach ($all as $i => $item) {
        if ($i > 0) echo '<i class="fas fa-chevron-right"></i>';
        echo $item[1] ? '<a href="' . $item[1] . '">' . htmlspecialchars($item[0]) . '</a>' : '<span>' . htmlspecialchars($item[0]) . '</span>';
    }
    echo '</nav>';
    $list = [];
    foreach ($all as $i => $item) {
        $url = $item[1] ?: basename($_SERVER['PHP_SELF']);
        $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0], 'item' => $site_url . '/' . ($url === 'index.php' ? '' : $url)];
    }
    echo '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}

function faq_schema(array $faqs) {
    return '<script type="application/ld+json">' . json_encode([
        '@context' => 'https://schema.org', '@type' => 'FAQPage',
        'mainEntity' => array_map(function ($f) {
            return ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]];
        }, $faqs),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}
