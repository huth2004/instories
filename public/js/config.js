//Tooltip
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
})

//Scroll to top
function scrollToTop() {
    window.scrollTo({top: 0, behavior: 'smooth'});
}

//header and footer
$("#nav__input--search").focus(function(){
    $("#nav__main-1").attr("data-search-focus","true")
})

$("#nav__input--search").focusout(function(){
    if($("#nav__input--search").val() == ""){
        $("#nav__main-1").attr("data-search-focus","false")
    }
})
    

$("#nav__input--search").click(function(event){
    $("#nav__content--block-1").attr("data-search-result","true")
});

$(document).click(function(event){
    if(!$(event.target).closest("#nav__content--block-1").length || event.target.id == "nav__btn--close"){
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