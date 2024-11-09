<header class="nav">
    <input id="user_id" type="hidden" value="<?= $_SESSION['user_id'] ?>">
    <div class="nav__container container-fluid row gx-0">
        <div class="nav__inner nav__inner--left col-6 d-sm-flex col-sm-4 col-md-3">
            <div class="nav__content nav__content--block" id="nav__content--block-1" data-search-result="false">
                <form class="nav__main" id="nav__main-1" data-search-focus="false" action="/search" method="get"  onsubmit="return searchConfirm()">
                    <div class="nav__img nav__img--logo">
                        <a href="/home"><img class="rounded-circle" src="<?= WEB_ROOT ?>/images/logo/default.png"
                                alt=""></a>
                    </div>
                    <div class="nav__btn nav__btn--close" id="nav__btn--close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            viewBox="0 0 448 512">
                            <path
                                d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                        </svg>
                    </div>
                    <label class="nav__search-bar" for="nav__input--search">
                        <div class="nav__icon nav__icon--search">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                viewBox="0 0 512 512">
                                <path
                                    d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" />
                            </svg>
                        </div>
                        <input class="nav__input nav__input--search" id="nav__input--search" name="name" type="search"
                            placeholder="Tìm kiếm..." value="<?= $_GET['name']??'' ?>" autocomplete="off">
                    </label>
                    <button type="submit" class="nav__btn nav__btn--enter">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            viewBox="0 0 512 512">
                            <path
                                d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" />
                        </svg>
                    </button>
                    <div class="nav__btn nav__btn--qrcode">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            viewBox="0 0 16 16">
                            <path
                                d="M0 .5A.5.5 0 0 1 .5 0h3a.5.5 0 0 1 0 1H1v2.5a.5.5 0 0 1-1 0zm12 0a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0V1h-2.5a.5.5 0 0 1-.5-.5M.5 12a.5.5 0 0 1 .5.5V15h2.5a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5m15 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1 0-1H15v-2.5a.5.5 0 0 1 .5-.5M4 4h1v1H4z" />
                            <path d="M7 2H2v5h5zM3 3h3v3H3zm2 8H4v1h1z" />
                            <path d="M7 9H2v5h5zm-4 1h3v3H3zm8-6h1v1h-1z" />
                            <path
                                d="M9 2h5v5H9zm1 1v3h3V3zM8 8v2h1v1H8v1h2v-2h1v2h1v-1h2v-1h-3V8zm2 2H9V9h1zm4 2h-1v1h-2v1h3zm-4 2v-1H8v1z" />
                            <path d="M12 9h2V8h-2z" />
                        </svg>
                    </div>
                </form>
                <?= $this->insert('shared/components/navbar/result', [
                    'search_result' => $search_result,
                    'search_recent' => $search_recent,
                    'search_fav' => $search_fav,
                    'my_friend' => $my_friend
                ]) ?>
            </div>
        </div>
        <div class="nav__inner nav__inner--mid d-none col-0 d-sm-flex col-sm-4 col-md-6">
            <?= $this->insert('shared/components/navbar/menu', ['my_profile' => $my_profile]) ?>
        </div>
        <div class="nav__inner nav__inner--right d-flex col-6 d-sm-flex col-sm-4 col-md-3">
            <div class="nav__content nav__content--block " id="nav__content--block-2">
                <div class="nav__main justify-content-end">
                    <?= $this->insert('shared/components/navbar/qrcode', ['my_profile' => $my_profile]) ?>
                    <?= $this->insert('shared/components/navbar/message', ['my_profile' => $my_profile]) ?>                                                                
                    <?= $this->insert('shared/components/navbar/notification', ['my_profile' => $my_profile]) ?>
                    <?= $this->insert('shared/components/navbar/user', ['my_profile' => $my_profile]) ?>
                </div>
            </div>
        </div>
    </div>
</header>