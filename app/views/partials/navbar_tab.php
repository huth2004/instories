<div class="nav__content nav__content--flex">
    <div class="nav__tab nav__tab--home <?= ($title == 'Trang chủ') ? 'nav__tab--active' : '' ?>"
        data-bs-toggle="tooltip" data-bs-placement="top" title="Trang chủ">
        <a href="/home"><i class="fa-solid fa-house"></i></a>
    </div>
    <div class="nav__tab nav__tab--friend <?= ($title == 'Bạn bè') ? 'nav__tab--active' : '' ?>"
        data-bs-toggle="tooltip" data-bs-placement="top" title="Bạn bè">
        <a href="/friend"><i class="bi bi-people-fill"></i></a>
    </div>
    <div class="nav__tab nav__tab--profile <?= ($title == 'Trang cá nhân') ? 'nav__tab--active' : '' ?>"
        data-bs-toggle="tooltip" data-bs-placement="top" title="Trang cá nhân">
        <a href="/profile"><i class="bi bi-person-circle"></i></a>
    </div>
    <div class="nav__tab nav__tab--like <?= ($title == 'Yêu thích') ? 'nav__tab--active' : '' ?>"
        data-bs-toggle="tooltip" data-bs-placement="top" title="Yêu thích">
        <a href="/like"><i class="bi bi-heart-fill"></i></a>
    </div>
    <div class="nav__tab nav__tab--menu <?= ($title == 'Menu') ? 'nav__tab--active' : '' ?>"
        data-bs-toggle="tooltip" data-bs-placement="top" title="Menu">
        <a href="/menu"><i class="bi bi-grid-3x3-gap-fill"></i></a>
    </div>
</div>