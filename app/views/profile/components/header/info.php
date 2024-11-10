<div class="profile__info">
    <h1 class="profile__name"><?= e($profile['name']) ?></h1>
    <div class="profile__preview">
        <div class="profile__count profile__count--friend" href="#"><?= count($friends) ?> người
            bạn
        </div>
        <a class="profile__list profile__list--friend" href="/profile/friend/<?= $profile['user_id'] ?>">
            <div class="icon-box"><i class="bi bi-three-dots"></i></div>
            <?php if (!empty($friends)): ?>
                <?php foreach ($friends as $friend): ?>
                    <?php
                    $i = 0;
                    if ($i == 6) {
                        break;
                    }
                    $i++;
                    ?>
                    <img class="profile__node profile__node--friend" src="<?= WEB_ROOT . $friend['avatar'] ?>" alt="">
                <?php endforeach; ?>
            <?php endif; ?>
        </a>
    </div>
</div>