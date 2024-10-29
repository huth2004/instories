//Event document
$(document).click(function (event) {
    //Close search result
    if (!$(event.target).closest("#nav__content--block-1").length || event.target.id == "nav__btn--close") {
        $("#nav__content--block-1").attr("data-search-result", "false");
        $("#nav__main-1").attr("data-search-focus", "false");
    }
});

$(document).keyup(function (e) {
    //
    if (e.key === "Escape") {
        $("#nav__content--block1").attr("data-search-result", "false");
        $("#nav__main1").attr("data-search-focus", "false");
    }
});

//Search bar
$("#nav__input--search").click(function () {
    $("#nav__content--block-1").attr("data-search-result", "true");
    search();
});

$("#nav__input--search").focus(function () {
    $("#nav__main-1").attr("data-search-focus", "true");
    search();
});

$("#nav__input--search").keyup(function () {
    search();
});

$('#nav__input--search').on('input', function() {
    search();
});

$("#nav__input--search").focusout(function () {
    if ($("#nav__input--search").val() == "") {
        $("#nav__main-1").attr("data-search-focus", "false");
    }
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
        document.cookie = "theme=dark";
    }
    else {
        $('#theme-toggle-2').prop('checked', false);
        $('html').attr('data-bs-theme', 'light');
        document.cookie = "theme=light";
    }
});

$('#theme-toggle-2').change(function () {
    if ($(this).is(':checked')) {
        $('#theme-toggle').prop('checked', true);
        $('html').attr('data-bs-theme', 'dark');
        document.cookie = "theme=dark";
    }
    else {
        $('#theme-toggle').prop('checked', false);
        $('html').attr('data-bs-theme', 'light');
        document.cookie = "theme=light";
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
