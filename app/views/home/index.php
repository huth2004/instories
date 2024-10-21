<?php $this->layout('layouts/default', ['title' => 'Trang chủ']); ?>

<?php $this->start('style'); ?>
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/header-footer.css">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/home.css">
<link rel="stylesheet" href="<?= WEB_ROOT ?>css/post.css">
<?php $this->stop(); ?>

<?php $this->start('script'); ?>
<script src="<?= WEB_ROOT ?>js/header-footer.js"></script>
<script src="<?= WEB_ROOT ?>js/home.js"></script>
<script src="<?= WEB_ROOT ?>js/post.js"></script>
<?php $this->stop(); ?>

<?php $this->start('page'); ?>
<?= $this->insert('partials/header') ?>
<main class="main-block container-fluid">
    <div class="main-row row">
        <div class="main-left-grid d-none d-xl-flex col-xl-3">
            <div class="main-left-container">
                <div class="main-left__menu">
                    <div>
                        <button class="main-left__header dropdown-toggle" type="button" data-bs-toggle="collapse"
                            data-bs-target="#main-left__collapse-1" aria-expanded="false"
                            aria-controls="collapseExample">
                            Danh mục
                        </button>
                        <ul class="main-left__collapse dropdown-menu" id="main-left__collapse-1">
                            <li class="main-left__item dropdown-item active"><i
                                    class="bi bi-calendar2-week me-3"></i>Mới nhất</li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-calendar2-check me-3"></i>Đã
                                xem
                            </li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-calendar2-plus me-3"></i>Của
                                tôi
                            </li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-calendar-heart me-3"></i>Yêu
                                thích
                            </li>
                        </ul>
                    </div>

                    <div>
                        <button class="main-left__header dropdown-toggle" type="button" data-bs-toggle="collapse"
                            data-bs-target="#main-left__collapse-2" aria-expanded="false"
                            aria-controls="collapseExample">
                            Thể loại
                        </button>
                        <ul class="main-left__collapse dropdown-menu" id="main-left__collapse-2">
                            <li class="main-left__item dropdown-item active"><i
                                    class="bi bi-ui-checks-grid me-3"></i>Tất cả</li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-card-text me-3"></i>Văn bản
                            </li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-image me-3"></i>Hình ảnh</li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-play-btn me-3"></i>Video</li>
                        </ul>
                    </div>

                    <div>
                        <button class="main-left__header">Lối tắt<i
                                class="bi bi-plus-circle-fill fs-5 ms-3"></i></button>
                        <ul class="main-left__collapse dropdown-menu show">
                            <li class="main-left__item dropdown-item"><i class="bi bi-pin-angle-fill me-3"></i>Lối
                                tắt 1</li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-pin-angle-fill me-3"></i>Lối
                                tắt 2</li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-pin-angle-fill me-3"></i>Lối
                                tắt 3</li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-pin-angle-fill me-3"></i>Lối
                                tắt 4</li>
                            <li class="main-left__item dropdown-item"><i class="bi bi-pin-angle-fill me-3"></i>Lối
                                tắt 5</li>
                        </ul>
                    </div>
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
                    <div class="story-container">
                        <div class="story-card">
                            <img class="story__img" src="../images/avatar/user.jpg" alt="">
                            <div class="story__add icon-box">
                                <i class="bi bi-plus-lg"></i>
                            </div>
                            <div class="story__txt">Tạo tin</div>
                        </div>
                        <div class="story-card">
                            <img class="story__img" src="../images/avatar/user.jpg" alt="">
                            <div class="story__avt story__avt--new">
                                <img class="rounded-circle" src="../images/avatar/user.jpg" alt="">
                            </div>
                            <div class="story__txt">User 1</div>
                        </div>
                        <div class="story-card">
                            <img class="story__img" src="../images/avatar/user.jpg" alt="">
                            <div class="story__avt">
                                <img class="rounded-circle" src="../images/avatar/user.jpg" alt="">
                            </div>
                            <div class="story__txt">User 2</div>
                        </div>
                        <div class="story-card">
                            <img class="story__img" src="../images/avatar/user.jpg" alt="">
                            <div class="story__avt">
                                <img class="rounded-circle" src="../images/avatar/user.jpg" alt="">
                            </div>
                            <div class="story__txt">User 3</div>
                        </div>
                        <div class="story-card">
                            <img class="story__img" src="../images/avatar/user.jpg" alt="">
                            <div class="story__avt">
                                <img class="rounded-circle" src="../images/avatar/user.jpg" alt="">
                            </div>
                            <div class="story__txt">User 4</div>
                        </div>
                        <div class="story-card">
                            <img class="story__img" src="../images/avatar/user.jpg" alt="">
                            <div class="story__avt">
                                <img class="rounded-circle" src="../images/avatar/user.jpg" alt="">
                            </div>
                            <div class="story__txt">User 5</div>
                        </div>
                        <div class="story-card">
                            <img class="story__img" src="../images/avatar/user.jpg" alt="">
                            <div class="story__avt">
                                <img class="rounded-circle" src="../images/avatar/user.jpg" alt="">
                            </div>
                            <div class="story__txt">User 6</div>
                        </div>
                        <div class="story-card">
                            <img class="story__img" src="../images/avatar/user.jpg" alt="">
                            <div class="story__avt">
                                <img class="rounded-circle" src="../images/avatar/user.jpg" alt="">
                            </div>
                            <div class="story__txt">User 7</div>
                        </div>
                        <div class="story-card">
                            <img class="story__img" src="../images/avatar/user.jpg" alt="">
                            <div class="story__avt">
                                <img class="rounded-circle" src="../images/avatar/user.jpg" alt="">
                            </div>
                            <div class="story__txt">User 8</div>
                        </div>
                    </div>
                </div>

                <div class="main-mid__post">
                    <div class="post-container">
                        <div class="post-card">
                            <div class="post__header">
                                <div class="post__info">
                                    <img class="post__avt rounded-circle" src="../images/avatar/user.jpg" alt="">
                                    <div class="post__upload">
                                        <p>Xin chào, bạn đang nghĩ gì thế?</p>
                                    </div>
                                </div>
                            </div>
                            <div class="post__footer">
                                <div class="post__option">
                                    <div class="post__item">
                                        <i class="bi bi-card-text me-2 fs-3 text-primary"></i>
                                        <span>Bài viết</span>
                                    </div>
                                    <div class="post__item">
                                        <i class="bi bi-image me-2 fs-3 text-success"></i>
                                        <span>Hình ảnh</span>
                                    </div>
                                    <div class="post__item">
                                        <i class="bi bi-play-btn me-2 fs-3 text-danger"></i>
                                        <span>Video</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="post-card">
                            <div class="post__header">
                                <div class="post__info">
                                    <img class="post__avt rounded" src="../images/avatar/user.jpg" alt="">
                                    <div class="post__detail">
                                        <div class="post__name">Hữu Thọ</div>
                                        <div class="post__status">
                                            <span>5 phút</span>
                                            <span>•</span>
                                            <span><i class="bi bi-globe-asia-australia"></i></span>
                                        </div>
                                    </div>
                                    <div class="post__more rounded-circle icon-box">
                                        <i class="bi bi-three-dots"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="post__content">
                                Đây là dự án Công nghệ web xây dựng bằng HTML, CSS, JS, PHP, MySQL, Bootstrap.
                            </div>
                            <div class="post__footer">
                                <div class="post__btn">
                                    <div class="post__like bg-succes">
                                        <i class="fa-regular fa-heart fs-4"></i>
                                        <p>99</p>
                                    </div>
                                    <div class="post__cmt bg-dange">
                                        <i class="fa-regular fa-comment fa-flip-horizontal fs-4"></i>
                                        <p>99</p>
                                    </div>
                                    <div class="post__share bg-warnin">
                                        <i class="fa-regular fa-paper-plane fs-5"></i>
                                        <p>99</p>
                                    </div>
                                </div>
                                <div class="post__view">
                                    <i class="bi bi-eye-fill fs-6"></i>
                                    <p>99 views</p>
                                </div>
                            </div>
                        </div>

                        <div class="post-card">
                            <div class="post__header">
                                <div class="post__info">
                                    <img class="post__avt rounded" src="../images/avatar/user.jpg" alt="">
                                    <div class="post__detail">
                                        <div class="post__name">Hữu Thọ</div>
                                        <div class="post__status">
                                            <span>5 phút</span>
                                            <span>•</span>
                                            <span><i class="bi bi-globe-asia-australia"></i></span>
                                        </div>
                                    </div>
                                    <div class="post__more rounded-circle icon-box">
                                        <i class="bi bi-three-dots"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="post__content">
                                Đây là dự án Công nghệ web xây dựng bằng HTML, CSS, JS, PHP, MySQL, Bootstrap.
                            </div>
                            <div class="post__media">
                                <img class="post__img" src="../images/avatar/user.jpg" alt="">
                            </div>
                            <div class="post__footer">
                                <div class="post__btn">
                                    <div class="post__like bg-succes">
                                        <i class="fa-regular fa-heart fs-4"></i>
                                        <p>99</p>
                                    </div>
                                    <div class="post__cmt bg-dange">
                                        <i class="fa-regular fa-comment fa-flip-horizontal fs-4"></i>
                                        <p>99</p>
                                    </div>
                                    <div class="post__share bg-warnin">
                                        <i class="fa-regular fa-paper-plane fs-5"></i>
                                        <p>99</p>
                                    </div>
                                </div>
                                <div class="post__view">
                                    <i class="bi bi-eye-fill fs-6"></i>
                                    <p>99 views</p>
                                </div>
                            </div>
                        </div>

                        <div class="post-card">
                            <div class="post__header">
                                <div class="post__info">
                                    <img class="post__avt rounded" src="../images/avatar/user.jpg" alt="">
                                    <div class="post__detail">
                                        <div class="post__name">Hữu Thọ</div>
                                        <div class="post__status">
                                            <span>5 phút</span>
                                            <span>•</span>
                                            <span><i class="bi bi-globe-asia-australia"></i></span>
                                        </div>
                                    </div>
                                    <div class="post__more rounded-circle icon-box">
                                        <i class="bi bi-three-dots"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="post__content">
                                Đây là dự án Công nghệ web xây dựng bằng HTML, CSS, JS, PHP, MySQL, Bootstrap.
                            </div>
                            <div class="post__media">
                                <video class="post__video" src="../videos/boostrap.mp4" controls></video>
                            </div>
                            <div class="post__footer">
                                <div class="post__btn">
                                    <div class="post__like bg-succes">
                                        <i class="fa-regular fa-heart fs-4"></i>
                                        <p>99</p>
                                    </div>
                                    <div class="post__cmt bg-dange">
                                        <i class="fa-regular fa-comment fa-flip-horizontal fs-4"></i>
                                        <p>99</p>
                                    </div>
                                    <div class="post__share bg-warnin">
                                        <i class="fa-regular fa-paper-plane fs-5"></i>
                                        <p>99</p>
                                    </div>
                                </div>
                                <div class="post__view">
                                    <i class="bi bi-eye-fill fs-6"></i>
                                    <p>99 views</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-right-grid bg-primary d-none d-lg-flex col-lg-4 col-xl-3">
            <div class="main-right-container">
                <div class="main-right__menu">
                    <div class="main-right__header d-flex justify-content-end">
                        <div class="flex-grow-1">Người liên hệ</div>
                        <div class="flex-grow-1">
                            <i class="bi bi-search me-3"></i>
                            <i class="bi bi-three-dots me-5"></i>
                        </div>
                    </div>
                    <ul>
                        <li>
                            <a class="d-flex justify-content-center" href="#">
                                <img class="rounded-circle"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <p>Thanh Phúc</p>
                            </a>
                        </li>
                        <li>
                            <a class="d-flex justify-content-center" href="#">
                                <img class="rounded-circle"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <p>Thanh Phúc</p>
                            </a>
                        </li>
                        <li>
                            <a class="d-flex justify-content-center" href="#">
                                <img class="rounded-circle"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <p>Thanh Phúc</p>
                            </a>
                        </li>
                        <li>
                            <a class="d-flex justify-content-center" href="#">
                                <img class="rounded-circle"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <p>Thanh Phúc</p>
                            </a>
                        </li>
                        <li>
                            <a class="d-flex justify-content-center" href="#">
                                <img class="rounded-circle"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <p>Thanh Phúc</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->insert('partials/footer') ?>
<?php $this->stop(); ?>