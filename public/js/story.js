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

//Upload avatar
$('#modal__upload--story .upload__select').click(function() {
    $('#modal__upload--story .upload__story').click();
})

//Preview avatar
var story = $('#modal__upload--story .upload__preview--story > img').attr('src');
$('#modal__upload--story .upload__story').change(function() {
    var file = $(this)[0].files[0];
    var reader = new FileReader();
    reader.onload = function(e) {
        $('#modal__upload--story .upload__preview--story > img').attr('src', e.target.result);
    };
    reader.readAsDataURL(file);
    if(file){
        $('#modal__upload--story .upload__select').hide()
        $('#modal__upload--story .upload__save').show()
    }
});

//Reset upload avatar
$('#modal__upload--story .upload__reset').click(function() {
    $('#modal__upload--story .upload__story').val('');
    $('#modal__upload--story .upload__preview--story > img').attr('src', story);
    $('#modal__upload--story .upload__select').show()
    $('#modal__upload--story .upload__save').hide()
});