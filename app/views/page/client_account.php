<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Link config CSS -->
    <link rel="stylesheet" href="../css/config.css?ver=1">
    <link rel="stylesheet" href="../css/config.css?ver=1">

    <!-- Link My CSS -->
    <link rel="stylesheet" href="../css/form.css?ver=2">

    <!-- Link Boostrap  -->
    <link rel="stylesheet" href="../css/bootstrap.min.css?ver=3">
    <script src="../js/bootstrap.min.js"></script>

    <!-- Link icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <title><?= !empty($pageTitle) ? $pageTitle : "Account"?></title>
</head>

<body>
    <main>
        <?php 
        $this->renderView($page, $subData) ?>
    </main>

    <script src="../js/form.js"></script>
</body>

</html>