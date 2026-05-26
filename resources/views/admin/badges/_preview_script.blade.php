<script>
(function() {
    const icon    = document.getElementById('badgeIcon');
    const color   = document.getElementById('badgeColor');
    const colorTx = document.getElementById('badgeColorText');
    const bgColor = document.getElementById('badgeBgColor');
    const bgTx    = document.getElementById('badgeBgColorText');
    const label   = document.getElementById('badgeLabel');

    const pIcon  = document.getElementById('previewIcon');
    const pBadge = document.getElementById('previewBadge');
    const pLabel = document.getElementById('previewLabel');

    function update() {
        const ic = icon.value || 'bi-patch-check-fill';
        const c  = color.value;
        const bg = bgColor.value;
        const lb = label.value || 'Badge';

        pIcon.style.background = bg;
        pIcon.style.color = c;
        pIcon.innerHTML = '<i class="bi ' + ic + '"></i>';

        pBadge.style.setProperty('--badge-color', c);
        pBadge.style.setProperty('--badge-bg', bg);
        pBadge.innerHTML = '<i class="bi ' + ic + '"></i> <span id="previewLabel">' + lb + '</span>';

        colorTx.value = c;
        bgTx.value = bg;
    }

    [icon, color, bgColor, label].forEach(el => {
        el.addEventListener('input', update);
        el.addEventListener('change', update);
    });
})();
</script>
