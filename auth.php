<?php
// auth.php — drop this file somewhere all protected pages can include it.

// --- Session cookie hardening (edit as you like) ---
$cookieParams = [
	'lifetime' => 0, // session ends when browser closes
	'path'     => '/',
	'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
	'httponly' => true,
	'samesite' => 'Lax',
];
if (PHP_VERSION_ID >= 70300) {
	session_set_cookie_params($cookieParams);
} else {
	session_set_cookie_params(
		$cookieParams['lifetime'],
		$cookieParams['path'].'; samesite='.$cookieParams['samesite'],
		'', $cookieParams['secure'], $cookieParams['httponly']
	);
}
session_start();

// --- Configure your password (use a hash, not plaintext) ---
// Generate once in PHP:  echo password_hash('YourStrongPasswordHere', PASSWORD_DEFAULT);
const PORTFOLIO_PASSWORD_HASH = '$2y$10$HYA/0BWK79XV2u4TCJtI1e0CcJeCQFKOo0SZuvqs4AIoNJ6X9/TAW'; // example hash

// --- Optional: inactivity timeout (in seconds). Set to 0 to disable. ---
$INACTIVITY_LIMIT = 60 * 60; // 1 hour

// Handle logout
if (isset($_GET['logout'])) {
	$_SESSION['portfolio_authed'] = false;
	unset($_SESSION['portfolio_last_seen']);
	// Also regenerate the ID to invalidate the old session
	if (session_status() === PHP_SESSION_ACTIVE) {
		session_regenerate_id(true);
	}
	header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
	exit;
}

// Handle login POST
$login_error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['portfolio_password'])) {
	if (password_verify($_POST['portfolio_password'], PORTFOLIO_PASSWORD_HASH)) {
		// Good login: prevent session fixation
		session_regenerate_id(true);
		$_SESSION['portfolio_authed'] = true;
		$_SESSION['portfolio_last_seen'] = time();
		// Optional: redirect back to the requested page (without POST resubmission)
		header('Location: ' . ($_POST['redirect'] ?? $_SERVER['REQUEST_URI']));
		exit;
	} else {
		$login_error = 'Incorrect password.';
		// Simple throttle to slow brute force (adjust as needed)
		usleep(400000); // 0.4s
	}
}

// Check auth + inactivity
$authed = !empty($_SESSION['portfolio_authed']);
if ($authed && $INACTIVITY_LIMIT > 0) {
	if (!isset($_SESSION['portfolio_last_seen']) || (time() - $_SESSION['portfolio_last_seen']) > $INACTIVITY_LIMIT) {
		$authed = false;
		$_SESSION['portfolio_authed'] = false;
		$login_error = 'Session expired. Please enter the password again.';
	} else {
		$_SESSION['portfolio_last_seen'] = time();
	}
}

// --- Show login form if not authenticated ---
if (!$authed) {
	$redirect = htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8');
	$msg = $login_error ? '<p style="color:#b00;margin:0 0 10px;">'.htmlspecialchars($login_error, ENT_QUOTES, 'UTF-8').'</p>' : '';

	// ✅ Include your site’s header (so your styles & layout load)
	include __DIR__ . '/header-home.php';
	?>

	<main class="portfolio-login" style="max-width:480px;margin:4rem auto;padding:2rem;background:#fff;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.1);">
		<h1 style="font-size:1.5rem;margin-bottom:1rem;">Enter Portfolio Password</h1>
		<?= $msg ?>
		<form method="post" autocomplete="off" spellcheck="false">
			<label for="portfolio_password" style="display:block;margin-bottom:0.5rem;">Password:</label>
			<input id="portfolio_password" name="portfolio_password" type="password" required
				style="width:100%;padding:0.75rem;border:1px solid #ccc;border-radius:8px;margin-bottom:1rem; box-sizing:border-box;">
			<input type="hidden" name="redirect" value="<?= $redirect ?>">
			<button type="submit">Unlock</button>
		</form>
		<p style="margin-top:1rem;color:#555;">Access lasts for this browser session. Password applies to all password protected pages. </p>
	</main>

	<?php
	// ✅ Include your site’s footer (scripts, closing tags, etc.)
	include __DIR__ . '/footer.php';
	exit;
}
?>