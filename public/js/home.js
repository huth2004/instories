// const search = document.querySelector('[data-search] iframe');
const comment = document.querySelector('#modal__comment iframe');
const share = document.querySelector('#modal__share iframe');

// search.onload = function () {
//     var custom = `
//         header, footer {
//             display: none!important;
//         }
//         main {
//             margin-bottom: 1rem;
//         }
//         .profile__inner {
//             width: 100%;
//         }
//         .main-block {
//             padding: 0!important;
//         }
//         .main-mid-container {
//             margin: 0;
//         }
//     `;
//     showIframe(search, custom);
// }

$('.main-left__result').click(function () {
    var ele = document.querySelector('.main-mid-grid')
    if (window.getComputedStyle(ele).display == 'none') {
        window.location.href = $(this).attr('src');
    }
    else {
        iframe.src = $(this).attr('src');
        $('iframe').show()
        $('.main-mid-container').hide()
    }
})