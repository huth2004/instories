<div class="profile__action">

    <?php if ($profile['user_id'] == $_SESSION['user_id']): ?>
        <button class="profile__btn profile__btn--primary btn">
            <i class="bi bi-plus-lg fs-6 me-2"></i>
            Thêm vào tin
        </button>
        <button class="profile__btn profile__btn--secondary btn">
            <i class="bi bi-pencil-fill fs-6 me-2"></i>
            Chỉnh sửa trang cá nhân
        </button>

    <?php elseif ($status == 'accepted'): ?>
        <button class="profile__btn profile__btn--secondary btn" onclick="removeFriend(<?=$profile['user_id']?>)">
            <i class="bi bi-person-check-fill fs-5 me-2"></i>
            Bạn bè
        </button>
        <button class="profile__btn profile__btn--primary btn">
            <i class="bi bi-messenger fs-6 me-2"></i>
            Nhắn tin
        </button>

    <?php elseif ($status == 'received'): ?>
        <button class="profile__btn profile__btn--primary btn" onclick="acceptFriend(<?=$profile['user_id']?>)">
            <i class="bi bi-person-check-fill fs-5 me-2"></i>
            Chấp nhận
        </button>
        <button class="profile__btn profile__btn--secondary btn">
            <i class="bi bi-messenger fs-6 me-2"></i>
            Nhắn tin
        </button>


    <?php elseif ($status == 'pending'): ?>
        <button class="profile__btn profile__btn--primary btn" onclick="removeFriend(<?=$profile['user_id']?>)">
            <i class="bi bi-person-x-fill fs-5 me-2"></i>
            Hủy lời mời
        </button>
        <button class="profile__btn profile__btn--secondary btn">
            <i class="bi bi-messenger fs-6 me-2"></i>
            Nhắn tin
        </button>



    <?php else: ?>
        <button class="profile__btn profile__btn--primary btn" onclick="addFriend(<?=$profile['user_id']?>)">
            <i class="bi bi-person-plus-fill fs-5 me-2"></i>
            Thêm bạn bè
        </button>
        <button class="profile__btn profile__btn--secondary btn">
            <i class="bi bi-messenger fs-6 me-2"></i>
            Nhắn tin
        </button>
    <?php endif; ?>
</div>