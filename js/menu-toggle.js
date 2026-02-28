/**
 * Mobile Menu Toggle
 */
document.addEventListener('DOMContentLoaded', function() {
	const menuToggle = document.querySelector('.menu-toggle');
	const primaryMenu = document.getElementById('primary-menu');
	const mainNav = document.querySelector('.main-navigation');

	if (menuToggle && primaryMenu) {
		menuToggle.addEventListener('click', function(e) {
			e.preventDefault();
			
			// Toggle the menu
			mainNav.classList.toggle('toggled');
			
			// Update aria-expanded
			const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
			menuToggle.setAttribute('aria-expanded', !isExpanded);
		});

		// Close menu when clicking a link
		const menuLinks = primaryMenu.querySelectorAll('a');
		menuLinks.forEach(link => {
			link.addEventListener('click', function() {
				mainNav.classList.remove('toggled');
				menuToggle.setAttribute('aria-expanded', 'false');
			});
		});
	}

	// Sticky Header on Scroll
	const header = document.querySelector('.site-header');
	let lastScrollTop = 0;

	window.addEventListener('scroll', function() {
		const currentScroll = window.pageYOffset || document.documentElement.scrollTop;

		if (currentScroll > 50) {
			// Add sticky class when scrolled down more than 50px
			header.classList.add('sticky');
		} else {
			// Remove sticky class when near top
			header.classList.remove('sticky');
		}

		lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
	});
});
