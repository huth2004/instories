<div class="row ms-1 me-1">
    <div class="" style="margin: 50px auto">
        <div class="form-wrapper">
            <form action="/forgot/findUser" method="POST">

                <a href="/login"><i class="fa-solid fa-arrow-left back"></i></a>

                <p class="text-center fs-3 fw-semibold fw-bolder">Quên mật khẩu?</p>

                <p class="text-center">Nhập vào tên đăng nhập của bạn để lấy lại mật khẩu</p>

                <!-- FLASH MESSAGES -->
                <?php if (!empty($msg)): ?>
                    <div class="alert alert-danger text-center">
                        <strong><?= e($msg) ?></strong>
                    </div>
                <?php endif ?>

                <div class="form-group  mg-form">
                    <div class="form-floating mb-3 mt-3">
                        <input type="text" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                            id="username" placeholder="Enter username" name="username" autocomplete="off"
                            value="<?= !empty($oldForm['username']) ? e($oldForm['username']) : "" ?>">
                        <label class="label-input" for="username">Tên đăng nhập</label>
                    </div>
                    <?php if (isset($errors['username'])): ?>
                        <?php foreach ($errors['username'] as $value): ?>
                            <span class="invalid-feedback" style="display: block">
                                <strong><?= e($value) ?></strong>
                            </span>
                        <?php endforeach ?>
                    <?php endif ?>
                </div>

                <div class="form-group  mg-form">
                    <div class="form-floating mt-3 mb-3">
                        <input type="password" class="form-control pwd-mg" id="pwd_confirm"
                            placeholder="Enter password_confirm" name="pwd_confirm" disabled>
                        <label class="label-input" for="pwd_confirm">(capcha)</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mg-btn">Tìm tài khoản</button>

                <hr>
                <p class=" text-center">Chưa có tài khoản?
                    <a class="text-decoration-none" href="/register">Đăng ký</a>
                </p>

            </form>
            <p class="text-center footer-form"><a href="">Hỗ trợ</a> | <a href="">Chính sách & bảo mật</a></p>
        </div>
    </div>
</div>
</div>