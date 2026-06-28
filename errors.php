<?php
// Display errors if they exist
if (isset($_SESSION['errors'])) {
    ?>
    <div class="error-messages">
        <?php foreach ($_SESSION['errors'] as $error): ?>
            <div class="error-message">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
    unset($_SESSION['errors']);
}

// Display success messages if they exist
if (isset($_SESSION['success'])) {
    ?>
    <div class="success-messages">
        <?php foreach ($_SESSION['success'] as $msg): ?>
            <div class="success-message">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
    unset($_SESSION['success']);
}
?>
