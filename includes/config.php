<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site metadata and contact details
define('SITE_NAME', 'RML Construction Supply');
define('SITE_TAGLINE', 'Your trusted partner for quality building materials and hardware supplies.');

$contactInfo = [
    'address' => '123 Main Highway, Building Zone',
    'phone'   => '(123) 456-7890',
    'email'   => 'sales@rmlconstructionsupply.com',
];

// Product catalog rendered dynamically on index.php and landing.php
$products = [
    [
        'title'       => 'Cement & Aggregates',
        'description' => 'High-grade cement, sand, gravel, and concrete mixes suitable for any scale of construction project.',
    ],
    [
        'title'       => 'Steel & Metals',
        'description' => 'Durable rebars, structural steel beams, wires, and corrugated metal sheets built for strength.',
    ],
    [
        'title'       => 'Hardware & Tools',
        'description' => 'Power tools, safety equipment, fasteners, plumbing supplies, and general hardware items.',
    ],
];

// Initialize session user store with a default demo account if not yet set
if (!isset($_SESSION['registered_users'])) {
    $_SESSION['registered_users'] = [
        'admin@rmlconstructionsupply.com' => [
            'name'     => 'Admin User',
            'email'    => 'admin@rmlconstructionsupply.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
        ],
    ];
}

/**
 * Escape HTML output safely.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
