<?php $this->layout('shared/layouts/default', ['title' => 'Tìm kiếm']); ?>

<?php $this->start('style'); ?>
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/shared.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/home.css?ver=<?= time() ?>">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/post.css?ver=<?= time() ?>">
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
    'search_fav' => $search_fav,
    'my_qrcode' => $my_qrcode,
]) ?>
<main class="main-block container-fluid">
    <div class="main-row row">
        <div class="main-left-grid col-12 col-sm-5 col-lg-4 col-xl-3">
            <div class="main-left-container">
                <div class="main-left__header">
                    <div class="main-left__heading">
                        <a class="icon-box rounded-circle" href="<?= $_SERVER['HTTP_REFERER'] ?? '/home' ?>">
                            <i class="fa-solid fa-arrow-left fs-5"></i>
                        </a>
                        <p>Kết quả tìm kiếm</p>
                    </div>
                </div>
                <div class="main-left__menu">
                    <div class="main-left__content">
                        <?php if (!empty($results)): ?>
                            <ul>
                                <?php foreach ($results as $user): ?>
                                    <li class="position-relative">
                                        <div class="main-left__result" src="/profile/<?= $user['user_id'] ?>">
                                            <img class="rounded-circle" src="<?= WEB_ROOT . $user['avatar'] ?? '' ?>" alt="">
                                            <span>
                                                <p><?= e($user['name']) ?></p>
                                                <?php if (isset($my_friend[$user['user_id']])): ?>
                                                    <p>Bạn bè</p>
                                                <?php else: ?>
                                                    <p>Người lạ</p>
                                                <?php endif; ?>
                                            </span>
                                            <div class="icon-box rounded-circle">
                                                <i class="bi bi-caret-right-fill fs-5"></i>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="my-auto mx-auto d-sm-none text-center">
                                <i class="bi bi-x-square"></i>
                                <p class="fs-5">Không tìm thấy kết quả nào.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-mid-grid d-none d-sm-flex col-sm-7 col-lg-8 col-xl-9 px-0 gx-0">
            <iframe class="hide" src="" frameborder="0" title="profile"></iframe>
            <div class="main-mid-container">
                <div class="main-mid-inner">
                    <?php if (empty($results)): ?>
                        <div class="main-mid-content" id="main-mid-content-1">
                            <i class="bi bi-x-square"></i>
                            <p>Không tìm thấy kết quả nào.</p>
                        </div>
                    <?php else: ?>
                        <div class="main-mid-content" id="main-mid-content-2">
                            <i class="bi bi-person-bounding-box"></i>
                            <p>Chọn tên của người mà bạn muốn xem trước trang cá nhân.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->insert('shared/partials/footer') ?>
<?php $this->stop(); ?>