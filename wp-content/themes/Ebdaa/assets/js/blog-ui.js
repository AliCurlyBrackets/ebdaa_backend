document.addEventListener('click', function (e) {
	var button = e.target.closest('#cp');
	if (!button || !navigator.clipboard) return;
	navigator.clipboard.writeText(location.href);
	button.textContent = 'تم النسخ ✓';
});
