const imagem = document.querySelectorAll(".pao")
imagem.forEach((item)=>{
    item.style.transition = "transform 0.3s ease"

item.addEventListener("mouseenter", () => {
  item.style.transform = "scale(1.1)"; 

  
});
item.addEventListener("mouseleave", () => {
  item.style.transform = "scale(1)"; 

  
});






});





