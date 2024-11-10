<div class="story__btn-left story__scroll-btn">
    <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
        <path
            d="M14.791 5.207 8 12l6.793 6.793a1 1 0 1 1-1.415 1.414l-7.5-7.5a1 1 0 0 1 0-1.414l7.5-7.5a1 1 0 1 1 1.415 1.414z">
        </path>
    </svg>
</div>
<div class="story__btn-right story__scroll-btn">
    <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
        <path
            d="M9.209 5.207 16 12l-6.791 6.793a1 1 0 1 0 1.415 1.414l7.5-7.5a1 1 0 0 0 0-1.414l-7.5-7.5a1 1 0 1 0-1.415 1.414z">
        </path>
    </svg>
</div>

<div class="story-container">
    <?= $this->insert('shared/components/story/upload', ['my_profile' => $my_profile]) ?>
    <?php foreach ($stories as $story): ?>
        <?= $this->insert('shared/components/story/view', ['story' => $story]) ?>
    <?php endforeach ?>
</div>