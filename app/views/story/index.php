<?php $this->layout('shared/layouts/default', ['title' => 'Story']); ?>

<?php $this->start('style'); ?>
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/shared.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/home.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/post.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/story.css?ver=<?= time() ?>">
<?php $this->stop(); ?>

<?php $this->start('script'); ?>
<script src="<?= WEB_ROOT ?>js/shared.js?ver=<?= time() ?>"></script>
<script src="<?= WEB_ROOT ?>js/home.js?ver=<?= time() ?>"></script>
<script src="<?= WEB_ROOT ?>js/post.js?ver=<?= time() ?>"></script>
<?php $this->stop(); ?>

<?php $this->start('page'); ?>
<?= $this->insert('shared/partials/header', [
    'my_profile' => $my_profile,
    'my_friend' => $my_friend,
    'search_result' => $search_result,
    'search_recent' => $search_recent,
    'search_fav' => $search_fav,
    'my_qrcode' => $my_qrcode,
]) ?>

<main>
    <div class="d-flex justify-content-center align-items-center position-relative" style="height: 100%;margin-top:5.25rem">
        <div class="story-card" style="height: 40.8rem; width:24rem">
            <img class="story__img" src="<?= WEB_ROOT . $story['media_url'] ?>" alt="">
            <a href="/profile/<?= $story['user_id'] ?>">
                <div class="story__avt" style="height: 3rem; width: 3rem; left:0.6rem; top: 0.5rem">
                    <img class="rounded-circle" src="<?= WEB_ROOT . $story['author_avatar'] ?>" alt="">
                </div>
                <div class="story__txt position-absolute"
                    style="top:-0.9rem; left:3rem; font-size: 1.0625rem; font-weight: 600">
                    <?= e($story['author_name']) ?>
                </div>
                <div class="story__txt position-absolute" style="top:0.4rem; left:3.1rem">
                    <?= e(timeAgo($story['created_at'])) ?>
                </div>
            </a>
            <a href="<?= $_SERVER['HTTP_REFERER'] ?? '/home' ?>" class="position-absolute"
                style="top:1.1rem; right:0.8rem"><i class="fa-solid fa-xmark fs-3"></i></a>
        </div>
    </div>
</main>

<?= $this->insert('shared/partials/footer') ?>
<?php $this->stop(); ?>