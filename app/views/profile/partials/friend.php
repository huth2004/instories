<div class="profile__card profile__card--friend">
        <?= $this->insert('profile/components/friend/header',['friends' => $friends, 'profile' => $profile]) ?>
        <?= $this->insert('profile/components/friend/content',['friends' => $friends]) ?>
</div>