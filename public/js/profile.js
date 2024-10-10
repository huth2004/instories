$(document).scroll(function() {
    const e1 = document.getElementsByClassName("main__content")[0];
    const rect = e1.getBoundingClientRect();
    const e2 = document.getElementsByClassName("profile__navbar")[0];
    if(rect.y <= 111){
        e2.setAttribute("data-fixed","true");
    }
    else if(rect.y > 111){
        e2.setAttribute("data-fixed","false");
    }
});