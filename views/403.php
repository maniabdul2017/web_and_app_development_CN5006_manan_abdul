<?php
require_once __DIR__ . '/../init.php';

$pageTitle = '403 - Access Forbidden';
include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/nav.php';
?>

<div class="auth-container">
    <div class="auth-card" style="max-width: 500px;">
        <div class="auth-header">
            <h1 style="font-size: 5rem; margin: 0;">🚫</h1>
            <h2 style="color: #dc3545; margin-top: 1rem;">403</h2>
            <h3 style="font-size: 1.5rem; margin-top: 0.5rem;">Access Forbidden</h3>
            <p style="margin-top: 1rem;">You don't have permission to access this page.</p>
        </div>
        
        <div style="margin-top: 2rem; text-align: center;">
            <p style="color: var(--text-secondary); font-weight: 600; margin-bottom: 1.5rem;">
                This page is restricted to certain user roles only.
            </p>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php if (isLoggedIn()): ?>
                    <a href="<?php echo BASE_URL; ?>/views/dashboard.php" class="btn btn-primary">
                        Go to Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/views/login.php" class="btn btn-primary">
                        Login
                    </a>
                <?php endif; ?>
                
                <a href="<?php echo BASE_URL; ?>/views/index.php" class="btn btn-secondary">
                    Go to Home
                </a>
            </div>
        </div>
    </div>
    
    <div class="auth-decoration">
        <div class="decoration-circle circle-1"></div>
        <div class="decoration-circle circle-2"></div>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>