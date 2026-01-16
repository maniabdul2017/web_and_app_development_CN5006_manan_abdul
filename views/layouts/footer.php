<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Metropolitan College</h3>
                <p>Leading Education Platform</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo BASE_URL; ?>/views/dashboard.php">Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>">Home</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Metropolitan College. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="<?php echo BASE_URL; ?>/js/main.js"></script>
<script src="<?php echo BASE_URL; ?>/js/utils.js"></script>
<?php if (isset($additionalJS)): ?>
    <script src="<?php echo BASE_URL; ?>/js/<?php echo $additionalJS; ?>"></script>
<?php endif; ?>
</body>
</html>