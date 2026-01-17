<?php if (!empty($is_admin)) { require_once 'includes/admin-header.php'; } else { require_once 'includes/header.php'; } ?>

<!-- Page Content -->
<main>
    <?php echo $content; ?>
</main>

<?php require_once 'includes/footer.php'; ?>