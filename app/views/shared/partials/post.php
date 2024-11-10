<?php foreach ($posts as $post): ?>
    <?php if (!isset($post['share_id'])): ?>
        <?= $this->insert('shared/components/post/view', ['post' => $post]) ?>
    <?php else: ?>
        <?= $this->insert('shared/components/post/review', ['post' => $post]) ?>
    <?php endif; ?>
<?php endforeach; ?>