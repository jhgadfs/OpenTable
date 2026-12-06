<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OpenTable</title>
    <?php if (!empty($includeBootstrap)): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <?php endif; ?>
    <link rel="stylesheet" href="public/css/products.css">
    <?php if (!empty($includeHomeStyles)): ?>
        <link rel="stylesheet" href="public/css/home.css">
    <?php endif; ?>
</head>
<body>
    <?php require __DIR__ . '/templates/header.php'; ?>

    <?php require $view; ?>

    <?php require __DIR__ . '/templates/footer.php'; ?>
</body>
</html>
