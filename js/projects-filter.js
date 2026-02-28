/**
 * Projects Filter Toggle Functionality
 */

document.addEventListener( 'DOMContentLoaded', function() {
	const filterTitles = document.querySelectorAll( '.projects-page .filter-title' );

	filterTitles.forEach( ( title ) => {
		title.addEventListener( 'click', function() {
			const filterGroup = this.closest( '.filter-group' );
			if ( filterGroup ) {
				filterGroup.classList.toggle( 'active' );
			}
		} );

		// Allow keyboard navigation
		title.addEventListener( 'keydown', function( e ) {
			if ( e.key === 'Enter' || e.key === ' ' ) {
				e.preventDefault();
				this.click();
			}
		} );
	} );
} );
