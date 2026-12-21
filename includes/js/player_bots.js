/* The PlayerBot guide: copy a command on click, filter the command and trade tables. */

function pb_copy(text) {
    // navigator.clipboard only exists on https and localhost; the site is often opened by LAN address.
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text);
        return;
    }

    var area = document.createElement('textarea');
    area.value = text;
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.appendChild(area);
    area.select();
    document.execCommand('copy');
    document.body.removeChild(area);
}

$(document).on('click', '.pb-cmd', function () {
    var el = $(this);
    pb_copy(el.text());
    el.addClass('pb-copied');
    setTimeout(function () { el.removeClass('pb-copied'); }, 700);
});

$(document).on('input', '.pb-filter input', function () {
    var words = $(this).val().toLowerCase().split(/\s+/);
    $('.pb-filterable tbody tr').each(function () {
        var text = $(this).text().toLowerCase();
        $(this).toggle(words.every(function (w) { return text.indexOf(w) != -1; }));
    });
    $('.pb-filterable').each(function () {
        var any = $(this).find('tbody tr').filter(function () { return this.style.display != 'none'; }).length > 0;
        $(this).toggle(any).prev('h3').toggle(any);
    });
});
