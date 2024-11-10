<div class="profile__header">
    <div class="profile__inner profile__inner--header">
        <?= $this->insert('profile/components/header/cover', ['profile' => $profile]) ?>
        <div class="profile__overview">
            <?= $this->insert('profile/components/header/avatar', ['profile' => $profile]) ?>
            <?= $this->insert('profile/components/header/info', ['profile' => $profile, 'friends' => $friends]) ?>
            <?= $this->insert('profile/components/header/action', ['profile' => $profile, 'status' => $status]) ?>
        </div>
        <?= $this->insert('profile/components/header/navbar',['profile' => $profile]) ?>
    </div>
</div>