window.onscroll = function() {scrollFunction()};

function scrollFunction() 
{
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) 
    {
        document.getElementById("scrollToTopButton").style.display = "block";
    } 

    else 
    {
        document.getElementById("scrollToTopButton").style.display = "none";
    }
}

document.getElementById("scrollToTopButton").addEventListener("click", function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});


let slideIndex = 0;
showSlides();

function showSlides() {
    let slides = document.getElementsByClassName("slides");
    let dots = document.getElementsByClassName("dot");

    for (let i = 0; i < slides.length; i++) 
    {
        slides[i].style.transform = "translateX(-" + (slideIndex - 1) * 100 + "%)";
    }

    for (let i = 0; i < dots.length; i++) 
    {
        dots[i].className = dots[i].className.replace(" active", "");
    }

    slides[slideIndex - 1].classList.add("active-slide");
    dots[slideIndex - 1].className += " active";

    slideIndex++;

    if (slideIndex > slides.length) 
    {
        slideIndex = 1;
    }

    setTimeout(showSlides, 4000);
}


function scrollToSection(sectionId) 
{
    var section = document.getElementById(sectionId);
    if (section) {
        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// For Rent to set minimun Date

window.onload = function() 
{
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const currentDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;

    const datePickInput = document.querySelector('input[name="datePick"]');
    const dateDropInput = document.querySelector('input[name="dateDrop"]');
    
    datePickInput.min = currentDateTime;
    dateDropInput.min = currentDateTime;

    datePickInput.addEventListener('change', function() {
        dateDropInput.min = this.value;
    });
};