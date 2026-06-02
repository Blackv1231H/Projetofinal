document.addEventListener("DOMContentLoaded", () => {

    const track = document.querySelector(".carousel-track");

    if (!track) return;

    track.innerHTML += track.innerHTML;

    let position = 0;

    function animar() {

        position += 1; // velocidade

        if(position >= track.scrollWidth / 2){
            position = 0;
        }

        track.style.left = `-${position}px`;

        requestAnimationFrame(animar);
    }

    animar();

});