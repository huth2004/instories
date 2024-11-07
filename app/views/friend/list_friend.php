<div class="friendList col-12 col-sm-8 offset-sm-2">
    <div class="friendList__header row">
        <div class="friendList__header__title col-4 col-lg-2">
            Bạn bè
        </div>
        <div class="friendList__header__search col-4 col-lg-8">
            <form action="/friend/list" method="POST">
                <!-- Fix CSRF -->
                <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

                <div class="input-group">
                    <span class="input-group-text "><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input class="friendList__header__search-input form-control" name="search" placeholder="Tìm kiếm..."
                        value="<?= !empty($oldSearch) ? e($oldSearch) : "" ?>">
                </div>
            </form>
        </div>

        <div class="friendList__header__invite col-4 col-lg-2">
            <a href="/friend/invite">
                Lời mời kết bạn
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
        if (!empty($listFriends)):
            if (!empty($oldSearch)): ?>
                <div class="col-12 d-flex justify-content-center">
                    <p class="fs-4 fw-normal">Kết quả của tên <strong><?= e($oldSearch) ?></strong></p>
                </div>
            <?php endif; ?>
            <?php foreach ($listFriends as $friend): ?>
                <div class="col-12 col-lg-6 mb-3">
                    <div class="friendList__main__info ">
                        <a href="/profile/<?= $friend['user_id'] ?>" class="d-flex">
                            <img src="<?= WEB_ROOT ?>/images/avatar/<?= $friend['avatar'] ?>"
                                class="friendList__main__info__avt" alt=""></img>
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
                            <li>
                                <hr class="dropdown-divider">
                                </hr>
                            </li>
                            <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal"
                                    data-bs-target="#modal<?= $k ?>"><strong>Hủy kết bạn</strong></a></li>
                        </ul>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal" id="modal<?= $k ?>">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h4 class="modal-title">Xóa kết bạn</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <!-- Modal body -->
                            <div class="modal-body">
                                Bạn có chắc chắn xóa kết bạn với <strong><?= e($friend['name']) ?></strong> ?
                            </div>

                            <!-- Modal footer -->
                            <form action="/friend/removeFriend" method="POST">
                                <!-- Fix CSRF -->
                                <input type="hidden" name="sesskey" value="<?= $_SESSION['sesskey'] ?>">
                                
                                <input type="hidden" name="friend_id" value="<?= e($friend['user_id']) ?>">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                    <button type="submit" class="btn btn-danger" data-bs-dismiss="modal">Xóa</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <?php $k++;
            endforeach; ?>
        <?php else: ?>
            <?php if (empty($oldSearch)): ?>
                <div class="col-12 d-flex justify-content-center">
                    <p class="fs-4 fw-light">Hiện tại bạn chưa có người bạn nào</p>
                </div>
            <?php else: ?>
                <div class="col-12 d-flex justify-content-center">
                    <p class="fs-4 fw-light">Không có người bạn nào tên <strong><?= e($oldSearch) ?></strong></p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>