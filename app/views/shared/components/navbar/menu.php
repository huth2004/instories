<?php
$urlArr = array_values(array_filter(explode('/', $_SERVER['PATH_INFO'])));
$page = $urlArr[0];
?>
<div class="nav__content nav__content--flex">
    <div class="nav__tab nav__tab--home <?= ($page == 'home') ? 'nav__tab--active' : '' ?>" data-bs-toggle="tooltip"
        data-bs-placement="bottom" title="Trang chủ">
        <a href="/home"><i class="fa-solid fa-house"></i></a>
    </div>
    <div class="nav__tab nav__tab--friend <?= ($page == 'friend') ? 'nav__tab--active' : '' ?>" data-bs-toggle="tooltip"
        data-bs-placement="bottom" title="Bạn bè">
        <a href="/friend"><i class="bi bi-people-fill"></i></a>
    </div>
    <div class="nav__tab nav__tab--profile <?= ($page == 'profile') ? 'nav__tab--active' : '' ?>"
        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Trang cá nhân">
        <a href="/profile"><i class="bi bi-person-circle"></i></a>
    </div>
    <div class="nav__tab nav__tab--like <?= ($page == 'like') ? 'nav__tab--active' : '' ?>" data-bs-toggle="tooltip"
        data-bs-placement="bottom" title="Yêu thích">
        <a href="/like"><i class="bi bi-heart-fill"></i></a>
    </div>
    <div class="nav__tab nav__tab--menu <?= ($page == 'setting') ? 'nav__tab--active' : '' ?>" data-bs-toggle="tooltip"
        data-bs-placement="bottom" title="Cài đặt">
        <a href="/setting"><i class="bi bi-grid-3x3-gap-fill"></i></a>
    </div>
</div>