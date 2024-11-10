<div class="profile__card__header">
    <div class="d-flex justify-content-between align-items-center">
        <div class="profile__card__heading">Bạn bè</div>
        <a href="/profile/friend/<?= $profile['user_id'] ?>" class="profile__card__action">Xem tất cả bạn bè</a>
    </div>
    <div class="profile__card__detail"><?= count($friends) ?> người bạn</div>
</div>