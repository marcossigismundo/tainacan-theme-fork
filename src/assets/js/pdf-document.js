/**
 * PDF document of the item page, without a PDF library.
 *
 * A computer gets the browser's own reader in a frame; a touch screen keeps the
 * cover and gets two buttons: open the PDF in the device's reader, download it.
 * An iPad counts as a touch screen even with a keyboard and trackpad: Safari
 * on iPadOS then reports a fine pointer and a Mac platform, and its reader in a
 * frame cannot be fitted to the width.
 * The frame is created only on a computer, so a phone never fetches the PDF.
 *
 * The readers open a PDF at 100% unless the address says otherwise, so a narrow
 * frame cut the page. The open parameters ask for the width of the frame, and
 * the readers keep it when the frame changes size: view=FitH for Chrome and
 * Edge, zoom=page-width for Firefox. Safari ignores both and fits the page.
 */
(function () {
	'use strict';

	var desktop = window.matchMedia('(hover: hover) and (pointer: fine) and (min-width: 783px)');
	var ipad = /Mac/.test(navigator.platform || '') && navigator.maxTouchPoints > 1;
	var texts = window.tainacanInterfacePdf || {};
	var FIT_WIDTH = '#view=FitH&zoom=page-width';

	function frame(box) {
		var iframe = document.createElement('iframe');
		iframe.className = 'tt2-pdf__frame';
		iframe.src = box.getAttribute('data-src').split('#')[0] + FIT_WIDTH;
		iframe.title = (texts.frameTitle || '%s').replace('%s', box.getAttribute('data-title') || '');
		iframe.loading = 'lazy';
		box.appendChild(iframe);
		box.classList.add('is-framed');
	}

	function actions(box) {
		var url = box.getAttribute('data-src');
		var bar = box.querySelector('.tt2-pdf__actions');
		if (!bar) { return; }
		bar.hidden = false;

		// Buttons, not links: Tainacan opens its lightbox from the first link of a slide.
		bar.addEventListener('click', function (event) {
			var button = event.target.closest('button');
			if (!button) { return; }
			event.preventDefault();
			event.stopPropagation();
			if (button.hasAttribute('data-tt2-pdf-open')) {
				window.open(url, '_blank', 'noopener');
				return;
			}
			if (button.hasAttribute('data-tt2-pdf-download')) {
				var link = document.createElement('a');
				link.href = url;
				link.download = box.getAttribute('data-title') || '';
				link.rel = 'noopener';
				document.body.appendChild(link);
				link.click();
				link.remove();
			}
		});
	}

	function start() {
		document.querySelectorAll('[data-tt2-pdf]').forEach(function (box) {
			if (desktop.matches && !ipad) {
				frame(box);
			} else {
				actions(box);
			}
		});
	}

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', start);
	} else {
		start();
	}
}());
