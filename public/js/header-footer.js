$(".search-bar__input").focus(function(){
    $(".search-bar__icon").addClass("hide")
    $(".navbar-left__qrcode").addClass("hide")
    $(".search__enter-btn").removeClass("hide")
})

$(".search-bar__input").focusout(function(){
    $(".search-bar__icon").removeClass("hide")
    $(".navbar-left__qrcode").removeClass("hide")
    $(".search__enter-btn").addClass("hide")
})

$(".search-bar__input").click(function(event){
    $(".navbar-left-container").attr("data-search-result","true")
});

$(document).click(function(event){
    if(!$(event.target).closest(".search-area__result").length && !event.target.className.includes("search-bar__input")){
        $(".navbar-left-container").attr("data-search-result","false")
    }
});

$(document).keyup(function(e) {
    if (e.key === "Escape") { 
        // $("*").unbind();
        // $("header").load( "home.html header", function() {});
        $(".navbar-left-container").attr("data-search-result","false")
        $(".search-bar__icon").removeClass("hide")
   }
});


