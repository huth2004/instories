<div class="profile__card profile__card--intro">
    <div class="profile__card__header">
        <div class="profile__card__heading">
            Giới thiệu
        </div>
    </div>
    <div class="profile__card__content">
        <?= $this->insert('profile/components/intro/bio', ['profile' => $profile]) ?>
        <?= $this->insert('profile/components/intro/personal', ['profile' => $profile]) ?>
    </div>
</div>