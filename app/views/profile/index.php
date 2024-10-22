<?php $this->layout('layouts/default', ['title' => 'Trang cá nhân']) ?>

<?php $this->start('style') ?>
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/header-footer.css?ver=1">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/profile.css?ver=5">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/post.css?ver=1">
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
                <?= $this->insert('profile/cover',['user' => $user]) ?>
                <?= $this->insert('profile/overview',['user' => $user, 'status' => $status , 'friends' => $friends]) ?>
                <?= $this->insert('profile/navbar') ?>
            </div>
        </div>
        <div class="profile__content">
            <div class="profile__inner profile__inner--content">
                <?= $this->insert('profile/info') ?>
                <div class="profile__post">
                    <div class="profile__card profile__card--post">
                        <div class="profile__card__header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="profile__card__heading">Bài viết</div>
                                <div class="profile__card__option">
                                    <?= $this->insert('profile/filter') ?>
                                    <?= $this->insert('profile/manager') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?= $this->insert('partials/post', []) ?>
                </div>
            </div>
        </div>
</main>
<?= $this->insert('partials/footer') ?>
<?php $this->stop() ?>