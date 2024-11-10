<div class="nav__img nav__img--user dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
    aria-expanded="false">
    <img class="rounded-circle" src="<?= WEB_ROOT . $my_profile['avatar'] ?>" alt="">
</div>
<ul class="nav__dropdown nav__dropdown--user dropdown-menu" aria-labelledby="dropdownMenuButton1">
    <li>
        <a href="/profile">
            <img class="rounded-circle" src="<?= WEB_ROOT . $my_profile['avatar'] ?>" alt="">
            <p><?= e($my_profile['name']) ?></p>
        </a>
    </li>
    <hr>
    <li>
        <a class="dropdown-item" href="/setting">
            <div class="rounded-circle icon-box">
                <i class="bi bi-gear-fill fs-5"></i>
            </div>
            <span>
                <p>Cài đặt & quyền riêng tư</p>
            </span>
        </a>
    </li>
    <!-- <li>
        <a class="dropdown-item" href="#">
            <div class="rounded-circle icon-box">
                <i class="bi bi-question-circle-fill fs-5"></i>
            </div>
            <span>
                <p>Trợ giúp & hỗ trợ</p>
            </span>
        </a>
    </li> -->
    <li>
        <a>
            <div class="rounded-circle icon-box">
                <i class="bi bi-moon-fill fs-5"></i>
            </div>
            <span>
                <p>Chế độ ban đêm</p>
            </span>
            <label class="nav__switch">
                <input id="theme-toggle" type="checkbox" <?= $_COOKIE['theme'] == 'dark' ? 'checked' : '' ?>>
                <span class="nav__slider">
                </span>
            </label>
        </a>
    </li>
    <!-- <li>
        <a href="">
            <div class="rounded-circle icon-box">
            <i class="bi bi-envelope-exclamation-fill fs-5"></i>
            </div>
            <span>
                <p>Đóng góp ý kiển</p>
            </span>
        </a>
    </li> -->
    <li>
        <a class="dropdown-item" onclick="document.querySelector('#logout').submit()">
            <div class="rounded-circle icon-box">
                <i class="fa-solid fa-right-from-bracket fs-5"></i>
            </div>
            <span>
                <p>Đăng xuất</p>
            </span>
        </a>
        <form class="hide" id="logout" action="/logout" method="post">
            <!-- Fix CSRF -->
            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        </form>
    </li>
</ul>