<div class="story-container">
    <div class="story-card">
        <img class="story__img" src="<?= WEB_ROOT . $my_profile['avatar'] ?>" alt="">
        <div class="story__add icon-box" data-bs-toggle="modal" data-bs-target="#modal__upload--story">
            <i class="bi bi-plus-lg"></i>
        </div>
        <div class="story__txt">Tạo tin</div>
    </div>
    <!-- Modal -->
    <div class="modal modal__upload modal__upload--story" id="modal__upload--story" tabindex="-1"
        aria-labelledby="modal-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="/story/add" method="post" enctype="multipart/form-data">

                <!-- Fix CSRF -->
                <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-label">Tạo tin</h5>
                    <button type="button" class="modal-close icon-box rounded-circle" id="upload__btn--close"
                        data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-arrow-left fs-5"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="upload__preview--story">
                        <img class="rounded" src="<?= WEB_ROOT . 'images/cover/default.png' ?>" alt=""></img>
                        <input class="upload__story hide" type="file" name="story" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="upload__btn upload__btn--secondary upload__reset">Hủy</button>
                    <button type="button" class="upload__btn upload__btn--primary upload__select">Chọn ảnh</button>
                    <button type="submit" class="upload__btn upload__btn--primary upload__save hide">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
    <?php foreach ($stories as $story): ?>
        <a href="story/<?= $story['story_id'] ?>">
            <div class="story-card">
                <img class="story__img" src="<?= WEB_ROOT . $story['media_url'] ?>" alt="">
                <div class="story__avt 
                <?= !in_array(
                    $story['story_id'],
                    $_SESSION["story_recent"]
                )
                    ? "story__avt--new" : ""; ?>">
                    <img class="rounded-circle" src="<?= WEB_ROOT . $story['author_avatar'] ?>" alt="">
                </div>
                <div class="story__txt"><?= e($story['author_name']) ?></div>
            </div>
        </a>
    <?php endforeach ?>
</div>