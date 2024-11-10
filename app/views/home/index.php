<?php $this->layout('shared/layouts/default', ['title' => 'Trang chủ']); ?>

<?php $this->start('style'); ?>
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/shared.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/home.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/post.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/story.css?ver=<?= time() ?>">
<?php $this->stop(); ?>

<?php $this->start('script'); ?>
<script src="<?= WEB_ROOT ?>js/shared.js?ver=<?= time() ?>"></script>
<script src="<?= WEB_ROOT ?>js/home.js?ver=<?= time() ?>"></script>
<script src="<?= WEB_ROOT ?>js/story.js?ver=<?= time() ?>"></script>
<script src="<?= WEB_ROOT ?>js/post.js?ver=<?= time() ?>"></script>
<?php $this->stop(); ?>

<?php $this->start('page'); ?>
<?= $this->insert('shared/partials/header', [
    'my_profile' => $my_profile,
    'my_friend' => $my_friend,
    'search_result' => $search_result,
    'search_recent' => $search_recent,
    'search_fav' => $search_fav
]) ?>
<main class="main-block container-fluid">
    <div class="main-row row">
        <div class="main-left-grid d-none d-xl-flex col-xl-3  d-none d-lg-flex col-lg-4 col-xl-3">
            <div class="main-left-container">
                <div class="main-left__menu">
                    <?= $this->insert('home/filter') ?>
                </div>
            </div>
        </div>

        <div class="main-mid-grid col-12 col-lg-8 col-xl-6">
            <div class="main-mid-container">
                <div class="main-mid__story">
                    <div class="story__btn-left story__scroll-btn">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                            <path
                                d="M14.791 5.207 8 12l6.793 6.793a1 1 0 1 1-1.415 1.414l-7.5-7.5a1 1 0 0 1 0-1.414l7.5-7.5a1 1 0 1 1 1.415 1.414z">
                            </path>
                        </svg>
                    </div>
                    <div class="story__btn-right story__scroll-btn">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                            <path
                                d="M9.209 5.207 16 12l-6.791 6.793a1 1 0 1 0 1.415 1.414l7.5-7.5a1 1 0 0 0 0-1.414l-7.5-7.5a1 1 0 1 0-1.415 1.414z">
                            </path>
                        </svg>
                    </div>
                    <?= $this->insert('home/story',['my_profile' => $my_profile, 'stories' => $stories]) ?>
                </div>

                <div class="main-mid__post">
                    <?= $this->insert('home/partials/post', ['posts' => $posts, 'my_profile' => $my_profile]) ?>
                </div>
            </div>
        </div>

        <div class="main-right-grid d-none d-xl-flex col-xl-3">
            <div class="main-right-container d-none">
                <div class="main-right__menu">
                    <div class="main-right__header d-flex justify-content-end">
                        <div class="flex-grow-1">Người liên hệ</div>
                        <div class="flex-grow-1">
                            <i class="bi bi-search me-3"></i>
                            <i class="bi bi-three-dots me-5"></i>
                        </div>
                    </div>
                    <?= $this->insert('home/contact') ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->insert('shared/partials/footer') ?>
<?php $this->stop(); ?>