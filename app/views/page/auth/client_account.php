<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Link config CSS -->
    <link rel="stylesheet" href="<?= WEB_ROOT ?>/css/config.css?ver=1">

    <!-- Link My CSS -->
    <link rel="stylesheet" href="<?= WEB_ROOT ?>/css/form.css?ver=2">

    <!-- Link Boostrap  -->
    <link rel="stylesheet" href="<?= WEB_ROOT ?>/css/bootstrap.min.css?ver=3">
    <script src="<?= WEB_ROOT ?>/js/bootstrap.min.js"></script>

    <!-- Link icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <title><?= !empty($pageTitle) ? $pageTitle : "Account" ?></title>
</head>

<body>
    <main>
        <?php
        if (isset($subData))
            $this->renderView($page, $subData);
        else
            $this->renderView($page) ?>
        </main>

        <script src="<?= WEB_ROOT ?>/js/form.js"></script>
</body>

</html>