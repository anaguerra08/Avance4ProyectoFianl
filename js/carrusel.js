let currentIndex = 0;

document.querySelector('.next').addEventListener('click', function() {
    const slider = document.querySelector('.slider ul');
    const slides = document.querySelectorAll('.slider li');
    const maxIndex = slides.length / 4 - 1; 
    
    if (currentIndex < maxIndex) {
        currentIndex++;
    } else {
        currentIndex = 0;
    }
    
    slider.style.marginLeft = `-${currentIndex * 100}%`;
});

document.querySelector('.prev').addEventListener('click', function() {
    const slider = document.querySelector('.slider ul');
    const slides = document.querySelectorAll('.slider li');
    
    if (currentIndex > 0) {
        currentIndex--;
    } else {
        currentIndex = maxIndex; 
    }
    
    slider.style.marginLeft = `-${currentIndex * 100}%`;
});

const especies = document.querySelector("#especies");
const huevo = document.querySelector("#huevo");
const ramen = document.querySelector("#ramen");
const bowl = document.querySelector("#bowl");

window.addEventListener("scroll", () => {
    let scrolly = window.scrollY;
    console.log(scrolly);

    especies.style.bottom = scrolly * .13 + "px";
    huevo.style.bottom = scrolly * .1 + "px";
    ramen.style.bottom = scrolly * .05 + "px";
    bowl.style.bottom = scrolly * 0 + "px";
})