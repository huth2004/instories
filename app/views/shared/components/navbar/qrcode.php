<div class="nav__item nav__item--qrcode" type="button" data-bs-toggle="dropdown"
    aria-expanded="false">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
        <path
            d="M0 .5A.5.5 0 0 1 .5 0h3a.5.5 0 0 1 0 1H1v2.5a.5.5 0 0 1-1 0zm12 0a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0V1h-2.5a.5.5 0 0 1-.5-.5M.5 12a.5.5 0 0 1 .5.5V15h2.5a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5m15 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1 0-1H15v-2.5a.5.5 0 0 1 .5-.5M4 4h1v1H4z" />
        <path d="M7 2H2v5h5zM3 3h3v3H3zm2 8H4v1h1z" />
        <path d="M7 9H2v5h5zm-4 1h3v3H3zm8-6h1v1h-1z" />
        <path
            d="M9 2h5v5H9zm1 1v3h3V3zM8 8v2h1v1H8v1h2v-2h1v2h1v-1h2v-1h-3V8zm2 2H9V9h1zm4 2h-1v1h-2v1h3zm-4 2v-1H8v1z" />
        <path d="M12 9h2V8h-2z" />
    </svg>
</div>

<div class="nav__dropdown nav__dropdown--qrcode dropdown-menu py-0" aria-labelledby="dropdownQrcode"
    aria-expanded="false" id="dropdownQrcode">
    <div class="px-2">
        <!-- QR Code Display -->
        <div class="text-center">
            <?= $my_qrcode ?>
        </div>

        <!-- Buttons -->
        <div class="d-flex mb-3 gap-3 justify-content-center h-100">
            <!-- Download Button -->
            <a href="/profile/saveqr">
                <div class="icon-box rounded">
                    <i class="bi bi-download"></i>
                </div>
            </a>

            <!-- Scan QR Code Button -->
            <form action="/profile/scanqr" method="POST" enctype="multipart/form-data">
                <div class="icon-box rounđed" data-bs-toggle="modal" data-bs-target="#scanQrModal"
                    onclick="document.getElementById('qrcode').click();">
                    <i class="bi bi-camera"></i>
                </div>
                <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                <input class="d-none" type="file" id="qrcode" name="qrcode" accept="image/*" required
                    onchange="this.form.submit()">
            </form>
        </div>
    </div>
</div>