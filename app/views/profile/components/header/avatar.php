<div class="profile__avt">
    <img src="<?= WEB_ROOT . $profile['avatar'] ?>" alt=""></img>
    <?php if ($profile['user_id'] == $_SESSION['user_id']): ?>
        <button data-bs-toggle="modal" data-bs-target="#modal__upload--avt">
            <i class="bi bi-camera-fill fs-6"></i>
        </button>

        <div class="modal modal__upload modal__upload--avt" id="modal__upload--avt" tabindex="-1"
            aria-labelledby="modal-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" action="/profile/avatar" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <!-- Fix CSRF -->
                        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                        <h5 class="modal-title" id="modal-label">Ảnh đại diện</h5>
                        <button type="button" class="modal-close icon-box rounded-circle" id="upload__btn--close"
                            data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-arrow-left fs-5"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="upload__preview--avt">
                            <img class="rounded-circle" src="<?= WEB_ROOT . $profile['avatar'] ?>" alt=""></img>
                            <input class="upload__avt hide" type="file" name="avatar" accept="image/*">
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