<?php $this->layout('shared/layouts/default', ['title' => 'Yêu thích']); ?>

<?php $this->start('style'); ?>
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/shared.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/home.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/post.css?ver=<?= time() ?>">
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

<main class="main-block container-fluid">
    <div class="main-mid-grid col-12 offset-0 col-lg-8 offset-lg-2 col-xl-6 offset-xl-3 px-0">
        <div class="main-mid-container">
            <div class="main-mid__post">
                <div class="post-container">
                    <?php if (!empty($posts)): ?>
                        <?php foreach ($posts as $post): ?>
                            <?= $this->insert('shared/components/post/view', ['post' => $post]) ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="height: 70vh; display: flex; flex-direction: column;
                                    justify-content: center; align-items: center">
                            <i class="fa-solid fa-heart mb-2" style="color: var(--font-color); font-size: 4rem"></i>
                            <p class="fs-3">Danh sách yêu thích trống
                            </p>
                        </div>
                    <?php endif; ?>

                    <?= $this->insert('shared/components/post/comment') ?>
                    <?= $this->insert('shared/components/post/share', ['my_profile' => $my_profile]) ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?= $this->insert('shared/partials/footer') ?>
<?php $this->stop(); ?>