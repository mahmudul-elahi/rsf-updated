(function () {
    var excludedPaths = [
        '/admin',
        '/login',
        '/forgot-password',
        '/reset-password',
        '/verify-email',
        '/confirm-password',
        '/logout'
    ];

    document.addEventListener('click', function (event) {
        if (!window.Livewire || typeof window.Livewire.navigate !== 'function'
            || event.defaultPrevented
            || event.button !== 0
            || event.metaKey
            || event.ctrlKey
            || event.shiftKey
            || event.altKey) {
            return;
        }

        var target = event.target instanceof Element ? event.target : event.target.parentElement;
        var link = target && target.closest('a[href]');

        if (!link
            || link.hasAttribute('wire:navigate')
            || link.hasAttribute('wire:ignore')
            || link.hasAttribute('data-no-navigation')
            || (link.target && link.target !== '_self')
            || link.hasAttribute('download')) {
            return;
        }

        var destination = new URL(link.href, window.location.href);
        var isCurrentPageAnchor = destination.pathname === window.location.pathname
            && destination.search === window.location.search
            && destination.hash;
        var isAdminOrAuthPage = excludedPaths.some(function (path) {
            return destination.pathname === path || destination.pathname.startsWith(path + '/');
        });

        if (destination.origin !== window.location.origin || isCurrentPageAnchor || isAdminOrAuthPage || destination.href === window.location.href) {
            return;
        }

        event.preventDefault();
        window.Livewire.navigate(destination.href);
    });
})();
