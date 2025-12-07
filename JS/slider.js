let slideIndex = 0;
showSlides();

function showSlides() {
  let i;
  //gets all elements
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  //Hide all slides
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  //Move to next slide
  slideIndex++;
  if (slideIndex > slides.length) {slideIndex = 1} 
  //Remove “active” class from all dots(so none are highlighted yet)   
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace("active", "");
  }
  //Show the current slide and highlight its dot
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
  //Auto-change slides every 2 seconds
  setTimeout(showSlides, 2000); // Change image every 2 seconds
}