$(document).scroll(function() {
    const e1 = document.getElementsByClassName("profile__content")[0];
    const rect = e1.getBoundingClientRect();
    const e2 = document.getElementsByClassName("profile__nav")[0];
    if(rect.y <= 120){
        e2.setAttribute("data-nav-fixed","true");
    }
    else if(rect.y > 120){
        e2.setAttribute("data-nav-fixed","false");
    }
});