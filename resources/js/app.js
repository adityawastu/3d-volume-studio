import * as htmlToImage from 'html-to-image';
import { initStudioLogo } from './studio-logo.js';

window.htmlToImage = htmlToImage;

import JSZip from 'jszip';

window.JSZip = JSZip;

// Sidebar toggle & persistence
function initSidebar() {
  const toggleButton = document.getElementById('sidebar-toggle');
  if (!toggleButton) return;

  const root = document.documentElement;
  const sidebar = document.getElementById('app-sidebar');

  function updateToggle() {
    const isCollapsed = root.classList.contains('sidebar-collapsed');
    const isHoverExpanded = root.classList.contains('sidebar-hover-expanded');
    let label = 'Ciutkan Sidebar';
    if (isCollapsed) {
      label = isHoverExpanded ? 'Pertahankan Sidebar Terbuka' : 'Perluas Sidebar';
    }

    toggleButton.setAttribute('title', label);
    toggleButton.setAttribute('aria-label', label);
    toggleButton.setAttribute('aria-expanded', String(!isCollapsed || isHoverExpanded));
  }

  function setCollapsed(isCollapsed) {
    root.classList.remove('sidebar-hover-expanded');
    root.classList.toggle('sidebar-collapsed', isCollapsed);
    try {
      localStorage.setItem('sidebar_collapsed', isCollapsed ? 'true' : 'false');
    } catch {}
    updateToggle();
  }

  updateToggle();

  toggleButton.addEventListener('click', () => {
    setCollapsed(!root.classList.contains('sidebar-collapsed'));
  });

  sidebar.addEventListener('pointerenter', (event) => {
    if (event.pointerType !== 'mouse' || !root.classList.contains('sidebar-collapsed')) return;

    root.classList.add('sidebar-hover-expanded');
    updateToggle();
  });

  sidebar.addEventListener('pointerleave', () => {
    if (root.classList.contains('sidebar-hover-expanded')) {
      root.classList.remove('sidebar-hover-expanded');
      updateToggle();
    }
  });

  sidebar.addEventListener('click', (event) => {
    const summary = event.target.closest('summary');
    if (!summary || !root.matches('.sidebar-collapsed:not(.sidebar-hover-expanded)')) return;

    event.preventDefault();
    setCollapsed(false);
    summary.parentElement.open = true;
  });
}

function initMobileNavigation() {
  const dialog = document.getElementById('mobile-navigation');
  if (!dialog) return;

  const sidebar = document.getElementById('app-sidebar');
  const navigation = document.getElementById('app-navigation');
  const mobileContent = document.getElementById('mobile-navigation-content');
  const toggle = document.getElementById('mobile-navigation-toggle');
  const closeButton = document.getElementById('mobile-navigation-close');
  const desktop = window.matchMedia('(min-width: 64rem)');

  function placeNavigation() {
    if (desktop.matches && dialog.open) {
      dialog.close();
    }

    (desktop.matches ? sidebar : mobileContent).append(navigation);
  }

  placeNavigation();
  desktop.addEventListener('change', placeNavigation);

  toggle.addEventListener('click', () => {
    dialog.showModal();
    toggle.setAttribute('aria-expanded', 'true');
    closeButton.focus();
  });

  closeButton.addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });
  dialog.addEventListener('close', () => {
    toggle.setAttribute('aria-expanded', 'false');
    if (!desktop.matches) {
      toggle.focus({ preventScroll: true });
    }
  });
}

function initLayout() {
  initSidebar();
  initMobileNavigation();
  initStudioLogo();

  const dateFilters = document.getElementById('dashboard-date-filters');
  if (dateFilters) {
    const wideScreen = window.matchMedia('(min-width: 40rem)');
    const hasCustomPeriod = dateFilters.open;
    const updateDateFilters = () => {
      dateFilters.open = wideScreen.matches || hasCustomPeriod;
    };

    updateDateFilters();
    wideScreen.addEventListener('change', updateDateFilters);
  }
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initLayout);
} else {
  initLayout();
}
