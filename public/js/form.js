document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('signForm');
    const fields = [
        { el: document.getElementById('firstname'), err: document.getElementById('error-firstname'), msg: 'กรุณากรอกชื่อ' },
        { el: document.getElementById('lastname'), err: document.getElementById('error-lastname'), msg: 'กรุณากรอกนามสกุล' }
    ];
    function validateField(f) {
        const value = f.el.value.trim();
        if (!value) {
            f.err.textContent = f.msg;
            f.err.classList.add('show');
            f.el.classList.add('invalid');
            return false;
        } else {
            f.err.classList.remove('show');
            f.el.classList.remove('invalid');
            return true;
        }
    }
    form.addEventListener('submit', function(e){
        let ok = true;
        fields.forEach(f => {
            if (!validateField(f)) ok = false;
        });
        if (!ok) {
            e.preventDefault();
            const firstInvalid = document.querySelector('.text-input.invalid');
            if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
    fields.forEach(f => {
        f.el.addEventListener('input', ()=> validateField(f));
        f.el.addEventListener('blur', ()=> validateField(f));
    });
});