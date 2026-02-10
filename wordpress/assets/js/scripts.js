function cleanUrl() {
  if (window.location.hash) {
    var newURL = window.location.href.split('#')[0];
    history.replaceState({}, document.title, newURL);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  setTimeout(cleanUrl, 1000);

  contentBoxes = document.querySelectorAll('#hero-content > .content');
  slideToggles = document.querySelectorAll('#hero-controls > a');

  slideToggles.forEach(toggle => {

    toggle.addEventListener('click', () => {

      if ( !toggle.classList.contains('active') ) {
        slideToggles.forEach(toggle => {
          toggle.classList.toggle('active')
        })

        contentBoxes.forEach(box => {
          box.classList.toggle('active')
        })
      } else {
        return
      }

    })

  });

})

document.addEventListener('click', () => {
  setTimeout(cleanUrl, 500);
})