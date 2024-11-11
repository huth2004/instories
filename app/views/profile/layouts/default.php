<?php $this->layout('shared/layouts/default', ['title' => $title]) ?>

<?php $this->start('style'); ?>
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/shared.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/profile.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/post.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/story.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/friendList.css?ver=<?= time() ?>">
<?php $this->stop(); ?>

<?php $this->start('script'); ?>
<script src="<?= WEB_ROOT ?>js/shared.js?ver=<?= time() ?>"></script>
<script src="<?= WEB_ROOT ?>js/profile.js?ver=<?= time() ?>"></script>
<script src="<?= WEB_ROOT ?>js/friend.js?ver=<?= time() ?>"></script>
<script src="<?= WEB_ROOT ?>js/post.js?ver=<?= time() ?>"></script>
<script src="<?= WEB_ROOT ?>js/story.js?ver=<?= time() ?>"></script>
<?php $this->stop(); ?>

<?php $this->start('page'); ?>
<?= $this->insert('shared/partials/header', [
    'my_friend' => $my_friend,
    'my_profile' => $my_profile,
    'search_result' => $search_result,
    'search_recent' => $search_recent,
    'search_fav' => $search_fav,
    'my_qrcode' => $my_qrcode,
]) ?>
<?= $this->section('main') ?>
<?= $this->insert('shared/partials/footer') ?>
<?php $this->stop(); ?>