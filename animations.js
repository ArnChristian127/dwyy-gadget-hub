anime({
    targets: '.ease-up',
    opacity: [0, 1],
    translateY: [150, 0],
    duration: 2000,
    easing: 'easeInOutExpo'
});
anime({
    targets: '.fade-in',
    opacity: [0, 1],
    duration: 2000,
    easing: 'easeInOutQuad'
})
anime({
    targets: '.staggering',
    translateY: [150, 0],
    opacity: [0, 1],
    duration: 3000,
    delay: anime.stagger(200)
});
const box = document.querySelectorAll('.card').forEach(box => {
    box.addEventListener('mouseenter', () => {
        anime({
            targets: box,
            translateY: -15,
            boxShadow: ["0px, 0px, 0px","0px 0px 10px rgb(63, 63, 63)"],
            duration: 300,
            easing: 'easeInOutExpo'
        });
    });
    box.addEventListener('mouseleave', () => {
        anime({
            targets: box,
            translateY: 0,
            duration: 300,
            boxShadow: ["0px 0px 10px rgb(63, 63, 63)", "0px 0px 0px"],
            easing: 'easeInOutExpo'
        });
    });
});