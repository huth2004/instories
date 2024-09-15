$(".story-btn-left").click(function(){
    let e = $(".story-container")
    $(".story-container").scrollLeft(e.scrollLeft()-256)
    scroll_btn(".story-container",".story-btn-left",".story-btn-right")
})

$(".story-btn-right").click(function(){
    let e = $(".story-container")
    $(".story-container").scrollLeft(e.scrollLeft()+256)
    scroll_btn(".story-container",".story-btn-left",".story-btn-right")
})

function scroll_btn(container,left,right){
    let e = $(container)
    if($(container).scrollLeft()==0){
        $(left).hide();
    }
    else if(e.scrollLeft() + e.innerWidth() >= e[0].scrollWidth){
        $(right).hide()
    }
    else{
        $(right).show()
        $(left).show()
    }
}

