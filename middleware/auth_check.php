<?php
function send_security_headers() {
    if (!headers_sent()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }
}

function start_secure_session() {
    send_security_headers();
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) ||
            (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        );
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

start_secure_session();

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || !is_string($token) || $token === '') {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function validate_project_url($url) {
    $url = trim((string) $url);
    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    $scheme = strtolower((string) (parse_url($url, PHP_URL_SCHEME) ?? ''));
    return in_array($scheme, ['http', 'https'], true);
}

function sanitize_project_url($url) {
    return validate_project_url($url) ? trim((string) $url) : '#';
}

function upload_validated_image($file, $destDir, $prefix, &$error) {
    if (!isset($file) || !isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        $error = "File gambar gagal diunggah.";
        return false;
    }

    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        $error = "Sumber file unggahan tidak valid.";
        return false;
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        $error = "Ukuran gambar terlalu besar! Maksimal 5MB.";
        return false;
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        $error = "Format gambar tidak didukung! Gunakan JPG, PNG, WEBP, atau GIF.";
        return false;
    }

    $allowedMimes = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png'  => ['png'],
        'image/webp' => ['webp'],
        'image/gif'  => ['gif'],
    ];

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
        if ($finfo) {
            finfo_close($finfo);
        }
        if (!$mime || !isset($allowedMimes[$mime]) || !in_array($ext, $allowedMimes[$mime], true)) {
            $error = "Isi file tidak sesuai dengan format gambar yang diizinkan!";
            return false;
        }
    }

    $imgInfo = @getimagesize($file['tmp_name']);
    if ($imgInfo === false) {
        $error = "File yang diunggah bukan gambar yang valid.";
        return false;
    }

    $destDir = rtrim($destDir, '/');
    if (!is_dir($destDir) && !mkdir($destDir, 0755, true)) {
        $error = "Gagal menyiapkan folder penyimpanan gambar.";
        return false;
    }

    $newName = uniqid($prefix, true) . '.' . $ext;
    $targetPath = $destDir . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $error = "Gagal menyimpan file gambar ke server.";
        return false;
    }

    return $newName;
}

function get_safe_redirect_target($next, $default = 'index.php') {
    $allowed = ['index.php', 'katalog.php', 'project_tambah.php', 'profile.php'];
    $next = trim((string) $next);
    return in_array($next, $allowed, true) ? $next : $default;
}

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        $scriptPath = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');
        $inSubfolder = (strpos($scriptPath, '/admin/') !== false);
        $redirectUrl = $inSubfolder ? '../auth/login.php' : 'auth/login.php';
        $currentPage = basename($scriptPath);
        if (!$inSubfolder && in_array($currentPage, ['project_tambah.php', 'profile.php'], true)) {
            $redirectUrl .= '?next=' . urlencode($currentPage);
        }
        header("Location: $redirectUrl");
        exit();
    }
}

function check_role($roles = []) {
    check_login();
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles, true)) {
        http_response_code(403);
        die("Akses Ditolak: Anda tidak memiliki hak akses ke halaman ini.");
    }
}

function get_logged_user($pdo) {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $stmt = $pdo->prepare("SELECT id, nama, email, role, foto FROM users WHERE id = :id");
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['foto'] = $user['foto'];
    }
    return $user;
}

/**
 * Daftar Kategori Karya Inovasi Digital Stella
 */
function get_project_categories() {
    return [
        'Web Design' => [
            'icon' => '🎨',
            'desc' => 'Desain website, landing page & mockup web interaktif',
            'class' => 'cat-badge-web-design'
        ],
        'Web Development' => [
            'icon' => '💻',
            'desc' => 'Aplikasi web fullstack, backend PHP & database',
            'class' => 'cat-badge-web-dev'
        ],
        'UI/UX Design' => [
            'icon' => '✨',
            'desc' => 'Desain antarmuka Figma, wireframe & prototipe UX',
            'class' => 'cat-badge-uiux'
        ],
        'Desain Grafis' => [
            'icon' => '🖌️',
            'desc' => 'Poster digital, banner, branding & ilustrasi grafis',
            'class' => 'cat-badge-graphic'
        ],
        'Mobile App' => [
            'icon' => '📱',
            'desc' => 'Aplikasi mobile Android, iOS, atau Flutter',
            'class' => 'cat-badge-mobile'
        ],
        'Game Development' => [
            'icon' => '🎮',
            'desc' => 'Game 2D/3D interaktif (Unity, Godot, Construct)',
            'class' => 'cat-badge-game'
        ],
        'IoT & Robotika' => [
            'icon' => '🤖',
            'desc' => 'Internet of Things, Arduino, ESP32 & sistem otomatisasi',
            'class' => 'cat-badge-iot'
        ],
        'Animasi & 3D' => [
            'icon' => '🎬',
            'desc' => 'Animasi digital, motion graphic & aset 3D Blender',
            'class' => 'cat-badge-animation'
        ],
        'Lainnya' => [
            'icon' => '💡',
            'desc' => 'Proyek inovasi teknologi & karya kreatif lainnya',
            'class' => 'cat-badge-other'
        ]
    ];
}

/**
 * Ambil metadata kategori spesifik dengan fallback default
 */
function get_category_info($kategori) {
    $categories = get_project_categories();
    return $categories[$kategori] ?? [
        'icon' => '💡',
        'desc' => 'Karya Digital',
        'class' => 'cat-badge-other'
    ];
}

