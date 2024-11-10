<div class="profile__cover">
    <img src="<?= WEB_ROOT . $profile['cover'] ?>" alt="">
    <?php if ($profile['user_id'] == $_SESSION['user_id']): ?>
        <button aria-label="add-cover" data-bs-toggle="modal" data-bs-target="#modal__upload--cover">
            <i class="bi bi-camera-fill fs-6"></i>
            <p class="d-none d-md-flex">Thêm ảnh bìa</p>
        </button>

        <div class="modal modal__upload modal__upload--cover" id="modal__upload--cover" tabindex="-1"
            aria-labelledby="modal-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" action="/profile/cover" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <!-- Fix CSRF -->
                        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                        <h5 class="modal-title" id="modal-label">Ảnh bìa</h5>
                        <button type="button" class="modal-close icon-box rounded-circle" id="upload__btn--close"
                            data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-arrow-left fs-5"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="upload__preview--cover">
                            <img src="<?= WEB_ROOT . $profile['cover'] ?>" alt=""></img>
                            <input class="upload__cover hide" type="file" name="cover" accept="image/*">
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
    <?php endif; ?>
</div>