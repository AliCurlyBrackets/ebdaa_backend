(function () {
  'use strict';

  var popup = document.getElementById('be-popup');
  if (!popup) return;

  var image = popup.getAttribute('data-popup-image') || '';
  var KEY = 'be-popup-seen:' + image;

  function wasSeen() {
    try {
      return localStorage.getItem(KEY) === '1';
    } catch (e) {
      return false;
    }
  }

  function markSeen() {
    try {
      localStorage.setItem(KEY, '1');
    } catch (e) {
      return;
    }
  }

  function close() {
    popup.hidden = true;
    markSeen();
  }

  if (!wasSeen()) {
    popup.hidden = false;
    markSeen();
  }

  var button = popup.querySelector('.be-popup-close');
  if (button) button.addEventListener('click', close);
})();
