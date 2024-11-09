<div class="post-container">
    <?= $this->insert('shared/components/post/upload', ['my_profile' => $my_profile]) ?>
    <?php foreach ($posts as $post): ?>
        <?php if (!isset($post['post'])): ?>
            <?= $this->insert('shared/components/post/view', ['post' => $post]) ?>
        <?php else: ?>
            <?= $this->insert('shared/components/post/review', ['post' => $post]) ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <?= $this->insert('shared/components/post/comment') ?>
    <?= $this->insert('shared/components/post/share', ['post' => $post, 'my_profile' => $my_profile]) ?>
</div>