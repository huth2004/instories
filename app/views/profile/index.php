<?php $this->layout('layouts/default', ['title' => 'Trang cá nhân']) ?>

<?php $this->start('style') ?>
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/header-footer.css">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/profile.css">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/post.css">
<?php $this->stop() ?>

<?php $this->start('script') ?>
<script src="<?= WEB_ROOT ?>js/header-footer.js"></script>
<script src="<?= WEB_ROOT ?>js/profile.js"></script>
<script src="<?= WEB_ROOT ?>js/post.js"></script>
<?php $this->stop() ?>

<?php $this->start('page') ?>
<?= $this->insert('partials/header') ?>
<main>
    <div class="profile">
        <div class="profile__header">
            <div class="profile__inner profile__inner--header">
                <div class="profile__cover">
                    <?= $this->insert('profile/profile_cover') ?>
                </div>
                <div class="profile__info">
                    <?= $this->insert('profile/profile_info') ?>
                </div>
                <div class="profile__nav" data-nav-fixed="false">
                    <?= $this->insert('profile/profile_navbar') ?>
                </div>
            </div>
        </div>
        <div class="profile__content">
            <div class="profile__inner profile__inner--content">
                <div class="profile__overview">
                    <?= $this->insert('profile/profile_overview') ?>
                </div>
                <div class="profile__post">
                    <?= $this->insert('profile/profile_post') ?>
                </div>
            </div>
        </div>
</main>
<?= $this->insert('partials/footer') ?>
<?php $this->stop() ?>