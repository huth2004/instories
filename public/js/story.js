$(".story__btn-left").click(function () {
    let e = $(".story-container")
    if(e.scrollLeft() < 256*2){
        e.scrollLeft(0)
    }
    else{
        e.scrollLeft(e.scrollLeft() - 256)
    }
})

$(".story__btn-right").click(function () {
    let e = $(".story-container")
    if(e.scrollLeft() + e.innerWidth() >= e[0].scrollWidth - 1){
        e.scrollLeft(e[0].scrollWidth - e.innerWidth())
    }
    else{
        e.scrollLeft(e.scrollLeft() + 256)
    }
})

$(".story-container").scroll(function () {
    let e = $(".story-container")
    if (e.scrollLeft() == 0) {
        $(".story__btn-left").hide()
    }
    else if (e.scrollLeft() + e.innerWidth() >= e[0].scrollWidth - 1) {
        $(".story__btn-right").hide()
    }
    else {
        $(".story__btn-left").show()
        $(".story__btn-right").show()
    }
})