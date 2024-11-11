<?php $this->layout('profile/layouts/default', [
    'title' => "Trang cá nhân | {$profile['name']}",
    'my_friend' => $my_friend,
    'my_profile' => $my_profile,
    'search_result' => $search_result,
    'search_recent' => $search_recent,
    'search_fav' => $search_fav,
    'my_qrcode' => $my_qrcode,
]) ?>

<?php $this->start('main'); ?>
<main>
    <input id="profile_id" type="hidden" value="<?= $profile['user_id'] ?>">
    <div class="profile">
        <?= $this->insert('profile/partials/header', [
            'profile' => $profile,
            'friends' => $friends,
            'status' => $status
        ]) ?>
        <div class="profile__header">
            <div class="profile__inner profile__inner--header">

                <div class="friendList m-0">
                    <div class="friendList__header row">
                        <div class="friendList__header__title col-4 col-lg-2">
                            Bạn bè
                        </div>
                    </div>

                    <hr>

                    <div class="friendList__main row">

                        <!-- Danh sách bạn bè -->
                        <?php if (!empty($friends)):?>
                            
                            <?php foreach ($friends as $friend): ?>
                                <div class="col-12 col-lg-6 mb-3">
                                    <div class="friendList__main__info ">
                                        <a href="/profile/<?= $friend['user_id'] ?>" class="d-flex">
                                            <img src="<?= WEB_ROOT . $friend['avatar'] ?>" class="friendList__main__info__avt"
                                                alt=""></img>
                                            <div class="friendList__main__info__name d-flex align-items-center">
                                                <p><?= e($friend['name']) ?></p>
                                            </div>
                                        </a>
                                        <i class="fa-solid fa-caret-down fs-4 friendList__main__info__menu__activeMenu"
                                            data-bs-toggle="dropdown"></i>
                                        <ul class="dropdown-menu friendList__main__info__dropdownMenu"
                                            data-bs-theme="<?= $_COOKIE['theme'] ?? 'light' ?>">
                                            <li><a class="dropdown-item" href="/profile/<?= $friend['user_id'] ?>"
                                                    style="color: var(--font-color)">Xem trang cá nhân</a></li>

                                        </ul>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 d-flex justify-content-center">
                                <p class="fs-4 fw-light">Hiện tại bạn chưa có người bạn nào</p>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
</main>
<?php $this->stop(); ?>