var user_id = $("#user_id").val();
var profile_id = $("#profile_id").val();

//Upload avatar
$('#modal__upload--avt .upload__select').click(function() {
    $('#modal__upload--avt .upload__avt').click();
})

//Preview avatar
var avt = $('#modal__upload--avt .upload__preview--avt > img').attr('src');
$('#modal__upload--avt .upload__avt').change(function() {
    var file = $(this)[0].files[0];
    var reader = new FileReader();
    reader.onload = function(e) {
        $('#modal__upload--avt .upload__preview--avt > img').attr('src', e.target.result);
    };
    reader.readAsDataURL(file);
    if(file){
        $('#modal__upload--avt .upload__select').hide()
        $('#modal__upload--avt .upload__save').show()
    }
});

//Reset upload avatar
$('#modal__upload--avt .upload__reset').click(function() {
    $('#modal__upload--avt .upload__avt').val('');
    $('#modal__upload--avt .upload__preview--avt > img').attr('src', avt);
    $('#modal__upload--avt .upload__select').show()
    $('#modal__upload--avt .upload__save').hide()
});

var user_id = $("#user_id").val();
var profile_id = $("#profile_id").val();

//Upload cover
$('#modal__upload--cover .upload__select').click(function() {
    $('#modal__upload--cover .upload__cover').click();
})

//Preview cover
var cover = $('#modal__upload--cover .upload__preview--cover > img').attr('src');
$('#modal__upload--cover .upload__cover').change(function() {
    var file = $(this)[0].files[0];
    var reader = new FileReader();
    reader.onload = function(e) {
        $('#modal__upload--cover .upload__preview--cover > img').attr('src', e.target.result);
    };
    reader.readAsDataURL(file);
    if(file){
        $('#modal__upload--cover .upload__select').hide()
        $('#modal__upload--cover .upload__save').show()
    }
});

//Reset upload cover
$('#modal__upload--cover .upload__reset').click(function() {
    $('#modal__upload--cover .upload__cover').val('');
    $('#modal__upload--cover .upload__preview--cover > img').attr('src', cover);
    $('#modal__upload--cover .upload__select').show()
    $('#modal__upload--cover .upload__save').hide()
});

//pin and unpin navbar
$(document).scroll(function() {
    const rect = $(".profile__content")[0].getBoundingClientRect();
    if(rect.y <= 120){
        $(".profile__nav").attr("data-nav-fixed","true");
    }
    else if(rect.y > 120){
        $(".profile__nav").attr("data-nav-fixed","false");
    }
});

//SSE
if (typeof(EventSource) !== "undefined") {
    var friend_id = profile_id;
    var source = new EventSource(window.location.origin + "/profile_sse.php?user_id=" + user_id + "&friend_id=" + friend_id);
    source.onmessage = function() {
        $(".profile__overview").load(window.location.href + " .profile__overview > *", function (){});
        $(".profile__action").load(window.location.href + " .profile__action > *", function (){});
        $(".profile__card--friend").load(window.location.href + " .profile__card--friend > *", function (){});
    };
} else {
    console.log("Trình duyệt của bạn không hỗ trợ SSE.");
}