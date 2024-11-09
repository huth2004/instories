<div class="post-container">
    <?php foreach ($posts as $post): ?>
        <?= $this->insert('shared/components/post/view', ['post' => $post]) ?>
    <?php endforeach; ?>
    <?= $this->insert('shared/components/post/comment') ?>
    <?= $this->insert('shared/components/post/share', ['my_profile' => $my_profile]) ?>
</div>