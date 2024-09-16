$(".story-btn-left").click(function(){
    let e = $(".story-container")
    $(".story-container").scrollLeft(e.scrollLeft()-256)
})

$(".story-btn-right").click(function(){
    let e = $(".story-container")
    $(".story-container").scrollLeft(e.scrollLeft()+256)
})

$(".story-container").scroll(function(){
    let e = $(".story-container")
    if(e.scrollLeft()==0){
        $(".story-btn-left").hide()
    }
    else if(e.scrollLeft() + e.innerWidth() >= e[0].scrollWidth-1){
        $(".story-btn-right").hide()
    }
    else{
        $(".story-btn-left").show()
        $(".story-btn-right").show()
    }
})


