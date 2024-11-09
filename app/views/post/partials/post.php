<div class="post-container">
    <?= $this->insert('shared/components/post/view', ['post' => $post]) ?>
    <?= $this->insert('post/components/post/comment', ['post' => $post, 'my_profile' => $my_profile]) ?>
    <?= $this->insert('shared/components/post/share', ['post' => $post, 'my_profile' => $my_profile]) ?>
</div>