//Post upload option
$('.post__upload').click(function () {
    $('.upload__text > textarea').focus();
});

$('.post__item--text').on('click', function () {
    $('.post__upload').click();
})

$('.post__item--image').on('click', function () {
    $('.post__upload').click();
    $('.upload__item--image').click();
})

$('.post__item--video').on('click', function () {
    $('.post__upload').click();
    $('.upload__item--video').click();
})

//Post upload status
$('.upload__privacy > select').on('change', function () {
    var option = $(this).val();
    if (option == 'public') {
        $('.upload__privacy--public').show();
        $('.upload__privacy--friends').hide();
        $('.upload__privacy--private').hide();
    }
    else if (option == 'friends') {
        $('.upload__privacy--friends').show();
        $('.upload__privacy--public').hide();
        $('.upload__privacy--private').hide();
    }
    else {
        $('.upload__privacy--private').show();
        $('.upload__privacy--friends').hide();
        $('.upload__privacy--public').hide();
    }
});

//Auto resize textarea
var $textarea = $('textarea');
$textarea.on('input', function () {
    autoResize(this);
});

function autoResize(element) {
    element.style.height = 'auto';
    element.style.height = (element.scrollHeight) + 'px';
}

function resizeTextarea(rows) {
    $textarea.attr('rows', rows);
    $textarea.trigger('input');
}

//Upload post
function uploadPost(e) {
    var $fields = $(e).find('[name="post_text"], [name=post_image], [name=post_video]');

    var isValid = false;

    $fields.each(function () {
        var $this = $(this);
        if ($this.attr('type') === 'file') {
            if ($this[0].files.length > 0) {
                isValid = true;
                return false;
            }
        } else {
            if ($this.val().trim() !== '') {
                isValid = true;
                return true;
            }
        }
    });

    if (!isValid) {
        alert('Bài viết không được để trống');
    }

    return isValid;
}

//Upload image and video
$('.upload__item').on('click', function (event) {
    event.stopPropagation();
    $(this).find('input').click();
})

$('.upload__item > input').on('click', function (event) {
    event.stopPropagation();
});

$('.upload__item > input').on('change', function () {
    resizeTextarea(1);
    $('.upload__preview').hide();

    var file = $(this)[0].files[0];
    var reader = new FileReader();
    var file = $(this)[0].files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function (e) {
            var type = file.type.split('/')[0];
            if (type === 'image') {
                $('.upload__item--video > input').val('');
                $('.upload__preview > img').attr('src', e.target.result).show();
                $('.upload__preview--image').show();
            } else if (type === 'video') {
                $('.upload__item--image > input').val('');
                $('.upload__preview > video').attr('src', e.target.result).show();
                $('.upload__preview--video').show();
            }
        };
        reader.readAsDataURL(file);
    }
})

//Delete image and video preview
$('.upload__btn--delete').on('click', function () {
    $('.upload__preview').hide();
    $('.upload__item > input').val('');
    $('.upload__preview > img').attr('src', '');
    $('.upload__preview > video').attr('src', '');
    resizeTextarea(4);
});

//Play video preview
$('.upload__btn--play').on('click', function () {
    var video = $(this).siblings('video')[0];
    if (video.paused) {
        video.play();
        $(this).hide();
    } else {
        video.pause();
        $(this).show();
    }
});

$('.upload__preview--video > video').on('click', function () {
    if (this.paused) {
        this.play();
        $(this).siblings('.upload__btn--play').hide();
    } else {
        this.pause();
        $(this).siblings('.upload__btn--play').show();
    }
})

//Modal
$('#modal__comment').on('hidden.bs.modal', function () {
    var src = $(this).find('iframe').attr('src');
    var postId = src.split('/').pop();
    $('.post-card[post-id="' + postId + '"][type="post"] .post__btn').load(window.location.href + ' .post-card[post-id="' + postId + '"][type="post"] .post__btn > *');
    $('.post-card[post-id="' + postId + '"][type="share"] .post__btn').load(window.location.href + ' .post-card[post-id="' + postId + '"][type="share"] .post__btn > *');
});
//Like post
function likePost(postId, token) {
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/post/likepost',
        data: { post_id: postId, token: token },
        success: function (response) {
            if (response.success) {
                var $like1 = $('.post-card[post-id="' + postId + '"][type="post"] .post__like');
                var $likeIcon1 = $like1.find('i');
                var $likeCount1 = $like1.find('p');
                var currentLikes1 = parseInt($likeCount1.text());

                var $like2 = $('.post-card[post-id="' + postId + '"][type="share"] .post__like');
                var $likeIcon2 = $like2.find('i');
                var $likeCount2 = $like2.find('p');
                var currentLikes2 = parseInt($likeCount2.text());

                if (response.liked) {
                    $likeIcon1.removeClass('fa-regular').addClass('fa-solid text-danger');
                    $likeCount1.text(currentLikes1 + 1);
                    $likeIcon2.removeClass('fa-regular').addClass('fa-solid text-danger');
                    $likeCount2.text(currentLikes2 + 1);
                } else {
                    $likeIcon1.removeClass('fa-solid text-danger').addClass('fa-regular');
                    $likeCount1.text(currentLikes1 - 1);
                    $likeIcon2.removeClass('fa-solid text-danger').addClass('fa-regular');
                    $likeCount2.text(currentLikes2 - 1);
                }
            }
        },
        error: function (error) {
            console.error('Error:', error);
        }
    });
}

//Comment post
function showComment(postId) {
    $('#modal__comment').find('iframe').attr('src', '/post/' + postId);
    $('#modal__comment').find('iframe').css('opacity', '0');
}

function commentPost(postId, token) {
    var content = $('#comment-section').find('textarea').val()
    if (content.trim() === '') return;
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/post/commentpost',
        data: { post_id: postId, content: content, token: token },
        success: function (response) {
            if (response.success) {
                $('#comment-section').load(window.location.href + ' #comment-section > *');
                $('.post__btn').load(window.location.href + ' .post__btn > *');
            }
        },
        error: function (error) {
            console.error('Error:', error);
        }
    });
}

//Edit comment
var lastCommentContent = '';
function showEditComment(commentId) {
    var commentCard = $('.comment-card[comment-id="' + commentId + '"]');
    commentCard.find('.comment__content').hide();
    lastCommentContent = commentCard.find('textarea').text();

    var textarea = commentCard.find('textarea');
    textarea.show();
    autoResize(textarea[0]);
    textarea.focus();
    textarea[0].selectionStart = textarea[0].selectionEnd = textarea[0].value.length;

    commentCard.find('.dropend').hide();
    commentCard.find('.comment__btn').last().show().css('display', 'flex');

    $(document).on('click', function (event) {
        if (!$(event.target).closest(commentCard).length) {
            commentCard.find('.comment__content').show();
            textarea.val(lastCommentContent);
            textarea.hide();
            commentCard.find('.dropend').show();
            commentCard.find('.comment__btn').last().hide();
            $(document).off('click');
        }
    })
}

function editComment(commentId, token) {
    var content = $('.comment-card[comment-id="' + commentId + '"] textarea').val();
    if (content.trim() === '') return;
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/post/editcomment',
        data: { comment_id: commentId, content: content, token: token },
        success: function (response) {
            if (response.success) {
                $('#comment-section').load(window.location.href + ' #comment-section > *');
                $('.post__btn').load(window.location.href + ' .post__btn > *');
            }
        },
        error: function (error) {
            console.error('Error:', error);
        }
    });
}

//Remove comment
function showRemoveComment(commentId, token) {
    $('#modal__remove--comment').modal('show');
    $('#modal__remove--comment').find('.btn-danger').click(removeComment.bind(null, commentId, token));
}

function removeComment(commentId, token) {
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/post/removecomment',
        data: { comment_id: commentId, token: token },
        success: function (response) {
            if (response.success) {
                $('#comment-section').load(window.location.href + ' #comment-section > *');
                $('.post__btn').load(window.location.href + ' .post__btn > *');
            }
        },
        error: function (error) {
            console.error('Error:', error);
        }
    });
    $('#modal__delete--comment').find('.btn-danger').off('click');

}

//Hide comment
function hideComment(commentId) {
    var $comment = $('.comment-card[comment-id="' + commentId + '"]');
    $comment.hide();
}

//Share post
function sharePost(postId) {
    $('#modal__share').find('iframe').attr('src', '/post/' + postId);
    $('#modal__share').find('#share-post_id').val(postId);
    $('#modal__share').find('iframe').css('opacity', '0');
}

//View post
$(document).ready(function () {
    const options = {
        root: null,
        rootMargin: '0px',
        threshold: Array.from({ length: 101 }, (_, i) => i / 100) // 0, 0.01, 0.02, ..., 1
    };

    // Lưu trữ các bài viết đã xem
    let visiblePosts = {};
    let currentViewTimer = null;
    let currentPostId = null;

    const observer = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                const $postElement = $(entry.target);
                const postId = $postElement.attr('post-id');

                if (entry.isIntersecting && $postElement.attr('viewed') == 'false') {
                    // Cập nhật intersection ratio cho post hiện tại
                    visiblePosts[postId] = entry.intersectionRatio;
                } else {
                    // Loại bỏ post khỏi danh sách khi không còn trong viewport
                    delete visiblePosts[postId];

                    // Nếu post bị loại bỏ là post đang đếm view, hủy bộ đếm
                    if (postId === currentPostId) {
                        clearCurrentViewTimer();
                    }
                }

                // Sau khi cập nhật visiblePosts, xác định post có độ hiển thị cao nhất
                const prioritizedPost = getMostVisiblePost();

                if (prioritizedPost) {
                    if (currentPostId !== prioritizedPost.id) {
                        // Nếu đang đếm cho một post khác, hủy bộ đếm hiện tại
                        clearCurrentViewTimer();

                        // Bắt đầu bộ đếm cho post ưu tiên mới
                        startViewTimer(prioritizedPost.id);
                    }
                } else {
                    // Không có post nào được hiển thị, hủy bộ đếm nếu có
                    clearCurrentViewTimer();
                }
            }
        });
    }, options);

    // Theo dõi tất cả các bài viết
    $('.post-card').each(function () {
        observer.observe(this);
    });

    function getMostVisiblePost() {
        let maxRatio = 0;
        let topPostId = null;

        for (const [id, ratio] of Object.entries(visiblePosts)) {
            if (ratio > maxRatio) {
                maxRatio = ratio;
                topPostId = id;
            }
        }

        if (topPostId) {
            return { id: topPostId, ratio: maxRatio };
        }
        return null;
    }

    function startViewTimer(postId) {
        currentPostId = postId;
        currentViewTimer = setTimeout(function () {
            incrementView(postId, $('.views').attr('token'));
            currentPostId = null;
            currentViewTimer = null;
        }, 5000);
    }

    function clearCurrentViewTimer() {
        if (currentViewTimer) {
            clearTimeout(currentViewTimer);
            currentViewTimer = null;
            currentPostId = null;
        }
    }

    function incrementView(postId, token) {
        $.ajax({
            type: 'POST',
            url: window.location.origin + '/post/viewpost',
            data: { post_id: postId, token: token },
            success: function (response) {
                if (response.success) {
                    // Cập nhật số lượt xem trên giao diện
                    const $views1 = $('.post-card[post-id="' + postId + '"][type="post"] .views');
                    let currentViews1 = parseInt($views1.text());
                    const $views2 = $('.post-card[post-id="' + postId + '"][type="share"] .views');
                    let currentViews2 = parseInt($views2.text());

                    $('.post-card[post-id="' + postId + '"][type="post"]').attr('viewed', 'true');
                    $views1.text(currentViews1 + 1);
                    $('.post-card[post-id="' + postId + '"][type="share"]').attr('viewed', 'true');
                    $views2.text(currentViews1 + 1);
                }
            },
            error: function (error) {
                console.error('Error:', error);
            }
        });
    }
});

//iframe
const comment = document.querySelector('#modal__comment iframe');
const share = document.querySelector('#modal__share iframe');

comment.onload = function () {
    var custom = `
        // body{
        //     overflow: hidden;
        // }
        header, footer {
            display: none!important;
        }
        main {
            margin: 0;
            padding: 0!important;
        }
        .main-mid-container {
            margin: 0;
        }
        .main-mid__post {
            margin: 0;
        }
        .post-card{
            border-radius: 0;
        }
    `;
    showIframe(comment, custom);
}

share.onload = function () {
    var custom = `
        body{
            overflow: hidden;
        }
        header, footer {
            display: none!important;
        }
        main {
            margin: 0;
            padding: 0!important;
        }
        .main-mid-container {
            margin: 0;
        }
        .main-mid__post {
            margin: 0;
        }
        .post-card{
            border-radius: 0;
        }
        .post__avt {
            border-radius: 0.5rem!important;
        }
        .post__more {
            display: none;
        }
        .post__footer {
            display: none;
        }
        .comment-container {
            display: none;
        }
    `;
    showIframe(share, custom);
}