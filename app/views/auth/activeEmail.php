<div class="row ms-1 me-1">
    <div class="" style="margin: 50px auto">
        <div class="form-wrapper">
            <form action="/active/sendEmailToken" method="POST">
                <i class="fa-solid fa-arrow-left back"></i>

                <!-- FLASH MESSAGE -->
                <?php if (!empty($msg['success'])): ?>
                    <div class="alert alert-success text-center">
                        <strong><?= e($msg['success']) ?></strong>
                    </div>
                <?php endif ?>
                
                <p class="text-center fs-3 fw-semibold fw-bolder">Xác thực email</p>

                <div class="form-group  mg-form">
                    <div class="form-floating mb-3 mt-3">
                        <input type="text" class="form-control" id="email" placeholder="Enter email" name="email"
                            autocomplete="off" disabled value="<?= $dataAccount['email'] ?? "" ?>">
                        <label class="label-input" for="email">Email</label>
                    </div>
                </div>

                <div class="form-group  mg-form">
                    <div class="form-floating mt-3 mb-3">
                        <input type="password" class="form-control pwd-mg" id="pwd_confirm"
                            placeholder="Enter password_confirm" name="pwd_confirm" disabled>
                        <label class="label-input" for="pwd_confirm">(capcha)</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mg-btn">Gửi mã xác thực</button>

            </form>
            <p class="text-center footer-form"><a href="">Hỗ trợ</a> | <a href="">Chính sách & bảo mật</a></p>
        </div>
    </div>
</div>