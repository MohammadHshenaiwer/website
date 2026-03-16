function playSong() {

    let audio = document.querySelector('#theSong');
    if (audio.paused) {
        audio.play(); // If the audio is paused, start playing it
    } else if( audio.play) {
        audio.pause(); // If the audio is playing, pause it
    }

}

function toggleSlider() {
    let slider = document.querySelector("#myCarousel");
    if (slider.style.opacity === "1" || slider.style.opacity === "") {
      slider.style.opacity = "0"; // Lower the opacity
    } else {
      slider.style.opacity = "1"; // Restore full opacity
    }
  }