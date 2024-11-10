<?php
$urlArr = array_values(array_filter(explode('/', $_SERVER['PATH_INFO'])));
if(!isset($urlArr[1])||is_numeric($urlArr[1])){
    $page = 'profile';
}
else{
    $page = $urlArr[1];
}
?>
<div class="profile__nav" data-nav-fixed="false">
    <div class="profile__nav__user" onclick='scrollToTop()'>
        <img src="<?= WEB_ROOT . $profile['avatar'] ?>" alt="">
        <p><?= e($profile['name']) ?></p>
    </div>
    <div class="profile__nav__tab <?= ($page == 'profile') ? 'profile__nav__tab--active' : '' ?>"><a href="/profile/<?= $profile['user_id'] ?>">Tất cả</a></div>
    <div class="profile__nav__tab <?= ($page == 'about') ? 'profile__nav__tab--active' : '' ?>"><a href="/profile/about/<?= $profile['user_id'] ?>">Giới thiệu</a></div>
    <div class="profile__nav__tab <?= ($page == 'friend') ? 'profile__nav__tab--active' : '' ?>"><a href="/profile/friend/<?= $profile['user_id'] ?>">Bạn bè</a></div>
    <div class="profile__nav__tab profile__nav__tab--hide <?= ($page == 'story') ? 'profile__nav__tab--active' : '' ?>"><a href="/profile/story/<?= $profile['user_id'] ?>">Story</a></div>
    <div class="profile__nav__tab profile__nav__tab--hide <?= ($page == 'image') ? 'profile__nav__tab--active' : '' ?>"><a href="/profile/image/<?= $profile['user_id'] ?>">Hình ảnh</a></div>
    <div class="profile__nav__tab profile__nav__tab--hide <?= ($page == 'video') ? 'profile__nav__tab--active' : '' ?>"><a href="/profile/video/<?= $profile['user_id'] ?>">Video</a></div>
    <div class="profile__nav__tab">
        <div class="dropdown">
            <div class="dropdown-toggle" id="profile__more-btn" data-bs-toggle="dropdown">Xem thêm</div>
            <div class="dropdown-toggle hide" id="profile__more-btn" data-bs-toggle="dropdown"></div>
            <ul class="dropdown-menu" aria-labelledby="profile__more-btn">
                <li><a class="dropdown-item" href="/profile/story/<?= $profile['user_id'] ?>">Story</a></li>
                <li><a class="dropdown-item" href="/profile/image/<?= $profile['user_id'] ?>">Hình ảnh</a></li>
                <li><a class="dropdown-item" href="/profile/video/<?= $profile['user_id'] ?>">Video</a></li>
            </ul>
        </div>
    </div>
    <div class="profile__more icon-box"><i class="bi bi-three-dots"></i></div>
</div>