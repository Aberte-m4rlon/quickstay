<link rel="expect" href="#qs-site-header" blocking="render">
<script blocking="render">
window.addEventListener('pagereveal', async (event) => {
    if (!event.viewTransition) return;
    if (window.navigation?.activation?.navigationType === 'traverse') {
        event.viewTransition.types?.add?.('back');
    }

    let stayPath = null;
    try {
        stayPath = sessionStorage.getItem('qs_vt_stay_href');
        sessionStorage.removeItem('qs_vt_stay_href');
    } catch {}

    const heroPhoto = document.getElementById('mainPropertyPhoto');
    if (stayPath && heroPhoto && window.location.pathname === stayPath) {
        heroPhoto.style.viewTransitionName = 'qs-stay-hero';
    }

    try {
        await event.viewTransition.ready;
    } catch (err) {
        if (err && err.name !== 'InvalidStateError') throw err;
    } finally {
        try {
            await event.viewTransition.finished;
        } finally {
            if (heroPhoto) {
                heroPhoto.style.viewTransitionName = '';
            }
        }
    }
});
</script>
