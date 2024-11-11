<?php
$this->layout("shared/layouts/default", ["title" => $pageTitle]) ?>

<?php $this->start("style") ?> 
<!-- My CSS -->
<link rel="stylesheet" href="<?= WEB_ROOT ?>/css/setting.css">
<link rel="stylesheet" href="<?= WEB_ROOT ?>/css/shared.css">
<?php $this->end() ?>

<?php $this->start("page") ?>
<?=
    $this->insert("shared/partials/header", [
        'my_friend' => $my_friend,
        'my_profile' => $my_profile,
        'search_result' => $search_result,
        'search_recent' => $search_recent,
        'search_fav' => $search_fav,
        'my_qrcode' => $my_qrcode,
    ]) ?>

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

<?=
    $this->insert("shared/partials/footer") ?>
<?php $this->stop() ?>

<?php $this->start("script") ?>
<script src="<?= WEB_ROOT ?>/js/shared.js?ver=2"></script>
<script src="<?= WEB_ROOT ?>/js/formConfirm.js?ver=3"></script>
<script src="<?= WEB_ROOT ?>/js/form.js?ver=4"></script>
<?php $this->end() ?>
</body>

</html>