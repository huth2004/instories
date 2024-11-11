<form action="/home/filter" method="get">
    <!-- Đề xuất -->
    <div>
        <button class="main-left__filter dropdown-toggle" type="button" data-bs-toggle="collapse"
            data-bs-target="#main-left__collapse-1" aria-expanded="false" aria-controls="collapseExample">
            Đề xuất
        </button>
        <ul class="main-left__collapse dropdown-menu show" id="main-left__collapse-1">
            <li class="main-left__item dropdown-item">
                <div class="form-check position-relative">
                    <input class="form-check-input" type="radio" name="proposal" value="all" id="proposal_all"
                        <?= ($_SESSION['post_filter']['proposal'] == 'all') ? 'checked' : '' ?>
                        onchange="this.form.submit()">
                    <label class="form-check-label" for="proposal_all">
                        <i class="bi bi-postcard me-3"></i>Tất cả
                    </label>
                </div>
            </li>
            <li class="main-left__item dropdown-item">
                <div class="form-check position-relative">
                    <input class="form-check-input" type="radio" name="proposal" value="friend" id="proposal_friend"
                        <?= ($_SESSION['post_filter']['proposal'] == 'friend') ? 'checked' : '' ?>
                        onchange="this.form.submit()">
                    <label class="form-check-label" for="proposal_friend">
                        <i class="bi bi-person-video2 me-3"></i>Bạn bè
                    </label>
                </div>
            </li>
            <li class="main-left__item dropdown-item">
                <div class="form-check position-relative">
                    <input class="form-check-input" type="radio" name="proposal" value="self" id="proposal_self"
                        <?= ($_SESSION['post_filter']['proposal'] == 'self') ? 'checked' : '' ?> onchange="this.form.submit()">
                    <label class="form-check-label" for="proposal_self">
                        <i class="bi bi-person-video me-3"></i>Của tôi
                    </label>
                </div>
            </li>
        </ul>
    </div>

    <!-- Danh mục -->
    <div>
        <button class="main-left__filter dropdown-toggle" type="button" data-bs-toggle="collapse"
            data-bs-target="#main-left__collapse-2" aria-expanded="false" aria-controls="collapseExample">
            Danh mục
        </button>
        <ul class="main-left__collapse dropdown-menu show" id="main-left__collapse-2">
            <li class="main-left__item dropdown-item">
                <div class="form-check position-relative">
                    <input class="form-check-input" type="radio" name="category" value="newest" id="category_newest"
                        <?= ($_SESSION['post_filter']['category'] == 'newest') ? 'checked' : '' ?>
                        onchange="this.form.submit()">
                    <label class="form-check-label" for="category_newest">
                        <i class="bi bi-calendar2-week me-3"></i>Mới nhất
                    </label>
                </div>
            </li>
            <li class="main-left__item dropdown-item">
                <div class="form-check position-relative">
                    <input class="form-check-input" type="radio" name="category" value="trend" id="category_trend"
                        <?= ($_SESSION['post_filter']['category'] == 'trend') ? 'checked' : '' ?>
                        onchange="this.form.submit()">
                    <label class="form-check-label" for="category_trend">
                        <i class="bi bi-calendar-heart me-3"></i>Nổi bật
                    </label>
                </div>
            </li>
            <li class="main-left__item dropdown-item">
                <div class="form-check position-relative">
                    <input class="form-check-input" type="radio" name="category" value="recent" id="category_recent"
                        <?= ($_SESSION['post_filter']['category'] == 'recent') ? 'checked' : '' ?>
                        onchange="this.form.submit()">
                    <label class="form-check-label" for="category_recent">
                        <i class="bi bi-calendar2-check me-3"></i>Đã xem
                    </label>
                </div>
            </li>
        </ul>
    </div>

    <!-- Thể loại -->
    <div>
        <button class="main-left__filter dropdown-toggle" type="button" data-bs-toggle="collapse"
            data-bs-target="#main-left__collapse-3" aria-expanded="false" aria-controls="collapseExample">
            Thể loại
        </button>
        <ul class="main-left__collapse dropdown-menu show" id="main-left__collapse-3">
            <li class="main-left__item dropdown-item">
                <div class="form-check position-relative">
                    <input class="form-check-input" type="radio" name="type" value="all" id="type_all"
                        <?= ($_SESSION['post_filter']['type'] == 'all') ? 'checked' : '' ?>
                        onchange="this.form.submit()">
                    <label class="form-check-label" for="type_all">
                        <i class="bi bi-ui-checks-grid me-3"></i>Tất cả
                    </label>
                </div>
            </li>
            <li class="main-left__item dropdown-item">
                <div class="form-check position-relative">
                    <input class="form-check-input" type="radio" name="type" value="image" id="type_image"
                        <?= ($_SESSION['post_filter']['type'] == 'image') ? 'checked' : '' ?>
                        onchange="this.form.submit()">
                    <label class="form-check-label" for="type_image">
                        <i class="bi bi-image me-3"></i>Hình ảnh
                    </label>
                </div>
            </li>
            <li class="main-left__item dropdown-item">
                <div class="form-check position-relative">
                    <input class="form-check-input" type="radio" name="type" value="video" id="type_video"
                        <?= ($_SESSION['post_filter']['type'] == 'video') ? 'checked' : '' ?>
                        onchange="this.form.submit()">
                    <label class="form-check-label" for="type_video">
                        <i class="bi bi-play-btn me-3"></i>Video
                    </label>
                </div>
            </li>
        </ul>
    </div>
</form>