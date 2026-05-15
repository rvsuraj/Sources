<?php
/**
 * Application Entry Point
 * 
 * Main index.php that routes all requests
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Auth;
use App\Logger;

// Initialize core services
$db = Database::getInstance(require __DIR__ . '/../config/database.php');
$auth = new Auth($db);
$logger = new Logger($db);

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$requestUri = $_SERVER['REQUEST_URI'];

// Remove query string
$path = parse_url($requestUri, PHP_URL_PATH);

// Handle different base paths
if (strpos($path, '/Sources/public') === 0) {
    $path = str_replace('/Sources/public', '', $path);
} elseif (strpos($path, '/public') === 0) {
    $path = str_replace('/public', '', $path);
}

// Default to home if empty
if (empty($path) || $path === '/') {
    $path = '/';
}

// Simple routing
switch (true) {
    // Home page
    case $path === '/' || $path === '':
        handleHome($auth);
        break;

    // Authentication routes
    case $path === '/login' && $method === 'GET':
        handleLoginPage();
        break;

    case $path === '/login' && $method === 'POST':
        handleLogin($auth, $logger, $db);
        break;

    case $path === '/logout':
        handleLogout($auth, $logger);
        break;

    // Dashboard
    case $path === '/dashboard':
        requireAuth($auth);
        handleDashboard($auth, $db);
        break;

    // Pages
    case preg_match('/^\/pages\/?$/', $path):
        handlePages($auth, $db, $method);
        break;

    // 404
    default:
        http_response_code(404);
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>404 - Not Found</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
                .container { text-align: center; }
                h1 { font-size: 48px; color: #e74c3c; margin: 0; }
                p { color: #666; }
                a { color: #3498db; text-decoration: none; }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>404</h1>
                <p>Page Not Found</p>
                <p>Requested path: <?php echo htmlspecialchars($path); ?></p>
                <a href="/">Go Home</a>
            </div>
        </body>
        </html>
        <?php
        break;
}

// Handler functions

function handleHome(Auth $auth): void
{
    $isAuthenticated = $auth->isAuthenticated();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Intranet CMS</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif; background: #f5f5f5; }
            .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
            header { background: #2c3e50; color: white; padding: 20px 0; margin-bottom: 40px; }
            header nav { display: flex; justify-content: space-between; align-items: center; }
            header h1 { font-size: 24px; }
            nav a { color: white; text-decoration: none; margin-left: 20px; }
            nav a:hover { text-decoration: underline; }
            .hero { background: white; padding: 60px 20px; text-align: center; border-radius: 8px; margin-bottom: 40px; }
            .hero h2 { font-size: 32px; margin-bottom: 20px; color: #2c3e50; }
            .hero p { font-size: 16px; color: #666; margin-bottom: 30px; }
            .btn { display: inline-block; padding: 12px 24px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; }
            .btn:hover { background: #2980b9; }
            .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
            .feature { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            .feature h3 { color: #2c3e50; margin-bottom: 10px; }
            .feature p { color: #666; font-size: 14px; }
        </style>
    </head>
    <body>
        <header>
            <div class="container">
                <nav>
                    <h1>📋 Intranet CMS</h1>
                    <div>
                        <a href="/">Home</a>
                        <?php if ($isAuthenticated): ?>
                            <a href="/dashboard">Dashboard</a>
                            <a href="/logout">Logout</a>
                        <?php else: ?>
                            <a href="/login">Login</a>
                        <?php endif; ?>
                    </div>
                </nav>
            </div>
        </header>

        <main class="container">
            <div class="hero">
                <h2>Welcome to Your Intranet CMS</h2>
                <p>Manage content, collaborate with your team, and organize internal documents</p>
                <?php if (!$isAuthenticated): ?>
                    <a href="/login" class="btn">Login to Get Started</a>
                <?php else: ?>
                    <a href="/dashboard" class="btn">Go to Dashboard</a>
                <?php endif; ?>
            </div>

            <div class="features">
                <div class="feature">
                    <h3>📄 Content Management</h3>
                    <p>Create and manage pages with a simple, intuitive editor</p>
                </div>
                <div class="feature">
                    <h3>🔐 Secure Access</h3>
                    <p>Role-based permissions and secure authentication</p>
                </div>
                <div class="feature">
                    <h3>📁 Document Storage</h3>
                    <p>Upload, organize, and share internal documents</p>
                </div>
                <div class="feature">
                    <h3>📊 Audit Logs</h3>
                    <p>Complete tracking of all user actions and changes</p>
                </div>
            </div>
        </main>
    </body>
    </html>
    <?php
}

function handleLoginPage(): void
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Intranet CMS</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
            .login-form { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
            .login-form h1 { margin-bottom: 30px; color: #2c3e50; text-align: center; }
            .form-group { margin-bottom: 20px; }
            label { display: block; margin-bottom: 8px; color: #333; font-weight: 500; }
            input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
            input:focus { outline: none; border-color: #3498db; box-shadow: 0 0 0 3px rgba(52,152,219,0.1); }
            button { width: 100%; padding: 10px; background: #3498db; color: white; border: none; border-radius: 4px; font-size: 14px; font-weight: 600; cursor: pointer; }
            button:hover { background: #2980b9; }
            .error { color: #e74c3c; padding: 10px; background: #fadbd8; border-radius: 4px; margin-bottom: 20px; }
        </style>
    </head>
    <body>
        <div class="login-form">
            <h1>🔐 Login</h1>
            <?php if (isset($_GET['error'])): ?>
                <div class="error">Invalid username or password</div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Login</button>
            </form>
        </div>
    </body>
    </html>
    <?php
}

function handleLogin(Auth $auth, Logger $logger, Database $db): void
{
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($auth->login($username, $password)) {
        $userId = $auth->getUserId();
        $logger->logLogin($userId);
        header('Location: /dashboard');
        exit;
    }

    header('Location: /login?error=1');
    exit;
}

function handleLogout(Auth $auth, Logger $logger): void
{
    $userId = $auth->getUserId();
    if ($userId) {
        $logger->logLogout($userId);
    }
    $auth->logout();
    header('Location: /');
    exit;
}

function handleDashboard(Auth $auth, Database $db): void
{
    $user = $auth->getUser();
    $recentPages = $db->query('SELECT id, title, status, created_at FROM pages ORDER BY created_at DESC LIMIT 5');
    $recentDocs = $db->query('SELECT id, title, created_at FROM documents ORDER BY created_at DESC LIMIT 5');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard - Intranet CMS</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; }
            .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
            header { background: #2c3e50; color: white; padding: 20px 0; margin-bottom: 40px; }
            header nav { display: flex; justify-content: space-between; align-items: center; }
            header h1 { font-size: 24px; }
            nav a { color: white; text-decoration: none; margin-left: 20px; }
            .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px; }
            .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            .card h3 { margin-bottom: 15px; color: #2c3e50; }
            table { width: 100%; border-collapse: collapse; }
            table th, table td { padding: 10px; text-align: left; border-bottom: 1px solid #eee; }
            table th { background: #f5f5f5; font-weight: 600; color: #2c3e50; }
        </style>
    </head>
    <body>
        <header>
            <div class="container">
                <nav>
                    <h1>📋 Dashboard</h1>
                    <div>
                        <span>Welcome, <?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?> (<?php echo $user['role']; ?>)</span>
                        <a href="/logout">Logout</a>
                    </div>
                </nav>
            </div>
        </header>

        <main class="container">
            <div class="dashboard-grid">
                <div class="card">
                    <h3>📄 Recent Pages</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPages as $page): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($page['title']); ?></td>
                                    <td><span style="color: <?php echo $page['status'] === 'published' ? '#27ae60' : '#e74c3c'; ?>"><?php echo $page['status']; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card">
                    <h3>📁 Recent Documents</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentDocs as $doc): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($doc['title']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($doc['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </body>
    </html>
    <?php
}

function handlePages(Auth $auth, Database $db, string $method): void
{
    requireAuth($auth);
    echo "<h1>Pages Management</h1>";
    echo "<p>Pages list coming soon...</p>";
}

function requireAuth(Auth $auth): void
{
    if (!$auth->isAuthenticated()) {
        header('Location: /login');
        exit;
    }
}
