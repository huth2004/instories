<?php $this->layout('layouts/default', ['title' => 'Trang cá nhân']) ?>

<?php $this->start('page') ?>

<?= $this->insert('partials/header',['title' => 'Trang cá nhân']) ?>
<main>
    <div class="profile">
        <div class="profile__header">
            <div class="profile__inner profile__inner--header">
                <div class="profile__cover">
                    <img src="../images/avatar/user.jpg" alt="">
                    <button aria-label="add-cover">
                        <i class="bi bi-camera-fill fs-6"></i>
                        <p class="d-none d-md-flex">Thêm ảnh bìa</p>
                    </button>
                </div>
                <div class="profile__info">
                    <div class="profile__avt">
                        <img src="../images/avatar/user.jpg" alt=""></img>
                        <button aria-label="add-avt">
                            <i class="bi bi-camera-fill fs-6"></i>
                        </button>
                    </div>
                    <div class="profile__desc">
                        <h1 class="profile__name">Hữu Thọ</h1>
                        <div class="profile__friend">
                            <a class="profile__detail profile__detail--friend" href="#">100 người bạn</a>
                            <div class="profile__list profile__list--friend">
                                <div class="icon-box"><i class="bi bi-three-dots"></i></div>
                                <img class="profile__friend-item"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <img class="profile__friend-item"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <img class="profile__friend-item"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <img class="profile__friend-item"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <img class="profile__friend-item"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <img class="profile__friend-item"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                                <img class="profile__friend-item"
                                    src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                    alt="">
                            </div>
                        </div>
                    </div>
                    <div class="profile__action">
                        <button class="profile__btn profile__btn--primary btn">
                            <i class="bi bi-plus-lg fs-6 me-2"></i>
                            Thêm vào tin
                        </button>
                        <button class="profile__btn profile__btn--secondary btn">
                            <i class="bi bi-pencil-fill fs-6 me-2"></i>
                            Chỉnh sửa trang cá nhân
                        </button>

                        <!-- <button class="profile__btn profile__btn--primary btn">
                                <i class="bi bi-person-plus-fill fs-5 me-2"></i>
                                Thêm bạn bè
                            </button>
                            <button class="profile__btn profile__btn--secondary btn">
                                <i class="bi bi-messenger fs-6 me-2"></i>
                                 Nhắn tin
                            </button> -->

                        <!-- <button class="profile__btn profile__btn--primary btn">
                                <i class="bi bi-person-x-fill fs-5 me-2"></i>
                                Hủy lời mời
                            </button>
                            <button class="profile__btn profile__btn--secondary btn">
                                <i class="bi bi-messenger fs-6 me-2"></i>
                                 Nhắn tin
                            </button> -->

                        <!-- <button class="profile__btn profile__btn--secondary btn">
                                <i class="bi bi-person-check-fill fs-5 me-2"></i>
                                Bạn bè
                            </button>
                            <button class="profile__btn profile__btn--primary btn">
                                <i class="bi bi-messenger fs-6 me-2"></i>
                                 Nhắn tin
                            </button> -->

                        <!-- <button class="profile__btn profile__btn--primary btn">
                                <i class="bi bi-person-check-fill fs-5 me-2"></i>
                                Chấp nhận
                            </button>
                            <button class="profile__btn profile__btn--secondary btn">
                                <i class="bi bi-messenger fs-6 me-2"></i>
                                 Nhắn tin
                            </button> -->
                    </div>
                </div>
                <div class="profile__nav" data-nav-fixed="false">
                    <div class="profile__nav__user" onclick='scrollToTop()'>
                        <img src="../images/avatar/user.jpg" alt="">
                        <p>Hữu Thọ</p>
                    </div>
                    <div class="profile__nav__tab profile__nav__tab--active"><a href="#">Bài viết</a></div>
                    <div class="profile__nav__tab"><a href="#">Giới thiệu</a></div>
                    <div class="profile__nav__tab"><a href="#">Bạn bè</a></div>
                    <div class="profile__nav__tab profile__nav__tab--hide"><a href="#">Văn bản</a></div>
                    <div class="profile__nav__tab profile__nav__tab--hide"><a href="#">Hình ảnh</a></div>
                    <div class="profile__nav__tab profile__nav__tab--hide"><a href="#">Video</a></div>
                    <div class="profile__nav__tab">
                        <div class="dropdown">
                            <div class="dropdown-toggle" id="profile__more-btn" data-bs-toggle="dropdown">
                                Xem thêm
                            </div>
                            <ul class="dropdown-menu" aria-labelledby="profile__more-btn">
                                <li><a class="dropdown-item" href="#">Ảnh</a></li>
                                <li><a class="dropdown-item" href="#">Video</a></li>
                                <li><a class="dropdown-item" href="#">Sự kiện</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="profile__more icon-box"><i class="bi bi-three-dots"></i></div>
                </div>
            </div>
        </div>
        <div class="profile__content">
            <div class="profile__inner profile__inner--content">
                <div class="profile__overview">
                    <div class="profile__card profile__card--intro">
                        <div class="profile__card__header">
                            <div class="profile__card__heading">
                                Giới thiệu
                            </div>
                        </div>
                        <div class="profile__card__content">
                            <div class="profile__card__txt text-center">Hello World</div>
                            <div class="profile__card__btn">Chỉnh sửa tiểu sử</div>
                            <div class="profile__card__txt"><i class="bi bi-house-door-fill me-2"></i>Sống tại
                                <b>Cần
                                    Thơ</b> (thành phố)
                            </div>
                            <div class="profile__card__txt"><i class="bi bi-person-square me-2"></i>Giới tính:
                                <b>Nam</b>
                                - Năm sinh: <b>2004</b>
                            </div>
                            <div class="profile__card__txt"><i class="bi bi-clock-fill me-2"></i>Tham gia vào
                                <b>Tháng 10
                                    năm 2024</b>
                            </div>
                            <div class="profile__card__btn">Chỉnh sửa chi tiết</div>
                        </div>
                    </div>
                    <div class="profile__card profile__card--friend">
                        <div class="profile__card__header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="profile__card__heading">Bạn bè</div>
                                <div class="profile__card__action">Xem tất cả bạn bè</div>
                            </div>
                            <div class="profile__card__detail">100 người bạn</div>
                        </div>
                        <div class="profile__card__content container-fluid gx-0 gy-0">
                            <div class="row gx-0">
                                <div class="col">
                                    <img src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                        alt="">
                                    <div class="profile__card__txt">Thanh Phúc</div>
                                </div>
                                <div class="col">
                                    <img src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                        alt="">
                                    <div class="profile__card__txt">Thanh Phúc</div>
                                </div>
                                <div class="col">
                                    <img src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                        alt="">
                                    <div class="profile__card__txt">Thanh Phúc</div>
                                </div>
                            </div>
                            <div class="row gx-0">
                                <div class="col">
                                    <img src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                        alt="">
                                    <div class="profile__card__txt">Thanh Phúc</div>
                                </div>
                                <div class="col">
                                    <img src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                        alt="">
                                    <div class="profile__card__txt">Thanh Phúc</div>
                                </div>
                                <div class="col">
                                    <img src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                        alt="">
                                    <div class="profile__card__txt">Thanh Phúc</div>
                                </div>
                            </div>
                            <div class="row gx-0">
                                <div class="col">
                                    <img src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                        alt="">
                                    <div class="profile__card__txt">Thanh Phúc</div>
                                </div>
                                <div class="col">
                                    <img src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                        alt="">
                                    <div class="profile__card__txt">Thanh Phúc</div>
                                </div>
                                <div class="col">
                                    <img src="../images/avatar_test/301219854_824132862291135_6929678396106962877_n.jpg"
                                        alt="">
                                    <div class="profile__card__txt">Thanh Phúc</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="profile__post">
                    <div class="post-container">
                        <div class="post-container">
                            <div class="profile__card">
                                <div class="profile__card__header">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="profile__card__heading">Bài viết</div>
                                        <div class="profile__card__option">
                                            <div class="profile__card__btn my-0 px-3">
                                                <i class="bi bi-sliders"></i>
                                                Bộ lọc
                                            </div>
                                            <div class="profile__card__btn my-0 px-3">
                                                <i class="bi bi-gear-fill"></i>
                                                Quản lý bài viết
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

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
        </div>
</main>
<?= $this->insert('partials/footer',['title' => 'Trang cá nhân']) ?>

<?php $this->stop() ?>
