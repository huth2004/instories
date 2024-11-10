<div class="profile__card__content gx-0 gy-0">
    <div class="row gx-0">
        <?php $k = 0;
        foreach ($friends as $friend): ?>
            <a href="/profile/<?= $friend['user_id'] ?>" class="col-4 p-1">
                <img src="<?= WEB_ROOT . e($friend['avatar']) ?>" alt="">
                <div class="profile__card__txt"><?= e($friend['name']) ?></div>
            </a>
            <?php
            $k++;
            if ($k == 9)
                break
                    ?>
        <?php endforeach; ?>
    </div>
</div>