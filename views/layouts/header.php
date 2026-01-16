<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Metropolitan College</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/modals.css">
    <?php if (isset($additionalCSS)): ?>
        <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/<?php echo $additionalCSS; ?>">
    <?php endif; ?>
</head>
<body>