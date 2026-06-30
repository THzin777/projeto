

document.addEventListener('DOMContentLoaded', () => {

    
    const tabBtns    = document.querySelectorAll('.tab-btn[data-tab]');
    const tabPanels  = document.querySelectorAll('.tab-content[id^="tab-"]');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;

            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanels.forEach(p => p.classList.remove('active'));

            btn.classList.add('active');
            document.getElementById('tab-' + target)?.classList.add('active');
        });
    });


    document.querySelectorAll('.alert').forEach(a => {
        setTimeout(() => {
            a.style.transition = 'opacity .5s';
            a.style.opacity    = '0';
            setTimeout(() => a.remove(), 500);
        }, 5000);
    });


    document.querySelectorAll('input[type="file"][accept*="image"]').forEach(input => {
        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            let preview = this.parentElement.querySelector('.img-preview');
            if (!preview) {
                preview = document.createElement('img');
                preview.className = 'img-preview';
                preview.style.cssText = 'max-height:120px;border-radius:.5rem;margin-top:.5rem;';
                this.parentElement.appendChild(preview);
            }
            preview.src = URL.createObjectURL(file);
        });
    });

});
