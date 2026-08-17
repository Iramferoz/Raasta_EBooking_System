<?php
/**
 * data.php — Central content store for Raasta e-ticketing platform
 * Covers: Cinema, Events, Attractions, Tours
 */

$site = [
    'name'    => 'Raasta',
    'tagline' => 'Pakistan',
];

$nav_links = [
    ['label' => 'Buses',       'href' => 'tours.php'],
    ['label' => 'flights',       'href' => 'flights.php'],
    ['label' => 'cars',       'href' => 'cars.php'],
    ['label' => 'Events',       'href' => 'events.php'],
    ['label' => 'Attractions',  'href' => 'attractions.php'],
    ['label' => 'Tours',        'href' => 'tours.php'],
    ['label' => 'Why Raasta',   'href' => 'index.php#why'],
    ['label' => 'Partner',      'href' => 'partner.php', 'class' => 'partner-link'],
];

$stats = [
    ['value' => '38+',  'label' => 'Cities connected'],
    ['value' => '120',  'label' => 'Verified cinemas'],
    ['value' => '4.8★', 'label' => 'Average rating'],
];

/* =========================================================
   CINEMA DATA
   ========================================================= */
$spotlights = [
    [
        'city'  => 'Karachi & Lahore',
        'title' => 'The multiplex circuit',
        'desc'  => 'Every screen at Nueplex, Cinepax and Super Cinema, mapped seat by seat.',
        'img'   => 'https://images.unsplash.com/photo-1489599162946-4dc5f36e1024?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'city'  => 'Islamabad',
        'title' => 'The capital screens',
        'desc'  => 'Centaurus, Giga Mall and Safa Gold — first shows and midnight premieres.',
        'img'   => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'city'  => 'Rest of Pakistan',
        'title' => 'Beyond the big cities',
        'desc'  => 'Faisalabad, Multan and Peshawar — the local halls the big apps skip.',
        'img'   => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?q=80&w=800&auto=format&fit=crop',
    ],
];

$showtimes = [
    ['movie' => 'Sultan of Sialkot', 'tag' => 'Action',    'cinema' => 'Nueplex · Karachi',        'time' => 'Today · 07:45 PM', 'format' => '2D · Urdu',   'price' => 'Rs 850'],
    ['movie' => 'Barsaat ke Baad',   'tag' => 'Drama',     'cinema' => 'Cinepax · Lahore',          'time' => 'Today · 06:15 PM', 'format' => '2D · Urdu',   'price' => 'Rs 700'],
    ['movie' => 'Zero Gravity',      'tag' => 'Sci-Fi',    'cinema' => 'Centaurus · Islamabad',     'time' => 'Today · 09:30 PM', 'format' => 'IMAX 3D',     'price' => 'Rs 1,600'],
    ['movie' => 'Chai Wali',         'tag' => 'Comedy',    'cinema' => 'Super Cinema · Multan',     'time' => 'Tomorrow · 05:00 PM', 'format' => '2D · Urdu', 'price' => 'Rs 550'],
    ['movie' => 'Wildling',          'tag' => 'Animation', 'cinema' => 'Giga Mall · Islamabad',     'time' => 'Tomorrow · 12:30 PM', 'format' => '2D · Dubbed','price' => 'Rs 600'],
    ['movie' => 'The Long Wait',     'tag' => 'Thriller',  'cinema' => 'Ocean Mall · Karachi',      'time' => 'Tomorrow · 10:00 PM', 'format' => '4DX',        'price' => 'Rs 1,900'],
];

$features = [
    ['icon' => 'check',  'title' => 'Verified cinemas only',     'desc' => 'Every hall on Raasta is license-checked and seat-mapped before it lists a single ticket.'],
    ['icon' => 'shield', 'title' => 'Real seats, real time',      'desc' => 'Live seat maps pulled straight from the box office — no double-booked chairs, ever.'],
    ['icon' => 'tag',    'title' => 'Lowest fare, shown upfront', 'desc' => 'No convenience-fee surprise at checkout. The price you see is the price you pay.'],
    ['icon' => 'signal', 'title' => 'Works on 3G, no app needed','desc' => 'Book from any browser on any network — the app is there if you want it, not if you need it.'],
];

$steps = [
    ['no' => '01', 'title' => 'Pick your movie & show', 'desc' => 'Search by city, movie or cinema — we compare every showtime running that day.'],
    ['no' => '02', 'title' => 'Choose your seat',        'desc' => 'A live seat map, no phone calls to the counter, no guessing where you\'ll end up.'],
    ['no' => '03', 'title' => 'Pay & get in',            'desc' => 'Pay by card, JazzCash or Easypaisa and get your e-ticket instantly on WhatsApp.'],
];

$faqs = [
    ['q' => 'Do I need to print my ticket, or is a mobile e-ticket enough?',  'a' => 'A mobile e-ticket is enough. Show the SMS or WhatsApp confirmation with your CNIC at the counter.'],
    ['q' => 'Can I choose my own seats?',                                       'a' => 'Yes. Every showtime opens a live seat map so you can pick exactly where you sit before you pay.'],
    ['q' => 'Can I book tickets for someone else?',                             'a' => 'Absolutely — enter their name at checkout and the e-ticket field can be filled in for whoever is attending.'],
    ['q' => 'What happens if a show is cancelled or rescheduled?',              'a' => 'You will get an SMS and WhatsApp alert immediately, with options to rebook or request a refund.'],
    ['q' => 'Which payment methods does Raasta accept?',                        'a' => 'JazzCash, Easypaisa, and all major credit and debit cards.'],
    ['q' => 'How do I cancel or change my booking?',                            'a' => 'Open My Bookings, select the ticket, and choose cancel or change — most cinemas allow changes up to 2 hours before.'],
];

/* =========================================================
   EVENTS DATA
   ========================================================= */
$event_categories = ['All', 'Concerts', 'Theatre', 'Sports', 'Festivals', 'Comedy', 'Conferences'];

$events = [
    [
        'title'    => 'Coke Studio Live — Season Finale',
        'cat'      => 'Concerts',
        'venue'    => 'Nishtar Park · Karachi',
        'date'     => 'Sat 23 Aug 2026',
        'time'     => '7:00 PM',
        'price'    => 'Rs 2,500',
        'img'      => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?q=80&w=800&auto=format&fit=crop',
        'tag'      => 'Selling fast',
        'tag_type' => 'hot',
        'desc'     => 'An open-air season finale with Pakistan\'s biggest artists under one sky.',
    ],
    [
        'title'    => 'Lahore Literary Festival 2026',
        'cat'      => 'Festivals',
        'venue'    => 'Alhamra Arts Council · Lahore',
        'date'     => 'Fri–Sun 29–31 Aug 2026',
        'time'     => '10:00 AM',
        'price'    => 'Rs 500',
        'img'      => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=800&auto=format&fit=crop',
        'tag'      => 'Weekend pass',
        'tag_type' => 'info',
        'desc'     => 'Three days of readings, panels and conversations with South Asia\'s finest authors.',
    ],
    [
        'title'    => 'Pakistan Super League — Semi-Final',
        'cat'      => 'Sports',
        'venue'    => 'Gaddafi Stadium · Lahore',
        'date'     => 'Wed 3 Sep 2026',
        'time'     => '6:30 PM',
        'price'    => 'Rs 1,200',
        'img'      => 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?q=80&w=800&auto=format&fit=crop',
        'tag'      => 'Limited seats',
        'tag_type' => 'hot',
        'desc'     => 'The top two sides battle it out for a place in the PSL Final.',
    ],
    [
        'title'    => 'Ali Sethi — Raunaq Tour',
        'cat'      => 'Concerts',
        'venue'    => 'F9 Park Amphitheatre · Islamabad',
        'date'     => 'Sat 6 Sep 2026',
        'time'     => '8:00 PM',
        'price'    => 'Rs 3,000',
        'img'      => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?q=80&w=800&auto=format&fit=crop',
        'tag'      => 'New show',
        'tag_type' => 'info',
        'desc'     => 'An intimate evening of ghazals and original compositions under the open sky.',
    ],
    [
        'title'    => 'Karachi Comedy Night',
        'cat'      => 'Comedy',
        'venue'    => 'Arts Council · Karachi',
        'date'     => 'Fri 12 Sep 2026',
        'time'     => '9:00 PM',
        'price'    => 'Rs 1,500',
        'img'      => 'https://images.unsplash.com/photo-1527224857830-43a7acc85260?q=80&w=800&auto=format&fit=crop',
        'tag'      => 'Adults only',
        'tag_type' => 'info',
        'desc'     => 'Stand-up comedy from Pakistan\'s best performers — English & Urdu sets.',
    ],
    [
        'title'    => 'Pakistan Fashion Week',
        'cat'      => 'Festivals',
        'venue'    => 'PC Hotel · Lahore',
        'date'     => 'Thu–Sat 18–20 Sep 2026',
        'time'     => '5:00 PM',
        'price'    => 'Rs 4,000',
        'img'      => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=800&auto=format&fit=crop',
        'tag'      => 'VIP available',
        'tag_type' => 'vip',
        'desc'     => 'Three nights of runway shows from Pakistan\'s top designers.',
    ],
];

/* =========================================================
   ATTRACTIONS DATA
   ========================================================= */
$attraction_categories = ['All', 'Museums', 'Parks', 'Historical', 'Theme Parks', 'Zoos', 'Galleries'];

$attractions = [
    [
        'title'    => 'Lahore Fort & Shahi Qila',
        'cat'      => 'Historical',
        'location' => 'The Walled City · Lahore',
        'hours'    => 'Open 9 AM – 5 PM',
        'price'    => 'Rs 100',
        'img'      => 'https://images.unsplash.com/photo-1545152090-7b5d7de4e5ea?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.9',
        'reviews'  => '12,400',
        'desc'     => 'A UNESCO World Heritage site housing 13 palaces, including the legendary Sheesh Mahal.',
        'badge'    => 'UNESCO Heritage',
    ],
    [
        'title'    => 'Badshahi Mosque',
        'cat'      => 'Historical',
        'location' => 'Old Lahore · Lahore',
        'hours'    => 'Open all day',
        'price'    => 'Free',
        'img'      => 'https://images.unsplash.com/photo-1597074866923-dc0589150358?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.9',
        'reviews'  => '18,200',
        'desc'     => 'One of the world\'s largest mosques — its pink sandstone courtyard holds 100,000 worshippers.',
        'badge'    => 'Iconic',
    ],
    [
        'title'    => 'Pakistan Monument Museum',
        'cat'      => 'Museums',
        'location' => 'Shakarparian · Islamabad',
        'hours'    => 'Tue–Sun 9 AM – 6 PM',
        'price'    => 'Rs 50',
        'img'      => 'https://images.unsplash.com/photo-1600270849279-f9dfd58abfed?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.7',
        'reviews'  => '5,800',
        'desc'     => 'An interactive journey through Pakistan\'s history from the Indus Valley to modern day.',
        'badge'    => 'Family pick',
    ],
    [
        'title'    => 'Monal Restaurant & Viewpoint',
        'cat'      => 'Parks',
        'location' => 'Margalla Hills · Islamabad',
        'hours'    => 'Open 12 PM – 12 AM',
        'price'    => 'Rs 500 min.',
        'img'      => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.6',
        'reviews'  => '9,200',
        'desc'     => 'Perched at 1800 m, this hilltop restaurant offers the most dramatic view of the capital.',
        'badge'    => 'Top-rated',
    ],
    [
        'title'    => 'Karachi Safari Park',
        'cat'      => 'Zoos',
        'location' => 'University Road · Karachi',
        'hours'    => 'Daily 9 AM – 5 PM',
        'price'    => 'Rs 150',
        'img'      => 'https://images.unsplash.com/photo-1534567110353-a3c47c8c9abd?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.3',
        'reviews'  => '7,100',
        'desc'     => 'A 480-acre safari park with lions, giraffes, and a dedicated children\'s petting zone.',
        'badge'    => 'Kids love it',
    ],
    [
        'title'    => 'Mohatta Palace Museum',
        'cat'      => 'Museums',
        'location' => 'Clifton · Karachi',
        'hours'    => 'Thu–Tue 10 AM – 5 PM',
        'price'    => 'Rs 200',
        'img'      => 'https://images.unsplash.com/photo-1580137189272-c9379f8864fd?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.8',
        'reviews'  => '4,600',
        'desc'     => 'A Mughal-Rajput palace turned art museum with rotating exhibitions and a stunning garden.',
        'badge'    => 'Art & culture',
    ],
];

/* =========================================================
   TOURS DATA
   ========================================================= */
$tour_categories = ['All', 'Adventure', 'Cultural', 'Family', 'Luxury', 'Trekking', 'Spiritual'];

$tours = [
    [
        'title'    => 'Hunza Valley — 5 Days Discovery',
        'cat'      => 'Adventure',
        'duration' => '5 Days / 4 Nights',
        'starts'   => 'Islamabad',
        'size'     => 'Max 12 people',
        'price'    => 'Rs 45,000',
        'per'      => 'per person',
        'img'      => 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.9',
        'badge'    => 'Best seller',
        'includes' => ['Hotel stay', 'Transport', 'Guide', 'Meals'],
        'desc'     => 'Karimabad, Eagle\'s Nest, Rakaposhi viewpoint and Attabad Lake — the classic northern route done right.',
    ],
    [
        'title'    => 'Lahore Food & Heritage Trail',
        'cat'      => 'Cultural',
        'duration' => '2 Days / 1 Night',
        'starts'   => 'Lahore',
        'size'     => 'Max 20 people',
        'price'    => 'Rs 12,000',
        'per'      => 'per person',
        'img'      => 'https://images.unsplash.com/photo-1596178065887-1198b6148b2b?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.8',
        'badge'    => 'Top rated',
        'includes' => ['Hotel stay', 'Food tour', 'Guide', 'Museum tickets'],
        'desc'     => 'Fort, Badshahi Mosque, Food Street and Androon Lahore — the essential 48-hour Lahore experience.',
    ],
    [
        'title'    => 'Fairy Meadows & Nanga Parbat Base',
        'cat'      => 'Trekking',
        'duration' => '4 Days / 3 Nights',
        'starts'   => 'Islamabad',
        'size'     => 'Max 8 people',
        'price'    => 'Rs 38,000',
        'per'      => 'per person',
        'img'      => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.9',
        'badge'    => 'Adventure',
        'includes' => ['Camping', 'Transport', 'Certified guide', 'Meals'],
        'desc'     => 'Trek to one of the most beautiful alpine meadows in the world, with the 9th-highest peak as your backdrop.',
    ],
    [
        'title'    => 'Swat Valley Family Getaway',
        'cat'      => 'Family',
        'duration' => '3 Days / 2 Nights',
        'starts'   => 'Islamabad',
        'size'     => 'Max 16 people',
        'price'    => 'Rs 22,000',
        'per'      => 'per person',
        'img'      => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.7',
        'badge'    => 'Family pick',
        'includes' => ['Hotel stay', 'Transport', 'Guide', 'Breakfast'],
        'desc'     => 'Mingora bazaar, Malam Jabba ski resort (summer hike), and the Swat Museum — great for kids and adults alike.',
    ],
    [
        'title'    => 'Karachi City & Coastal Tour',
        'cat'      => 'Cultural',
        'duration' => '1 Day',
        'starts'   => 'Karachi',
        'size'     => 'Max 25 people',
        'price'    => 'Rs 4,500',
        'per'      => 'per person',
        'img'      => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.6',
        'badge'    => 'Day trip',
        'includes' => ['Transport', 'Guide', 'Lunch', 'Clifton Beach'],
        'desc'     => 'Mohatta Palace, Clifton Beach, Empress Market and Burns Road food street in one packed day.',
    ],
    [
        'title'    => 'Lahore to Wagah Border — Sunset Parade',
        'cat'      => 'Cultural',
        'duration' => '1 Day',
        'starts'   => 'Lahore',
        'size'     => 'Max 30 people',
        'price'    => 'Rs 3,500',
        'per'      => 'per person',
        'img'      => 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?q=80&w=800&auto=format&fit=crop',
        'rating'   => '4.8',
        'badge'    => 'Must-do',
        'includes' => ['Return transport', 'Guide', 'VIP seats', 'Tea'],
        'desc'     => 'Witness the electrifying Beating Retreat Ceremony at the Pakistan-India border — an unmissable spectacle.',
    ],
];
