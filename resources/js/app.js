import * as htmlToImage from 'html-to-image';

window.htmlToImage = htmlToImage;

import JSZip from 'jszip';

window.JSZip = JSZip;

// Sidebar toggle & persistence
function initSidebar() {
  const toggleButtons = document.querySelectorAll('.sidebar-toggle-btn');
  if (!toggleButtons.length) return;

  function updateAriaTitles(isCollapsed) {
    toggleButtons.forEach((btn) => {
      const label = isCollapsed ? 'Perluas Sidebar' : 'Ciutkan Sidebar';
      btn.setAttribute('title', label);
      btn.setAttribute('aria-label', label);
    });
  }

  // Set initial labels based on current class
  updateAriaTitles(document.documentElement.classList.contains('sidebar-collapsed'));

  toggleButtons.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const isCollapsed = document.documentElement.classList.toggle('sidebar-collapsed');
      try {
        localStorage.setItem('sidebar_collapsed', isCollapsed ? 'true' : 'false');
      } catch (err) {}
      updateAriaTitles(isCollapsed);
    });
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initSidebar);
} else {
  initSidebar();
}
