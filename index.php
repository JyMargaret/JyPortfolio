<?php
/**
 * Dynamic Portfolio Homepage
 * Main Controller & Section Orchestrator
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

// Handle Contact Form Submission
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_contact_message') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name !== '' && $email !== '' && $message !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $db   = getDb();
            $stmt = $db->prepare("INSERT INTO contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $message]);
            setFlash('contact', 'Thank you, ' . $name . '! Your message has been sent.', 'success');
        } catch (Exception $e) {
            setFlash('contact', 'Sorry, an error occurred while saving your message. Please try again.', 'error');
        }
    } else {
        setFlash('contact', 'Please fill in all fields with a valid email address.', 'error');
    }

    header('Location: index.php#contact');
    exit;
}

$db = getDb();
$sectionsStmt   = $db->query("SELECT * FROM portfolio_sections WHERE is_active = 1 ORDER BY sort_order ASC");
$activeSections = $sectionsStmt->fetchAll();

$heroActive = false;
$mainSections = [];
foreach ($activeSections as $sec) {
    if ($sec['section_key'] === 'hero') {
        $heroActive = true;
    } else {
        $mainSections[] = $sec;
    }
}

$sectionMap = [
    'about'      => 'sections/about.php',
    'education'  => 'sections/education.php',
    'skills'     => 'sections/skills.php',
    'projects'   => 'sections/projects.php',
    'experience' => 'sections/experience.php',
    'contact'    => 'sections/contact.php',
];

require_once __DIR__ . '/includes/header.php';

if ($heroActive && file_exists(__DIR__ . '/sections/hero.php')) {
    include __DIR__ . '/sections/hero.php';
}
?>

  <main class="wrap">
<?php
foreach ($mainSections as $sec) {
    $key = $sec['section_key'];
    if (isset($sectionMap[$key]) && file_exists(__DIR__ . '/' . $sectionMap[$key])) {
        include __DIR__ . '/' . $sectionMap[$key];
    }
}
?>
  </main>

<?php
require_once __DIR__ . '/includes/footer.php';
