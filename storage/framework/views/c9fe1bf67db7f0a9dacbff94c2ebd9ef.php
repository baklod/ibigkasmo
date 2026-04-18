<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="E-BigkasMo - Your Voice. Your City. Your Change. A safe and anonymous platform for Iriga City citizens to report issues.">
    <meta name="keywords" content="E-BigkasMo, Iriga City, citizen reporting, anonymous, government transparency">
    <meta name="theme-color" content="#1a5f3f">
    
    <title inertia><?php echo e(config('app.name', 'E-BigkasMo')); ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'%3E%3Ccircle cx='20' cy='20' r='20' fill='%231a5f3f'/%3E%3Cpath d='M20 10c-4.42 0-8 3.58-8 8v10h4v-10c0-2.21 1.79-4 4-4s4 1.79 4 4v10h4v-10c0-4.42-3.58-8-8-8z' fill='%23c9a227'/%3E%3Ccircle cx='20' cy='32' r='3' fill='%23c9a227'/%3E%3C/svg%3E">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    <?php echo app('Tighten\Ziggy\BladeRouteGenerator')->generate(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js', 'resources/css/app.css']); ?>
    <?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->head; } ?>
</head>
<body>
    <?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->body; } else { ?><div id="app" data-page="<?php echo e(json_encode($page)); ?>"></div><?php } ?>
</body>
</html>
<?php /**PATH C:\Users\John Lloyd\Desktop\e-bigkasmo\resources\views\app.blade.php ENDPATH**/ ?>