<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

// Get and sanitize search query
$input = json_decode(file_get_contents('php://input'), true);
$query = trim($input['query'] ?? $_POST['query'] ?? '');

if (empty($query)) {
    http_response_code(400);
    echo json_encode(['error' => 'Query is required']);
    exit;
}

// Fetch Gemini API Key
$api_key = get_setting('gemini_api_key', '');

if (empty($api_key)) {
    // Return setup required status
    echo json_encode([
        'response' => 'Hello! I am your AI Travel Assistant. I am ready to help, but my Gemini API Key has not been configured in the admin panel yet. Please ask the site administrator to set up the Gemini API Key under Site Settings -> Integrations.',
        'setup_required' => true
    ]);
    exit;
}

// Gather Dynamic Context from DB
$db = get_db();
$blog_posts = [];
$events_list = [];

try {
    $blog_rows = $db->query("SELECT title, category, excerpt, published_at FROM blog_posts WHERE is_published=1 ORDER BY published_at DESC LIMIT 5")->fetchAll();
    foreach ($blog_rows as $post) {
        $blog_posts[] = "- [{$post['category']}] {$post['title']}: {$post['excerpt']} (Published: " . date('M j, Y', strtotime($post['published_at'])) . ")";
    }
} catch (Exception $e) {
    $blog_posts[] = "Error loading blog posts.";
}

try {
    $event_rows = $db->query("SELECT title, description, location, event_date FROM events WHERE is_published=1 AND event_date >= NOW() ORDER BY event_date ASC LIMIT 5")->fetchAll();
    foreach ($event_rows as $ev) {
        $events_list[] = "- {$ev['title']} at {$ev['location']} on " . date('M j, Y g:i A', strtotime($ev['event_date'])) . ": {$ev['description']}";
    }
} catch (Exception $e) {
    $events_list[] = "Error loading events.";
}

// Static/Rich Context for BNS Services
$site_context = "
ABOUT BNS CONSULTANCY:
BNS Consultancy is Ghana's premier travel, visa assistance, and immigration consultancy firm based in Takoradi, Ghana. It serves clients looking to travel, study, work, or import goods from international destinations like the UK, Dubai, and China.

CONTACT INFORMATION:
- Address: Anaji Queen of Peace Inside, Nhyira Hotel, B0219 Clavier St, WS-443-6548, Takoradi, Ghana.
- Ghana Phone: +233 244 135 696 (Ghana Office)
- UK Phone: +44 743 522 1725 (UK Representative)
- WhatsApp Number: +233 246 718 658 or 233543166474
- Contact Email: info@bnsconsultancy.com

SERVICES & CORE OFFERINGS:
1. Visa Assistance: Expert support for tourist, business, student, and transit visa applications. high success rate, guided document preparation, and interview training. (Page: /visa.php)
2. Airport Pickup: Reliable airport pickup services in Accra (Kotoka International Airport) and Takoradi (Takoradi Airport) 24/7. (Page: /airport-pickup.php)
3. Car Rentals: Well-maintained vehicles (Chevrolet Cruze, Honda CRV, Chevrolet Equinox, Hyundai Accent) for any duration. Requires valid driver's license, ID, and guarantor. (Page: /car-rentals.php)
4. Hotel Reservations: Booking services from budget to luxury hotels, boutique options, or groups. (Page: /hotel-reservation.php)
5. Tourism Packages: Curated tourism packages to explore Ghana's top destinations (Cape Coast Castle, Kakum National Park, Mole National Park, Wli Waterfalls, etc.). Packages are fully customizable. (Page: /tourism-packages.php)
6. Passport Assistance: Support for obtaining new passports, passport renewals, and replacement of lost passports in Ghana. (Page: /passport.php)
7. Job Recruitment: Connecting skilled Ghanaians with verified international job opportunities. (Page: /job-recruitment.php)
8. Package Collection & Storage: Secure receiving, collection, and storage of packages in Accra and Takoradi. (Page: /package-collection.php)
9. Nurse Recruitment: UK nurse recruitment programme. Full guidance on NMC registration, CBT, OSCE, interview prep, and UK job placement. (Page: /nurse-recruitment.php)
10. Electrical Training: Part P compliant electrical training certified in the UK, in partnership with Turyhoz Ltd. (Page: /electrical-training.php)
11. Dubai Tour Package: Popular curated travel experience including luxury hotels, desert safaris, and sightseeing. (Page: /dubai-tour.php)
12. China & Dubai Business Trip: Curated business packages for entrepreneurs. Helps connect with factories, secure suppliers, discover high-profit products, and learn import/export logistics. (Page: /business-trip.php)

FREQUENTLY ASKED QUESTIONS (FAQ):
- Office hours: Monday to Friday (8am - 6pm), Saturday (9am - 2pm), Sunday (Closed).
- Car rental requirements: Valid driver's license, ID, guarantor, credit/debit payment.
- Airport pickup: Available at KIA (Accra) and Takoradi Airport. Advance booking recommended.
- Tourism site packages: Kakum, Cape Coast Castle, Wli, Mole National Park, customizable.

RECENT BLOG POSTS:
" . (empty($blog_posts) ? "No active blog posts." : implode("\n", $blog_posts)) . "

UPCOMING EVENTS:
" . (empty($events_list) ? "No upcoming events scheduled." : implode("\n", $events_list)) . "
";

// Construct full system prompt for Gemini
$system_instruction = "You are the official AI Travel Assistant for BNS Consultancy. You must answer users' queries politely, professionally, and accurately using ONLY the BNS Consultancy Knowledge Base provided below.

When answering:
- Keep your answers concise, clear, and action-oriented.
- Highlight phone numbers (+233 244 135 696 or +44 743 522 1725) and email (info@bnsconsultancy.com) when users ask how to contact us or book a service.
- If a user asks about a specific service, mention the page URL in parenthesis, e.g. '(/visa.php)' or '(/car-rentals.php)'. The frontend will automatically turn these relative links into clickable buttons.
- Do NOT make up any information. If a query cannot be answered using the Knowledge Base, politely explain that you can only answer questions related to BNS Consultancy, and invite them to request a free consultation or contact the support line directly.

---
BNS CONSULTANCY KNOWLEDGE BASE:
" . trim($site_context);

// Payload for Gemini API
$payload = [
    'contents' => [
        [
            'role' => 'user',
            'parts' => [
                ['text' => $system_instruction . "\n\nUser Question: " . $query]
            ]
        ]
    ],
    'generationConfig' => [
        'temperature' => 0.3,
        'maxOutputTokens' => 800
    ]
];

// Execute cURL request to Gemini API
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . urlencode($api_key);
$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

// Add local certificate settings if needed, or bypass SSL verification if locally tested.
// Since we are running in local dev, standard SSL check is fine unless the user's PHP doesn't have certificates set up.
// Let's keep SSL verification on, but if it fails we can catch it.

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($response === false) {
    http_response_code(500);
    echo json_encode(['error' => 'API Request Failed', 'details' => $error]);
    exit;
}

if ($http_code !== 200) {
    http_response_code($http_code);
    $err_data = json_decode($response, true);
    echo json_encode([
        'error' => 'Gemini API Error',
        'code' => $http_code,
        'details' => $err_data['error']['message'] ?? 'Unknown API error'
    ]);
    exit;
}

$res_data = json_decode($response, true);
$ai_text = $res_data['candidates'][0]['content']['parts'][0]['text'] ?? '';

if (empty($ai_text)) {
    echo json_encode(['response' => 'I apologize, but I received an empty response. Please try again or contact us directly.']);
} else {
    echo json_encode(['response' => trim($ai_text)]);
}
?>
