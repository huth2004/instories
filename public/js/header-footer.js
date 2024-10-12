$("#nav__input--search").focus(function(){
    $("#nav__main-1").attr("data-search-focus","true")
})

$("#nav__input--search").focusout(function(){
    $("#nav__main-1").attr("data-search-focus","false")
})

$("#nav__input--search").click(function(event){
    $("#nav__content--block-1").attr("data-search-result","true")
});

$(document).click(function(event){
    if(!$(event.target).closest("#nav__dropdown--result").length && !event.target.className.includes("nav__input--search")){
        $("#nav__content--block-1").attr("data-search-result","false")
    }
});

$(document).keyup(function(e) {
    if (e.key === "Escape") { 
        // $("*").unbind();
        // $("header").load( "home.html header", function() {});
        $("#nav__content--block1").attr("data-search-result","false")
        $("#nav__main1").attr("data-search-focus","false")
   }
});


