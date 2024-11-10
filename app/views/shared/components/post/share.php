<div class="modal modal__upload modal__upload--post" id="modal__share" tabindex="-1"
    aria-labelledby="modal-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="/post/sharepost" method="post">
            <!-- Fix CSRF -->
            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-label">Chia sẻ bài viết</h5>
                <button type="button" class="modal-close icon-box rounded-circle" id="modal__btn--close"
                    data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-arrow-left fs-5"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="upload__author">
                    <img class="upload__avt rounded-circle" src="<?= WEB_ROOT . $my_profile['avatar'] ?>" alt="">
                    <div class="upload__info">
                        <div class="upload__name"><?= e($my_profile['name']) ?></div>
                        <div class="upload__privacy">
                            <i class="upload__privacy--public fa-solid fa-earth-americas"></i>
                            <i class="upload__privacy--friends fa-solid fa-user hide"></i>
                            <i class="upload__privacy--private fa-solid fa-lock hide"></i>
                            <select name="privacy">
                                <option value="public" selected>Công khai</option>
                                <option value="friends">Bạn bè</option>
                                <option value="private">Riêng tư</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="upload__content">
                    <input type="hidden" id="share-post_id" name="post_id">
                    <iframe frameborder="0" title="share"></iframe>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="upload__btn upload__btn--primary">Chia sẻ</button>
            </div>
        </form>
    </div>
</div>