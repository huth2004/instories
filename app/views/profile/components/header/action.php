<?php $token = "'" . $_SESSION['token'] . "'"?>
<div class="profile__action">

    <?php if ($profile['user_id'] == $_SESSION['user_id']): ?>
        <button class="profile__btn profile__btn--primary btn" data-bs-toggle="modal" data-bs-target="#modal__upload--story">
            <i class="bi bi-plus-lg fs-6 me-2"></i>
            Thêm vào tin
        </button>
        <button class="profile__btn profile__btn--secondary btn">
            <i class="bi bi-pencil-fill fs-6 me-2"></i>
            Chỉnh sửa trang cá nhân
        </button>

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

    <?php elseif ($status == 'accepted'): ?>
        <button class="profile__btn profile__btn--secondary btn" onclick="removeFriend(<?= $profile['user_id'] .',' . $token ?>)">
            <i class="bi bi-person-check-fill fs-5 me-2"></i>
            Bạn bè
        </button>
        <button class="profile__btn profile__btn--primary btn">
            <i class="bi bi-messenger fs-6 me-2"></i>
            Nhắn tin
        </button>

    <?php elseif ($status == 'received'): ?>
        <button class="profile__btn profile__btn--primary btn" onclick="acceptFriend(<?= $profile['user_id'] .',' . $token ?>)">
            <i class="bi bi-person-check-fill fs-5 me-2"></i>
            Chấp nhận
        </button>
        <button class="profile__btn profile__btn--secondary btn">
            <i class="bi bi-messenger fs-6 me-2"></i>
            Nhắn tin
        </button>


    <?php elseif ($status == 'pending'): ?>
        <button class="profile__btn profile__btn--primary btn" onclick="removeFriend(<?= $profile['user_id'] .',' . $token ?>)">
            <i class="bi bi-person-x-fill fs-5 me-2"></i>
            Hủy lời mời
        </button>
        <button class="profile__btn profile__btn--secondary btn">
            <i class="bi bi-messenger fs-6 me-2"></i>
            Nhắn tin
        </button>



    <?php else: ?>
        <button class="profile__btn profile__btn--primary btn" onclick="addFriend(<?= $profile['user_id'] .',' . $token ?>)">
            <i class="bi bi-person-plus-fill fs-5 me-2"></i>
            Thêm bạn bè
        </button>
        <button class="profile__btn profile__btn--secondary btn">
            <i class="bi bi-messenger fs-6 me-2"></i>
            Nhắn tin
        </button>
    <?php endif; ?>
</div>