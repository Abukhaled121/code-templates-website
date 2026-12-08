<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : SITE_NAME; ?></title>
                    <link rel="stylesheet" href="/code-templates-website/public/css/style.css">
                <script src="/code-templates-website/public/js/js/common.js"></script>
                <?php if (strpos($_SERVER['PHP_SELF'], 'developer/dashboard.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/developer-dashboard.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'developer/view-code.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/developer-view-code.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'developer/my-codes.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/developer-my-codes.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'developer/add-code.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/developer-add-code.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'developer/edit-code.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/developer-edit-code.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'developer/') !== false): ?>
                    <script src="/code-templates-website/public/js/js/developer-common.js"></script>
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'admin/manage-codes.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/admin-manage-codes.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'admin/dashboard.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/admin-dashboard.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'admin/manage-admins.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/admin-manage-admins.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'admin/manage-categories.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/admin-manage-categories.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'admin/manage-developers.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/admin-manage-developers.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'admin/manage-languages.php') !== false): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/admin-manage-languages.css">
                <?php endif; ?>
                <?php if (strpos($_SERVER['PHP_SELF'], 'admin/') !== false): ?>
                    <script src="/code-templates-website/public/js/js/admin-common.js"></script>
                <?php endif; ?>
                <?php if (in_array(basename($_SERVER['PHP_SELF']), ['index.php', 'login.php', 'register.php'])): ?>
                    <link rel="stylesheet" href="/code-templates-website/public/css/public-pages.css">
                    <script src="/code-templates-website/public/js/js/public-pages.js"></script>
                <?php endif; ?>
</head>
<body>
    <header class="header">
        <div class="container header-flex">
            <a href="/code-templates-website/index.php" class="logo"><?php echo SITE_NAME; ?></a>
                <?php
                if (isset($navbarType) && $navbarType === 'admin') {
                    include dirname(__DIR__) . '/partials/navbar-admin.php';
                } elseif (isset($navbarType) && $navbarType === 'developer') {
                    include dirname(__DIR__) . '/partials/navbar-developer.php';
                } else {
                    include dirname(__DIR__) . '/partials/navbar-public.php';
                }
                ?>
        </div>
    </header>

</body> 