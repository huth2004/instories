<?php $this->layout('shared/layouts/default', ['title' => $title]) ?>

<?php $this->start('style'); ?>
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/shared.css?ver=3.0">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/profile.css?ver=1.9">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/post.css?ver=1.5">
<?php $this->stop(); ?>

<?php $this->start('script'); ?>

<script src="<?=WEB_ROOT?>js/shared.js?ver=2.6"></script>
<script src="<?= WEB_ROOT ?>js/profile.js?ver=1.62"></script>
<script src="<?= WEB_ROOT ?>js/friend.js?ver=2.6"></script>
<script src="<?= WEB_ROOT ?>js/post.js"></script>
<?php $this->stop(); ?>

<?php $this->start('page'); ?>
<?= $this->insert('shared/partials/header', [
    'my_friend' => $my_friend,
    'my_profile' => $my_profile,
    'search_result' => $search_result,
    'search_recent' => $search_recent,
    'search_fav' => $search_fav
]) ?>
<?= $this->section('main') ?>
<?= $this->insert('shared/partials/footer') ?>
<?php $this->stop(); ?>