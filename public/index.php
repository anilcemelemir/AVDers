<?php

declare(strict_types=1);

/**
 * Course Schedule Planner - Entry Point
 * With Authentication and RBAC
 */

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Define base paths
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);

// Autoload
require_once BASE_PATH . '/vendor/autoload.php';

// Load configuration
$config = require BASE_PATH . '/config/app.php';

// Set timezone
date_default_timezone_set($config['app']['timezone'] ?? 'Europe/Istanbul');

// Initialize database connection
use App\Database\Connection;
Connection::configure($config['database']);

// Initialize Auth
use App\Auth\Auth;
use App\Auth\Middleware;
use App\Auth\GoogleAuth;
Auth::init();

// Initialize translator
use App\I18n\Translator;
$translator = Translator::getInstance(BASE_PATH . '/lang');
$userLocale = Auth::user()?->locale ?? $_SESSION['locale'] ?? $config['app']['locale'] ?? 'tr';
$translator->setLocale($userLocale);

// Google OAuth configuration
$googleAuth = new GoogleAuth();
$googleEnabled = $googleAuth->isConfigured();

// Simple router
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Handle API requests
if (str_starts_with($uri, '/api/')) {
    header('Content-Type: application/json; charset=utf-8');
    
    try {
        $response = handleApiRequest($uri, $method);
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// Handle Auth routes
if ($uri === '/login' && $method === 'GET') {
    if (!Middleware::requireGuest()) exit;
    require BASE_PATH . '/templates/auth/login.php';
    exit;
}

// Landing page (home for unauthenticated users)
if ($uri === '/' && $method === 'GET') {
    // If authenticated, redirect to dashboard based on role
    if (Auth::check()) {
        $user = Auth::user();
        $redirectTo = match($user->role) {
            'admin' => '/admin',
            'instructor' => '/instructor',
            default => '/courses'
        };
        header('Location: ' . $redirectTo);
        exit;
    }
    // Show landing page for guests
    require BASE_PATH . '/templates/landing.php';
    exit;
}

// Public shared schedule viewer (no auth required)
if (str_starts_with($uri, '/shared/')) {
    $shareToken = substr($uri, 8); // Remove '/shared/' prefix
    $schedule = \App\Models\Schedule::findByShareToken($shareToken);
    
    if (!$schedule) {
        http_response_code(404);
        echo '<h1>Schedule not found</h1><p>This schedule may have been made private or removed.</p>';
        exit;
    }
    
    // Load data for template
    $isPublicView = true;
    $user = Auth::user(); // May be null for public visitors
    require BASE_PATH . '/templates/shared_schedule.php';
    exit;
}

if ($uri === '/login' && $method === 'POST') {
    if (!Middleware::requireGuest()) exit;
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    if (verify_csrf()) {
        if (Auth::attempt($email, $password, $remember)) {
            header('Location: ' . Auth::getHomeRoute());
            exit;
        }
    }
    
    $error = __('auth.invalid_credentials');
    require BASE_PATH . '/templates/auth/login.php';
    exit;
}

if ($uri === '/register' && $method === 'GET') {
    if (!Middleware::requireGuest()) exit;
    require BASE_PATH . '/templates/auth/register.php';
    exit;
}

if ($uri === '/register' && $method === 'POST') {
    if (!Middleware::requireGuest()) exit;
    
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';
    
    $error = null;
    
    if (!verify_csrf()) {
        $error = __('auth.csrf_error');
    } elseif ($password !== $passwordConfirm) {
        $error = __('auth.password_mismatch');
    } elseif (strlen($password) < 8) {
        $error = __('auth.password_too_short');
    } else {
        $user = Auth::register([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'customer',
        ]);
        
        if ($user) {
            header('Location: /');
            exit;
        }
        $error = __('auth.email_exists');
    }
    
    require BASE_PATH . '/templates/auth/register.php';
    exit;
}

if ($uri === '/logout') {
    Auth::logout();
    header('Location: /login');
    exit;
}

// Google OAuth routes
if ($uri === '/auth/google' && $googleEnabled) {
    header('Location: ' . $googleAuth->getAuthUrl());
    exit;
}

if ($uri === '/auth/google/callback' && $googleEnabled) {
    $code = $_GET['code'] ?? '';
    $state = $_GET['state'] ?? '';
    
    if ($code && $state) {
        $googleUser = $googleAuth->handleCallback($code, $state);
        if ($googleUser) {
            $user = Auth::loginWithGoogle($googleUser);
            if ($user) {
                header('Location: ' . Auth::getHomeRoute());
                exit;
            }
        }
    }
    
    // OAuth failed
    $error = __('auth.oauth_failed');
    require BASE_PATH . '/templates/auth/login.php';
    exit;
}

// Protected page routes
$protectedRoutes = [
    '/' => ['roles' => ['customer', 'admin'], 'template' => 'home', 'premium' => false],
    '/courses' => ['roles' => ['customer', 'admin'], 'template' => 'courses', 'premium' => true],
    '/schedule' => ['roles' => ['customer', 'admin'], 'template' => 'schedule', 'premium' => true],
    '/settings' => ['roles' => ['customer', 'instructor', 'admin'], 'template' => 'settings', 'premium' => false],
    '/my-schedule' => ['roles' => ['instructor', 'admin'], 'template' => 'instructor/schedule', 'premium' => false],
    '/admin' => ['roles' => ['admin'], 'template' => 'admin/dashboard', 'premium' => false],
    '/admin/settings' => ['roles' => ['admin'], 'template' => 'admin/settings', 'premium' => false],
];

// Pricing page (accessible to all authenticated users)
if ($uri === '/pricing') {
    if (!Middleware::requireAuth()) exit;
    
    $user = Auth::user();
    require BASE_PATH . '/templates/pricing.php';
    exit;
}

if (isset($protectedRoutes[$uri])) {
    $route = $protectedRoutes[$uri];
    
    // Check premium requirement for planner pages
    if ($route['premium'] && !Middleware::requirePremiumPlanner()) {
        exit;
    } elseif (!$route['premium'] && !Middleware::requireRole($route['roles'])) {
        exit;
    }
    
    $page = $route['template'];
    $pageTitle = __('app.title');
    $currentPage = $page;
    $user = Auth::user();
    
    ob_start();
    $templateFile = BASE_PATH . "/templates/{$page}.php";
    if (file_exists($templateFile)) {
        require $templateFile;
    } else {
        require BASE_PATH . '/templates/404.php';
    }
    $content = ob_get_clean();
    
    require BASE_PATH . '/templates/layout.php';
    exit;
}

// 404 for unmatched routes
if (!Auth::check()) {
    header('Location: /login');
    exit;
}

$page = '404';
$pageTitle = __('app.title');
$currentPage = $page;
$user = Auth::user();

ob_start();
require BASE_PATH . '/templates/404.php';
$content = ob_get_clean();
require BASE_PATH . '/templates/layout.php';

/**
 * Handle API requests
 */
function handleApiRequest(string $uri, string $method): array
{
    // Remove /api prefix
    $endpoint = substr($uri, 4);
    
    // Parse JSON body for POST/PUT
    $input = [];
    if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
        $rawInput = file_get_contents('php://input');
        $input = json_decode($rawInput, true) ?? [];
    }
    
    // Admin API (require admin role)
    if (str_starts_with($endpoint, '/admin/')) {
        Middleware::requireRoleApi('admin');
        return handleAdminApi($endpoint, $method, $input);
    }
    
    // Instructor API (require instructor role)
    if (str_starts_with($endpoint, '/instructor/')) {
        Middleware::requireRoleApi(['instructor', 'admin']);
        return handleInstructorApi($endpoint, $method, $input);
    }
    
    // Protected customer APIs (require customer or admin)
    $customerEndpoints = ['/courses', '/sections', '/times', '/generate', '/schedules'];
    foreach ($customerEndpoints as $prefix) {
        if (str_starts_with($endpoint, $prefix)) {
            Middleware::requireRoleApi(['customer', 'admin']);
            break;
        }
    }
    
    return match (true) {
        // Courses API
        $endpoint === '/courses' && $method === 'GET' => getCourses(),
        $endpoint === '/courses' && $method === 'POST' => createCourse($input),
        str_starts_with($endpoint, '/courses/') && $method === 'PUT' => updateCourse($endpoint, $input),
        str_starts_with($endpoint, '/courses/') && $method === 'DELETE' => deleteCourse($endpoint),
        
        // Sections API
        $endpoint === '/sections' && $method === 'POST' => createSection($input),
        str_starts_with($endpoint, '/sections/') && $method === 'PUT' => updateSection($endpoint, $input),
        str_starts_with($endpoint, '/sections/') && $method === 'DELETE' => deleteSection($endpoint),
        
        // Section Times API
        $endpoint === '/times' && $method === 'POST' => createSectionTime($input),
        str_starts_with($endpoint, '/times/') && $method === 'DELETE' => deleteSectionTime($endpoint),
        
        // Schedule Generation API
        $endpoint === '/generate' && $method === 'POST' => generateSchedules($input),
        
        // Saved Schedules API
        $endpoint === '/schedules' && $method === 'GET' => getSavedSchedules(),
        $endpoint === '/schedules' && $method === 'POST' => saveSchedule($input),
        str_starts_with($endpoint, '/schedules/') && $method === 'DELETE' => deleteSchedule($endpoint),
        
        // Settings API (all authenticated users)
        $endpoint === '/preferences' && $method === 'GET' => getPreferences(),
        $endpoint === '/preferences' && $method === 'PUT' => updatePreferences($input),
        $endpoint === '/locale' && $method === 'PUT' => updateUserLocale($input),
        
        // Test-only: Toggle premium status
        $endpoint === '/toggle-premium' && $method === 'POST' => togglePremiumStatus(),
        
        // Instructors API (get list of instructors for assignment)
        $endpoint === '/instructors' && $method === 'GET' => getInstructors(),
        $endpoint === '/instructors/invite' && $method === 'POST' => inviteInstructor($input),
        
        // Sharing API
        str_starts_with($endpoint, '/schedules/') && str_ends_with($endpoint, '/share') && $method === 'POST' => toggleScheduleShare($endpoint),
        
        // Referral API
        $endpoint === '/referral-code' && $method === 'POST' => generateUserReferralCode(),
        
        default => ['error' => 'Endpoint not found', 'uri' => $endpoint],
    };
}

/**
 * Handle Admin API endpoints
 */
function handleAdminApi(string $endpoint, string $method, array $input): array
{
    return match (true) {
        $endpoint === '/admin/stats' && $method === 'GET' => getAdminStats(),
        $endpoint === '/admin/users' && $method === 'GET' => getAdminUsers(),
        $endpoint === '/admin/users' && $method === 'POST' => createAdminUser($input),
        str_starts_with($endpoint, '/admin/users/') && $method === 'PUT' => updateAdminUser($endpoint, $input),
        str_starts_with($endpoint, '/admin/users/') && $method === 'DELETE' => deleteAdminUser($endpoint),
        // CMS Settings endpoints
        $endpoint === '/admin/settings' && $method === 'GET' => getCmsSettings(),
        str_starts_with($endpoint, '/admin/settings/') && $method === 'PUT' => updateCmsSetting($endpoint, $input),
        // Upload endpoint
        $endpoint === '/admin/upload' && $method === 'POST' => handleImageUpload(),
        default => ['error' => 'Admin endpoint not found'],
    };
}

/**
 * Handle Instructor API endpoints
 */
function handleInstructorApi(string $endpoint, string $method, array $input): array
{
    return match (true) {
        $endpoint === '/instructor/sections' && $method === 'GET' => getInstructorSections(),
        default => ['error' => 'Instructor endpoint not found'],
    };
}

// Get current user ID from auth
function getUserId(): int
{
    return \App\Auth\Auth::id() ?? 0;
}

function getCourses(): array
{
    $courses = \App\Models\Course::findWithSections(getUserId());
    return ['courses' => array_map(fn($c) => $c->toArray(), $courses)];
}

function createCourse(array $input): array
{
    $course = new \App\Models\Course(
        userId: getUserId(),
        code: $input['code'] ?? '',
        name: $input['name'] ?? '',
        credits: (int) ($input['credits'] ?? 3),
        color: $input['color'] ?? '#3B82F6',
        isRequired: (bool) ($input['is_required'] ?? true),
    );
    
    if ($course->save()) {
        return ['success' => true, 'course' => $course->toArray()];
    }
    return ['error' => __('msg.error')];
}

function updateCourse(string $endpoint, array $input): array
{
    $id = (int) basename($endpoint);
    $course = \App\Models\Course::find($id);
    
    if (!$course || $course->userId !== getUserId()) {
        return ['error' => 'Course not found'];
    }
    
    $course->code = $input['code'] ?? $course->code;
    $course->name = $input['name'] ?? $course->name;
    $course->credits = (int) ($input['credits'] ?? $course->credits);
    $course->color = $input['color'] ?? $course->color;
    $course->isRequired = (bool) ($input['is_required'] ?? $course->isRequired);
    
    if ($course->save()) {
        return ['success' => true, 'course' => $course->toArray()];
    }
    return ['error' => __('msg.error')];
}

function deleteCourse(string $endpoint): array
{
    $id = (int) basename($endpoint);
    $course = \App\Models\Course::find($id);
    
    if (!$course || $course->userId !== getUserId()) {
        return ['error' => 'Course not found'];
    }
    
    if ($course->delete()) {
        return ['success' => true];
    }
    return ['error' => __('msg.error')];
}

function createSection(array $input): array
{
    $courseId = (int) ($input['course_id'] ?? 0);
    $course = \App\Models\Course::find($courseId);
    
    if (!$course || $course->userId !== getUserId()) {
        return ['error' => 'Course not found'];
    }
    
    $section = new \App\Models\Section(
        courseId: $courseId,
        sectionCode: $input['section_code'] ?? '',
        instructor: $input['instructor'] ?? null,
        instructorId: isset($input['instructor_id']) ? (int)$input['instructor_id'] : null,
        capacity: (int) ($input['capacity'] ?? 0),
        enrolled: (int) ($input['enrolled'] ?? 0),
        location: $input['location'] ?? null,
    );
    
    if ($section->save()) {
        return ['success' => true, 'section' => $section->toArray()];
    }
    return ['error' => __('msg.error')];
}

function updateSection(string $endpoint, array $input): array
{
    $id = (int) basename($endpoint);
    $section = \App\Models\Section::find($id);
    
    if (!$section) {
        return ['error' => 'Section not found'];
    }
    
    $section->sectionCode = $input['section_code'] ?? $section->sectionCode;
    $section->instructor = $input['instructor'] ?? $section->instructor;
    if (isset($input['instructor_id'])) {
        $section->instructorId = $input['instructor_id'] ? (int)$input['instructor_id'] : null;
    }
    $section->capacity = (int) ($input['capacity'] ?? $section->capacity);
    $section->enrolled = (int) ($input['enrolled'] ?? $section->enrolled);
    $section->location = $input['location'] ?? $section->location;
    
    if ($section->save()) {
        return ['success' => true, 'section' => $section->toArray()];
    }
    return ['error' => __('msg.error')];
}

function deleteSection(string $endpoint): array
{
    $id = (int) basename($endpoint);
    $section = \App\Models\Section::find($id);
    
    if (!$section) {
        return ['error' => 'Section not found'];
    }
    
    if ($section->delete()) {
        return ['success' => true];
    }
    return ['error' => __('msg.error')];
}

function createSectionTime(array $input): array
{
    $sectionId = (int) ($input['section_id'] ?? 0);
    $section = \App\Models\Section::find($sectionId);
    
    if (!$section) {
        return ['error' => 'Section not found'];
    }
    
    $time = new \App\Models\SectionTime(
        sectionId: $sectionId,
        dayOfWeek: (int) ($input['day_of_week'] ?? 1),
        startTime: $input['start_time'] ?? '09:00:00',
        endTime: $input['end_time'] ?? '10:00:00',
    );
    
    if ($time->save()) {
        return ['success' => true, 'time' => $time->toArray()];
    }
    return ['error' => __('msg.error')];
}

function deleteSectionTime(string $endpoint): array
{
    $id = (int) basename($endpoint);
    $time = \App\Models\SectionTime::find($id);
    
    if (!$time) {
        return ['error' => 'Time not found'];
    }
    
    if ($time->delete()) {
        return ['success' => true];
    }
    return ['error' => __('msg.error')];
}

function generateSchedules(array $input): array
{
    $userId = getUserId();
    $courses = \App\Models\Course::findWithSections($userId);
    
    if (empty($courses)) {
        return ['error' => __('course.no_courses'), 'schedules' => []];
    }
    
    $prefs = \App\Models\UserPreferences::getOrCreate($userId);
    
    $scorer = new \App\Scheduler\ScheduleScorer();
    $generator = new \App\Scheduler\ScheduleGenerator($scorer, 50);
    
    $schedules = $generator->generate($courses, $prefs);
    
    return [
        'success' => true,
        'count' => count($schedules),
        'combinations_checked' => $generator->getCombinationsChecked(),
        'schedules' => array_map(fn($s) => $s->toArray(), $schedules),
    ];
}

function getSavedSchedules(): array
{
    $schedules = \App\Models\Schedule::findByUserId(getUserId());
    foreach ($schedules as $schedule) {
        $schedule->loadSections();
    }
    return ['schedules' => array_map(fn($s) => $s->toArray(), $schedules)];
}

function saveSchedule(array $input): array
{
    $sectionIds = $input['section_ids'] ?? [];
    $name = $input['name'] ?? null;
    $score = (float) ($input['score'] ?? 0);
    $metadata = $input['metadata'] ?? [];
    
    $schedule = new \App\Models\Schedule(
        userId: getUserId(),
        name: $name,
        score: $score,
        metadata: $metadata,
    );
    
    // Load sections
    foreach ($sectionIds as $id) {
        $section = \App\Models\Section::findWithTimes($id);
        if ($section) {
            $schedule->sections[] = $section;
        }
    }
    
    if ($schedule->save()) {
        return ['success' => true, 'schedule' => $schedule->toArray()];
    }
    return ['error' => __('msg.error')];
}

function deleteSchedule(string $endpoint): array
{
    $id = (int) basename($endpoint);
    $schedule = \App\Models\Schedule::find($id);
    
    if (!$schedule || $schedule->userId !== getUserId()) {
        return ['error' => 'Schedule not found'];
    }
    
    if ($schedule->delete()) {
        return ['success' => true];
    }
    return ['error' => __('msg.error')];
}

function getPreferences(): array
{
    $prefs = \App\Models\UserPreferences::getOrCreate(getUserId());
    return [
        'preferences' => [
            'preferred_start_time' => $prefs->preferredStartTime,
            'preferred_end_time' => $prefs->preferredEndTime,
            'blocked_days' => $prefs->blockedDays,
            'max_gap_minutes' => $prefs->maxGapMinutes,
            'prefer_compact' => $prefs->preferCompact,
        ]
    ];
}

function updatePreferences(array $input): array
{
    $prefs = \App\Models\UserPreferences::getOrCreate(getUserId());
    
    if (isset($input['preferred_start_time'])) {
        $prefs->preferredStartTime = $input['preferred_start_time'];
    }
    if (isset($input['preferred_end_time'])) {
        $prefs->preferredEndTime = $input['preferred_end_time'];
    }
    if (isset($input['blocked_days'])) {
        $prefs->blockedDays = $input['blocked_days'];
    }
    if (isset($input['max_gap_minutes'])) {
        $prefs->maxGapMinutes = (int) $input['max_gap_minutes'];
    }
    if (isset($input['prefer_compact'])) {
        $prefs->preferCompact = (bool) $input['prefer_compact'];
    }
    
    if ($prefs->save()) {
        return ['success' => true];
    }
    return ['error' => __('msg.error')];
}

function updateUserLocale(array $input): array
{
    $locale = $input['locale'] ?? 'tr';
    $supported = ['tr', 'en'];
    
    if (in_array($locale, $supported)) {
        $_SESSION['locale'] = $locale;
        
        // Update user locale if logged in
        if (\App\Auth\Auth::check()) {
            $user = \App\Auth\Auth::user();
            $user->locale = $locale;
            $user->save();
        }
        
        return ['success' => true, 'locale' => $locale];
    }
    return ['error' => 'Unsupported locale'];
}

// Admin API functions
function getAdminStats(): array
{
    $db = Connection::getInstance();
    
    $users = $db->query('SELECT COUNT(*) as count FROM users')->fetch()['count'];
    $premiumUsers = $db->query('SELECT COUNT(*) as count FROM users WHERE is_premium = 1')->fetch()['count'];
    $courses = $db->query('SELECT COUNT(*) as count FROM courses')->fetch()['count'];
    $schedules = $db->query('SELECT COUNT(*) as count FROM schedules')->fetch()['count'];
    
    return [
        'users' => (int)$users,
        'premium_users' => (int)$premiumUsers,
        'courses' => (int)$courses,
        'schedules' => (int)$schedules,
    ];
}

function getAdminUsers(): array
{
    $users = \App\Models\User::all();
    return ['users' => array_map(fn($u) => $u->toArray(), $users)];
}

function createAdminUser(array $input): array
{
    $user = new \App\Models\User(
        email: $input['email'] ?? '',
        name: $input['name'] ?? '',
        role: $input['role'] ?? 'customer',
    );
    
    if (!empty($input['password'])) {
        $user->setPassword($input['password']);
    }
    
    if ($user->save()) {
        return ['success' => true, 'user' => $user->toArray()];
    }
    return ['error' => 'Failed to create user'];
}

function updateAdminUser(string $endpoint, array $input): array
{
    $id = (int) basename($endpoint);
    $user = \App\Models\User::find($id);
    
    if (!$user) {
        return ['error' => 'User not found'];
    }
    
    $user->name = $input['name'] ?? $user->name;
    $user->email = $input['email'] ?? $user->email;
    $user->role = $input['role'] ?? $user->role;
    
    // Handle is_premium toggle
    if (isset($input['is_premium'])) {
        $user->isPremium = (bool) $input['is_premium'];
    }
    
    if (!empty($input['password'])) {
        $user->setPassword($input['password']);
    }
    
    if ($user->save()) {
        return ['success' => true, 'user' => $user->toArray()];
    }
    return ['error' => 'Failed to update user'];
}

function deleteAdminUser(string $endpoint): array
{
    $id = (int) basename($endpoint);
    $user = \App\Models\User::find($id);
    
    if (!$user) {
        return ['error' => 'User not found'];
    }
    
    // Prevent deleting self
    if ($user->id === getUserId()) {
        return ['error' => 'Cannot delete yourself'];
    }
    
    // Prevent deleting last admin
    if ($user->role === 'admin') {
        $adminCount = Connection::queryOne('SELECT COUNT(*) as count FROM users WHERE role = ?', ['admin'])['count'];
        if ($adminCount <= 1) {
            return ['error' => 'Cannot delete the last admin'];
        }
    }
    
    if ($user->delete()) {
        return ['success' => true];
    }
    return ['error' => 'Failed to delete user'];
}

/**
 * Get all CMS settings
 */
function getCmsSettings(): array
{
    return \App\Models\SiteSettings::getAll();
}

/**
 * Update a CMS setting
 */
function updateCmsSetting(string $endpoint, array $input): array
{
    // Extract key from endpoint: /admin/settings/{key}
    $key = basename($endpoint);
    
    if (\App\Models\SiteSettings::set($key, $input)) {
        return ['success' => true];
    }
    return ['error' => 'Failed to update setting'];
}

/**
 * Handle image upload for CMS
 */
function handleImageUpload(): array
{
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'No file uploaded or upload error'];
    }
    
    $file = $_FILES['image'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    // Validate file type
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['error' => 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP'];
    }
    
    // Validate file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['error' => 'File too large. Max 5MB allowed'];
    }
    
    // Create uploads directory if it doesn't exist
    $uploadDir = BASE_PATH . '/public/uploads/cms';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate unique filename
    $extension = match ($mimeType) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        default => 'jpg'
    };
    $filename = uniqid('cms_') . '.' . $extension;
    $targetPath = $uploadDir . '/' . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['url' => '/uploads/cms/' . $filename, 'success' => true];
    }
    
    return ['error' => 'Failed to save file'];
}

function getInstructorSections(): array
{
    $sections = \App\Models\Section::findByInstructorId(getUserId());
    return ['sections' => array_map(fn($s) => $s->toArray(), $sections)];
}

/**
 * Toggle premium status (test only)
 */
function togglePremiumStatus(): array
{
    // Verify CSRF token
    if (!verify_csrf($_POST['_csrf_token'] ?? '')) {
        return ['error' => __('auth.csrf_error')];
    }
    
    $user = \App\Auth\Auth::user();
    if (!$user) {
        return ['error' => 'Not authenticated'];
    }
    
    // Toggle premium status
    $user->isPremium = !$user->isPremium;
    
    if ($user->save()) {
        // Redirect back to settings
        header('Location: /settings');
        exit;
    }
    
    return ['error' => 'Failed to update premium status'];
}

/**
 * Get all instructors for assignment dropdown
 */
function getInstructors(): array
{
    $instructors = \App\Models\User::all('instructor');
    return [
        'instructors' => array_map(fn($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
        ], $instructors)
    ];
}

/**
 * Invite/create a new instructor account
 */
function inviteInstructor(array $input): array
{
    $name = $input['name'] ?? '';
    $email = $input['email'] ?? '';
    
    if (empty($name) || empty($email)) {
        return ['error' => 'Name and email are required'];
    }
    
    // Check if email already exists
    $existing = \App\Models\User::findByEmail($email);
    if ($existing) {
        return ['error' => 'Email already registered'];
    }
    
    // Generate a random password (instructor can reset later)
    $tempPassword = bin2hex(random_bytes(8));
    
    // Create the instructor user
    $user = new \App\Models\User();
    $user->name = $name;
    $user->email = $email;
    $user->role = 'instructor';
    $user->locale = Auth::user()->locale ?? 'tr';
    $user->setPassword($tempPassword);
    
    if ($user->save()) {
        return [
            'success' => true,
            'instructor' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'temp_password' => $tempPassword, // Show once so customer can share with instructor
        ];
    }
    
    return ['error' => 'Failed to create instructor'];
}

/**
 * Toggle schedule sharing status
 */
function toggleScheduleShare(string $endpoint): array
{
    // Extract schedule ID from endpoint: /schedules/{id}/share
    preg_match('/\/schedules\/(\d+)\/share/', $endpoint, $matches);
    $scheduleId = (int) ($matches[1] ?? 0);
    
    if (!$scheduleId) {
        return ['error' => 'Invalid schedule ID'];
    }
    
    $user = \App\Auth\Auth::user();
    if (!$user) {
        return ['error' => 'Not authenticated'];
    }
    
    $schedule = \App\Models\Schedule::findWithSections($scheduleId);
    if (!$schedule || $schedule->userId !== $user->id) {
        return ['error' => 'Schedule not found or access denied'];
    }
    
    // Toggle public status (generates token if needed)
    $isNowPublic = $schedule->togglePublic();
    
    return [
        'success' => true,
        'is_public' => $isNowPublic,
        'share_url' => $schedule->getShareUrl(),
        'share_token' => $schedule->shareToken,
    ];
}

/**
 * Generate referral code for current user
 */
function generateUserReferralCode(): array
{
    $user = \App\Auth\Auth::user();
    if (!$user) {
        return ['error' => 'Not authenticated'];
    }
    
    $code = $user->generateReferralCode();
    
    return [
        'success' => true,
        'referral_code' => $code,
        'referral_url' => $user->getReferralUrl(),
    ];
}

