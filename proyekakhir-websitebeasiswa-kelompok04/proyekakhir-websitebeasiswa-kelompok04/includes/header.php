<?php
$pageTitle = $pageTitle ?? 'Smart Scholarship';
$active = $active ?? 'home';
$layout = $layout ?? 'public';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?> - Smart Scholarship</title>
    <script>
        window.tailwind = window.tailwind || {};
        window.tailwind.config = {
            theme: {
                extend: {
                    boxShadow: {
                        glow: '0 24px 70px rgba(37, 99, 235, .22)'
                    }
                }
            }
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?php echo e(url('assets/css/style.css')); ?>">
</head>
<body class="min-h-screen overflow-x-hidden">
<div class="aurora-bg" aria-hidden="true"></div>
<?php renderFlashMessage(); ?>
<?php if ($layout === 'public'): ?>
    <?php renderPublicNav($active); ?>
<?php endif; ?>
<main>