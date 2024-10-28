<div class="nav__dropdown nav__dropdown--result" id="nav__dropdown--result">
    <ul>
        <?php
        $fav = $search_fav ?? [];
        $recent = $search_recent ?? [];
        $result = $search_result ?? [];
        $list = empty($result) ? array_merge($fav, $recent) : $result;
        $uniqueList = [];
        foreach ($list as $item) {
            if (!in_array($item, $uniqueList, true)) {
                $uniqueList[$item['user_id']] = $item;
            }
        }
        $list = $uniqueList;
        ?>
        <?php if (!empty($list)): ?>
            <?php foreach ($list as $user): ?>
                <li>
                    <?php if (isset($fav[$user['user_id']])): ?>
                        <div class="nav__btn icon-box rounded-circle start-0" onclick="deleteResult(<?= $user['user_id'] ?>)">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="20" height="20"
                                fill="currentcolor">
                                <path
                                    d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z" />
                            </svg>
                        </div>
                    <?php else: ?>
                        <div class="nav__btn icon-box rounded-circle start-0" onclick="addResult(<?= $user['user_id'] ?>)">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="20" height="20"
                                fill="currentcolor">
                                <path
                                    d="M287.9 0c9.2 0 17.6 5.2 21.6 13.5l68.6 141.3 153.2 22.6c9 1.3 16.5 7.6 19.3 16.3s.5 18.1-5.9 24.5L433.6 328.4l26.2 155.6c1.5 9-2.2 18.1-9.7 23.5s-17.3 6-25.3 1.7l-137-73.2L151 509.1c-8.1 4.3-17.9 3.7-25.3-1.7s-11.2-14.5-9.7-23.5l26.2-155.6L31.1 218.2c-6.5-6.4-8.7-15.9-5.9-24.5s10.3-14.9 19.3-16.3l153.2-22.6L266.3 13.5C270.4 5.2 278.7 0 287.9 0zm0 79L235.4 187.2c-3.5 7.1-10.2 12.1-18.1 13.3L99 217.9 184.9 303c5.5 5.5 8.1 13.3 6.8 21L171.4 443.7l105.2-56.2c7.1-3.8 15.6-3.8 22.6 0l105.2 56.2L384.2 324.1c-1.3-7.7 1.2-15.5 6.8-21l85.9-85.1L358.6 200.5c-7.8-1.2-14.6-6.1-18.1-13.3L287.9 79z" />
                            </svg>
                        </div>
                    <?php endif; ?>
                    <a onclick="selectResult(<?= $user['user_id'] ?>)">
                        <img class="rounded-circle" src="<?= WEB_ROOT . 'images/avatar/' . $user['avatar'] ?? '' ?>" alt="">
                        <span>
                            <p><?= $user['name'] ?? '' ?></p>
                            <p>
                                <?php if($user['user_id'] == $_SESSION['user_id']): ?>
                                    <p>Bạn</p>
                                <?php elseif(isset($my_friend[$user['user_id']])): ?>
                                    <p>Bạn bè</p>
                                <?php else: ?>
                                    <p>Người lạ</p>
                                <?php endif; ?>
                            </p>
                        </span>
                    </a>
                    <?php if (empty($result)): ?>
                        <div class="nav__btn icon-box rounded-circle end-0" onclick="deleteResult(<?= $user['user_id'] ?>)">
                            <i class="bi bi-x fs-5"></i>
                        </div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li style="pointer-events: none;justify-self:center">
                <?= empty($_SESSION['search_query']) ? 'Không có tìm kiếm nào gần đây' : 'Không tìm thấy kết quả nào'?>
            </li>
        <?php endif; ?>

    </ul>
</div>