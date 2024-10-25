var user_id = $("#user_id").val();
var profile_id = $("#profile_id").val();

function handleScroll() {
    const rect = $(".profile__content")[0].getBoundingClientRect();
    if(rect.y <= 120){
        $(".profile__nav").attr("data-nav-fixed","true");
    }
    else if(rect.y > 120){
        $(".profile__nav").attr("data-nav-fixed","false");
    }
}

$(document).scroll(handleScroll);

//SSE for friend status
if (typeof(EventSource) !== "undefined") {
    var friend_id = profile_id;
    var source = new EventSource(window.location.origin + "/friend_status.php?user_id=" + user_id + "&friend_id=" + friend_id);
    source.onmessage = function() {
        $(".profile__overview").load(window.location.href + " .profile__overview > *", function (){});
        $(".profile__action").load(window.location.href + " .profile__action > *", function (){});
        $(".profile__card--friend").load(window.location.href + " .profile__card--friend > *", function (){});
    };
} else {
    console.log("Trình duyệt của bạn không hỗ trợ SSE.");
}