/* Editor preview of the server-rendered WebSpeaker Search block. */
( function ( blocks, blockEditor, element, i18n ) {
	const el = element.createElement;

	blocks.registerBlockType( 'webspeaker/search', {
		/** Shows a compact search field placeholder; the widget draws the real search bar on the public site. */
		edit: function () {
			const label = i18n.__( 'WebSpeaker search', 'webspeaker' );
			return el(
				'div',
				blockEditor.useBlockProps( {
					title: i18n.__( 'The search bar appears on the public site.', 'webspeaker' ),
					style: {
						display: 'inline-flex',
						alignItems: 'center',
						justifyContent: 'space-between',
						gap: '8px',
						width: '200px',
						maxWidth: '100%',
						boxSizing: 'border-box',
						padding: '6px 6px 6px 14px',
						border: '1px solid #c3c4c7',
						borderRadius: '999px',
						background: '#fff',
						color: '#757575',
						fontSize: '14px',
						lineHeight: '1.4',
						whiteSpace: 'nowrap',
					},
				} ),
				el( 'span', { style: { overflow: 'hidden', textOverflow: 'ellipsis' } }, label ),
				// Inline icon, because the editor canvas iframe does not load Dashicons.
				el(
					'svg',
					{ viewBox: '0 0 24 24', width: 18, height: 18, 'aria-hidden': 'true', style: { flex: '0 0 auto' } },
					el( 'path', {
						fill: '#1e1e1e',
						d: 'M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z',
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.element, window.wp.i18n );
