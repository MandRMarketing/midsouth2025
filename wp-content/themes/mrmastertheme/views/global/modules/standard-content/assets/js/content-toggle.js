//Shows & hides an element from a button in the content: <button class="content-toggle" aria-expanded="true" aria-controls="element-id">
(function () {
    document.querySelectorAll('.content-toggle[aria-controls]').forEach(function (button) {
        var target = document.getElementById(button.getAttribute('aria-controls'));
        if (!target) return;

        button.addEventListener('click', function () {
            var isOpen = button.getAttribute('aria-expanded') !== 'true';
            button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            target.hidden = !isOpen;
        });
    });
})();
