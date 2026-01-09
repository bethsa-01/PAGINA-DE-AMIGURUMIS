const imge = document.querySelectorAll(".contim");

imge.forEach(img => {
    img.addEventListener('mouseenter', () => {
        img.classList.add('zoom');
    });
    img.addEventListener('mouseleave', () => {
        img.classList.remove('zoom');
    });
});
