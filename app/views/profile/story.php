<?php $this->layout('profile/layouts/default', [
    'title' => "Trang cá nhân | {$profile['name']}",
    'my_friend' => $my_friend,
    'my_profile' => $my_profile,
    'search_result' => $search_result,
    'search_recent' => $search_recent,
    'search_fav' => $search_fav,
    'my_qrcode' => $my_qrcode,
]) ?>

<?php $this->start('main'); ?>
<main>
    <input id="profile_id" type="hidden" value="<?= $profile['user_id'] ?>">
    <div class="profile">
        <?= $this->insert('profile/partials/header', [
            'profile' => $profile,
            'friends' => $friends,
            'status' => $status
        ]) ?>
        <div class="profile__content">
            <div class="profile__inner profile__inner--content d-flex justify-content-center">
                <div class="profile__story">
                    <?php $this->insert('shared/partials/story', [
                        'my_profile' => $my_profile,
                        'stories' => $stories
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?php $this->stop(); ?>