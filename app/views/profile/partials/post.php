<div class="profile__post">
    <div class="profile__card profile__card--post">
        <div class="profile__card__header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="profile__card__heading">Bài viết</div>
                <div class="profile__card__option">
                    <?= $this->insert('profile/components/post/filter') ?>
                    <?= $this->insert('profile/components/post/manager', ['profile' => $profile]) ?>
                </div>
            </div>
        </div>
    </div>
    <?php if($profile['user_id']==$_SESSION['user_id']): ?>
        <?= $this->insert('shared/components/post/upload', ['my_profile' => $my_profile]) ?>
    <?php endif; ?>
    <?php foreach ($posts as $post): ?>
        <?php if (!isset($post['share_id'])): ?>
            <?= $this->insert('shared/components/post/view', ['post' => $post]) ?>
        <?php else: ?>
            <?= $this->insert('shared/components/post/review', ['post' => $post, 'my_profile' => $my_profile]) ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <?= $this->insert('shared/components/post/comment') ?>
    <?= $this->insert('shared/components/post/share', ['my_profile' => $my_profile]) ?>
</div>