$(".search-bar__input").focus(function(){
    $(".search-bar__icon").addClass("hide")
})

$(".search-bar__input").focusout(function(){
    $(".search-bar__icon").removeClass("hide")
})

$(".search-bar__input").on("click", function(event){
    $(".navbar-left-container").attr("data-search-result","true")
});

$(document).on("click", function(event){
    if(!$(event.target).closest(".search-area__result").length && !event.target.className.includes("search-bar__input")){
        $(".navbar-left-container").attr("data-search-result","false")
    }
});

