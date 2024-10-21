<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Link Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
        integrity="sha384-4LISF5TTJX/fLmGSxO53rV4miRxdg84mZsxmO8Rx5jGtp/LbrixFETvWa5a6sESd" crossorigin="anonymous">

    <!-- Link Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= WEB_ROOT ?>/js/tailwind.config.js"></script>

    <!-- Link  Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= WEB_ROOT ?>/css/config.css">
    <link rel="stylesheet" href="<?= WEB_ROOT ?>/css/header-footer.css">
    <link rel="stylesheet" href="<?= WEB_ROOT ?>/css/setting.css">
    <title><?= !empty($pageTitle) ? $pageTitle : "Cài đặt" ?></title>
</head>

<body>
    <header>

    </header>
    <main>
        <div class="row">
            <?php
            $this->insert("setting/nav");
            if (empty($subData))
                $this->insert($page);
            else
                $this->insert($page, $subData);
            ?>
        </div>
    </main>
    <footer>

    </footer>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= WEB_ROOT ?>/js/config.js"></script>
    <script src="<?= WEB_ROOT ?>/js/header-footer.js"></script>
    <script src="<?= WEB_ROOT ?>/js/validate.js?ver=3"></script>
</body>

</html>