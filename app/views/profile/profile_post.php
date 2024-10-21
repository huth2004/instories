<div class="post-container">
    <div class="post-container">
        <div class="profile__card">
            <div class="profile__card__header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="profile__card__heading">Bài viết</div>
                    <div class="profile__card__option">
                        <div class="profile__card__btn my-0 px-3">
                            <i class="bi bi-sliders"></i>
                            Bộ lọc
                        </div>
                        <div class="profile__card__btn my-0 px-3">
                            <i class="bi bi-gear-fill"></i>
                            Quản lý bài viết
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?= $this->insert('partials/post', ['posts' => $posts]) ?>
    </div>
</div>