//Event document
$(document).click(function (event) {
    //Close search result
    if (!$(event.target).closest("#nav__content--block-1").length || event.target.id == "nav__btn--close") {
        $("#nav__content--block-1").attr("data-search-result", "false");
    }

    //Close search focus
    if (event.target.id != "nav__input--search") {
        $("#nav__main-1").attr("data-search-focus", "false");
    }
});

$(document).keyup(function (e) {
    if (e.key === "Escape") {
        $(document).click();
    }
});

//Search bar
function searchConfirm() {
    let input = $("#nav__input--search")
    // console.log(form.find("input"));
    if (input.val().trim().length == 0)
        return false;
    return true;
}

$("#nav__input--search").click(function () {
    $("#nav__content--block-1").attr("data-search-result", "true");
    $("#nav__main-1").attr("data-search-focus", "true");
    $(this).focus();
    search();
});

$('#nav__input--search').on('input', function () {
    search();
});

function search() {
    var search_query = $("#nav__input--search").val().trim();
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/home/search',
        data: { name: search_query },
        success: function () {
            // Xử lý phản hồi từ server
            $("#nav__dropdown--result").load(window.location.href + " #nav__dropdown--result > *");
        },
        error: function (error) {
            // Xử lý lỗi
        }
    });
}

function selectResult(user_id) {
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/home/result/select',
        data: { user_id: user_id },
        success: function () {
            // Xử lý phản hồi từ server
            window.location.href = window.location.origin + '/profile/' + user_id;
        },
        error: function (error) {
            // Xử lý lỗi
        }
    });
}

function addResult(user_id) {
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/home/result/add',
        data: { user_id: user_id },
        success: function () {
            // Xử lý phản hồi từ server
            $("#nav__dropdown--result").load(window.location.href + " #nav__dropdown--result > *");
        },
        error: function (error) {
            // Xử lý lỗi
        }
    });
}

function deleteResult(user_id) {
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/home/result/delete',
        data: { user_id: user_id },
        success: function () {
            // Xử lý phản hồi từ server
            $("#nav__dropdown--result").load(window.location.href + " #nav__dropdown--result > *");
        },
        error: function (error) {
            // Xử lý lỗi
        }
    });
}

//Theme toggle
$('#theme-toggle').change(function () {
    if ($(this).is(':checked')) {
        $('#theme-toggle-2').prop('checked', true);
        $('html').attr('data-bs-theme', 'dark');
        document.cookie = "theme=dark" + ";path=/";
    }
    else {
        $('#theme-toggle-2').prop('checked', false);
        $('html').attr('data-bs-theme', 'light');
        document.cookie = "theme=light" + ";path=/";
    }
});

$('#theme-toggle-2').change(function () {
    if ($(this).is(':checked')) {
        $('#theme-toggle').prop('checked', true);
        $('html').attr('data-bs-theme', 'dark');
        document.cookie = "theme=dark" + ";path=/";
    }
    else {
        $('#theme-toggle').prop('checked', false);
        $('html').attr('data-bs-theme', 'light');
        document.cookie = "theme=light" + ";path=/";
    }
});

//Dropdown
$('.dropdown-menu').on('click', function (event) {
    event.stopPropagation();
});

//Tooltip
$('[data-bs-toggle="tooltip"]').each(function () {
    new bootstrap.Tooltip($(this));
});

//Scroll to top
function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function loadMyFriend() {
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/friend/loadMyFriend',
        success: function () {
            // Xử lý phản hồi từ server
            $("#nav__dropdown--friend").load(window.location.href + " #nav__dropdown--friend > *");
        },
        error: function (error) {
            // Xử lý lỗi
        }
    });
}

//iframe
function showIframe(iframe, custom) {
    var iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
    var style = iframeDoc.createElement('style');
    style.textContent = custom;

    iframeDoc.head.appendChild(style)

    if (iframe.closest('#modal__comment')) {
        var targetElement = iframeDoc.getElementById('comment-section');
        if (targetElement) {
            targetElement.scrollIntoView({ behavior: 'smooth' });
        }
        // iframe.style.height = (iframeDoc.body.scrollHeight) + 'px';
    }

    if (iframe.closest('#modal__share')) {
        iframe.style.height = (iframeDoc.body.scrollHeight) + 'px';
    }

    setTimeout(() => {
        iframe.style.opacity = '1';
    }, 100);
}