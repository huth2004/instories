const iframe = document.querySelector('.main-mid-grid > iframe');

iframe.onload = function () {
    var custom = `
        header, footer {
            display: none!important;
        }
        main {
            margin-bottom: 1rem;
        }
        .profile__inner {
            width: 100%;
        }
        .main-block {
            padding: 0!important;
        }
        .main-mid-container {
            margin: 0;
        }
    `;
    showIframe(iframe, custom);
}

$('.main-left__result').click(function () {
    var ele = document.querySelector('.main-mid-grid')
    if (window.getComputedStyle(ele).display == 'none') {
        window.location.href = $(this).attr('src');
    }
    else {
        iframe.src = $(this).attr('src');
        $('.main-mid-grid>iframe').show()
        $('.main-mid-container').hide()
    }
})