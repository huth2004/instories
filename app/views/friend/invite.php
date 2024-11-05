<div class="friendList col-12 col-sm-8 offset-sm-2">
    <div class="friendList__header row">
        <div class="friendList__header__title col-4 col-lg-2">
            Lời mời kết bạn
        </div>

        <div class="friendList__header__invite col-4 offset-4 col-lg-2 offset-lg-8">
            <a href="/friend/list">
                Danh sách bạn bè
            </a>
        </div>
    </div>

    <hr>

    <div class="friendList__main row">

        <!-- FLASH MESSAGES -->
        <?php if (!empty($msg)): ?>
            <?php foreach ($msg as $key => $value): ?>
                <div class="alert alert-<?= e($key) ?> text-center">
                    <strong><?= e($value) ?></strong>
                </div>
            <?php endforeach; ?>
        <?php endif ?>

        <!-- Danh sách bạn bè -->
        <?php
        $k = 1;
        if (!empty($listInvite)): ?>
            <?php foreach ($listInvite as $friend): ?>
                <div class="col-12 col-lg-6 col-xl-4 col-xxl-3 mb-4">
                    <div class="friendInvite__main__info">
                        <a href="/profile/<?= $friend['user_id'] ?>">
                            <img src="<?= WEB_ROOT ?>/images/avatar/<?= $friend['avatar'] ?>"
                                class="friendInvite__main__info__avt" alt=""></img>
                            <div class="friendInvite__main__info__name">
                                <p><?= e($friend['name']) ?></p>
                                <div class="friendInvite__main__info__option">
                                    <a href="/friend/accept/<?= $friend['user_id'] ?>"
                                        class="btn mb-2 friendInvite__main__info__option--accept">Chấp
                                        nhận</a>
                                    <a href="/friend/ignore/<?= $friend['user_id'] ?>"
                                        class="btn btn-secondary friendInvite__main__info__option--ignore">Từ chối</a>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <?php $k++;
            endforeach; ?>
        <?php else: ?>
            <div class="col-12 d-flex justify-content-center">
                <p class="fs-4 fw-light">Hiện tại bạn chưa có lời mời kết bạn nào</p>
            </div>
        <?php endif; ?>

    </div>