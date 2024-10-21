<ul>
    <?php if ($search): ?>
        <?php if (!empty($result)): ?>
            <?php foreach ($result as $user): ?>
                <li>
                    <a class="d-flex justify-content-center" href="/profile/<? $user['id'] ?? '' ?>">
                        <img class="rounded-circle" src="<?= $user['avatar'] ?? '' ?>" alt="">
                        <p><?= $user['name'] ?? '' ?></p>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li style="pointer-events: none">
                <div class="text-center w-100">Không tìm thấy kết quả nào</div>
            </li>
        <?php endif; ?>
    <?php else: ?>
        <?php if (!empty($recent)): ?>
            <?php foreach ($recent as $user): ?>
                <li>
                    <a class="d-flex justify-content-center" href="/profile/<? $user['id'] ?? '' ?>">
                        <img class="rounded-circle" src="<?= $user['avatar'] ?? '' ?>" alt="">
                        <p><?= $user['name'] ?? '' ?></p>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li style="pointer-events: none">
                <div class="text-center w-100">Không có tìm kiếm nào gần đây</div>
            </li>
        <?php endif; ?>
    <?php endif; ?>
</ul>