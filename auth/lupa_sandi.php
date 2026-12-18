<?php
require_once '../config/kuis_db.php';
require_once '../middleware/auth_check.php';

// Jika sudah login, redirect langsung ke beranda
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Sandi - Stella Etalase Digital</title>
    <!-- Google Fonts Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Hubungkan CSS Auth -->
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>

<div class="auth-page">
    <!-- Ambient Floating Glows -->
    <div class="ambient-glow ambient-glow-1"></div>
    <div class="ambient-glow ambient-glow-2"></div>
    <div class="ambient-glow ambient-glow-3"></div>

    <!-- Top Navigation Bar -->
    <header class="auth-top-bar">
        <a href="../index.php" class="back-home-btn" title="Kembali ke Beranda">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
        <div class="auth-top-brand-badge">
            <span class="badge-dot"></span>
            <span>Stella Etalase Digital</span>
        </div>
    </header>

    <!-- Main Centered Box Card (Kotak: Kiri Video, Kanan Form) -->
    <main class="auth-card-wrapper">
        <div class="auth-box-card">

            <!-- SEBELAH KIRI: VIDEO SHOWCASE -->
            <div class="auth-video-pane">
                <video class="auth-video-player" id="authVideo" autoplay muted loop playsinline>
                    <source src="../assets/img/tunggu.mp4" type="video/mp4">
                    Browser kamu tidak mendukung pemutaran video.
                </video>

                <div class="video-overlay">
                    <div class="video-badge">
                        <span class="live-dot"></span>
                        <span>STELLA ETALASE DIGITAL</span>
                    </div>

                    <button type="button" class="video-sound-toggle" id="videoSoundToggle" title="Nyalakan / Bisukan Suara" aria-label="Toggle suara video">
                        <svg class="sound-icon-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                            <line x1="23" y1="9" x2="17" y2="15"></line>
                            <line x1="17" y1="9" x2="23" y2="15"></line>
                        </svg>
                        <svg class="sound-icon-unmuted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                            <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                        </svg>
                    </button>

                    <div class="video-caption">
                        <span class="video-tagline">PULIHKAN AKSES AKUNMU</span>
                        <h2 class="video-title">Kembali Berkarya Tanpa Hambatan</h2>
                        <p class="video-desc">Pastikan kata sandi barumu kuat dan terlindungi agar akun portofoliomu senantiasa aman.</p>
                        
                        <div class="video-highlights">
                            <span class="highlight-chip">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                Enkripsi Sandi
                            </span>
                            <span class="highlight-chip">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                Keamanan Terjamin
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEBELAH KANAN: FORM -->
            <div class="auth-form-pane">
                <div class="auth-form-inner">
                    <!-- Brand / School Header -->
                    <div class="auth-brand-row">
                        <img src="../assets/img/logo-ts2.png" alt="Logo Stella" class="brand-logo-img" onerror="this.style.display='none';">
                        <div class="brand-meta">
                            <span class="brand-school">STELLA ETALASE DIGITAL</span>
                            <span class="brand-portal">Pemulihan Akun Siswa</span>
                        </div>
                    </div>

                    <!-- Header Title -->
                    <div class="auth-header">
                        <h1 class="auth-title">Pemulihan Kata Sandi</h1>
                        <p class="auth-subtitle">Demi keamanan akun siswa dan administrator, pemulihan kata sandi dilakukan melalui verifikasi pengelola sekolah.</p>
                    </div>

                    <div class="auth-alert auth-alert-success" role="status" style="display: flex; align-items: flex-start; gap: 12px; line-height: 1.55;">
                        <svg class="auth-alert-icon" style="flex-shrink: 0; margin-top: 2px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <div>
                            <strong>Langkah Reset Kata Sandi:</strong><br>
                            Silakan hubungi Administrator Stella Etalase Digital di <strong>Lab Komputer Sekolah</strong> atau kirim permintaan melalui email resmi sekolah <strong>admin@stella.sch.id</strong> dengan menyertakan nama lengkap dan email akun terdaftar.
                        </div>
                    </div>

                    <div style="margin-top: 20px;">
                        <a href="login.php" class="btn-auth-submit" style="text-decoration: none; justify-content: center;">
                            <span>Kembali ke Halaman Login</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>

                    <!-- Footer Link -->
                    <div class="auth-card-footer">
                        <p>Belum memiliki akun? <a href="register.php">Daftar Akun Siswa</a></p>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Bottom Copyright -->
    <footer class="auth-bottom-footer">
        &copy; <?= date('Y') ?> Stella Etalase Digital. Seluruh Hak Cipta Dilindungi.
    </footer>
</div>

<!-- Interactive JS Controller -->
<script src="../assets/js/auth.js"></script>
</body>
</html>
