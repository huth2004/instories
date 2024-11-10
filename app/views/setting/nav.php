<div class="settingNavWrapper d-none d-lg-block col-lg-3 col-xl-3">
    <div class="settingNavWrapper__header row">
        <a href="<?=$_SERVER['HTTP_REFERER'] ?? '/home'?>" class="settingWrapper__header__icon--back col-1 offset-1"><i
                class="fa-solid fa-arrow-left"></i></a>
        <p class="settingNavWrapper__header__title col-5 offset-2 col-lg-4">Cài đặt</p>
    </div>

    <hr>

    <div class="settingNavWrapper__nav__container row">

        <a href="/setting/info">
            <div class="settingNavWrapper__nav">
                <div class="settingNavWrappter__nav__icon"><i class="fa-solid fa-user"></i></div>
                <div class="settingNavWrappter__nav__title">Thông tin cá nhân</div>
            </div>
        </a>
        <a href="/setting/security">
            <div class="settingNavWrapper__nav">
                <div class="settingNavWrappter__nav__icon"><i class="fa-solid fa-lock"></i></div>
                <div class="settingNavWrappter__nav__title">Bảo mật</div>
            </div>
        </a>
        <a href="/setting/theme" class="settingNavWrapper__nav--redirect ">
            <div class="settingNavWrapper__nav">
                <div class="settingNavWrappter__nav__icon"><i class="fa-solid fa-moon"></i></div>
                <div class="settingNavWrappter__nav__title">Giao diện</div>
            </div>
        </a>

    </div>
</div>

<div class="settingNavWrapper d-block col-2 d-sm-block col-sm-2 d-lg-none">
    <div class="settingNavWrapper__header row">
        <a href="/home" class="settingWrapper__header__icon--back text-center"><i
                class="fa-solid fa-arrow-left"></i></a>
    </div>

    <hr>

    <div class="settingNavWrapper__nav__container row">

        <a href="/setting/info">
            <div class="settingNavWrapper__nav row d-flex justify-content-center">
                <i class="fa-solid fa-user  d-flex justify-content-center"></i>
            </div>
        </a>
        <a href="/setting/security">
            <div class="settingNavWrapper__nav row d-flex justify-content-center">
                <i class="fa-solid fa-lock d-flex justify-content-center"></i>
            </div>
        </a>
        <a href="/setting/theme">
            <div class="settingNavWrapper__nav row d-flex justify-content-center">
                <i class="fa-solid fa-moon d-flex justify-content-center"></i>
            </div>
        </a>

    </div>
</div>