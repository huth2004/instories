<?php
$this->layout("shared/layouts/default", ["title" => $pageTitle]) ?>

<?php $this->start("style") ?>
<!-- Link My CSS -->
<link rel="stylesheet" href="<?= WEB_ROOT ?>/css/auth.css?ver=2">
<?php $this->end() ?>

<?php $this->start("page") ?>
<main>
    <?php
    if (isset($subData))
        $this->insert($page, $subData);
    else
        $this->insert($page) ?>
    </main>

<?php $this->stop() ?>

<?php $this->start("script") ?>
<script src="<?= WEB_ROOT ?>/js/form.js"></script>
<?php $this->end() ?> 