// Login UI only: native POST/session handling remains on the server.
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#loginform');
    if (!form) return;
    const password = form.querySelector('#password');
    const toggle = form.querySelector('[data-login-password-toggle]');
    const submit = form.querySelector('[type="submit"]');
    const label = form.querySelector('[data-login-submit-label]');
    const progress = form.querySelector('[data-login-progress]');
    let submitting = false;
    toggle.addEventListener('click', () => {
        const visible = password.type === 'password';
        password.type = visible ? 'text' : 'password';
        toggle.setAttribute('aria-label', visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
        toggle.setAttribute('aria-pressed', String(visible));
    });
    form.querySelectorAll('input[required]').forEach((input) => {
        input.addEventListener('invalid', () => {
            if (input.validity.valueMissing) input.setCustomValidity(input.name === 'username' ? 'Vui lòng nhập tên đăng nhập.' : 'Vui lòng nhập mật khẩu.');
        });
        input.addEventListener('input', () => input.setCustomValidity(''));
    });
    function resetSubmit() {
        submitting = false;
        submit.disabled = false;
        label.textContent = 'Đăng nhập';
        progress.textContent = '';
    }
    form.addEventListener('submit', async (event) => {
        if (submitting) { event.preventDefault(); return; }
        submitting = true;
        submit.disabled = true;
        label.textContent = 'Đang đăng nhập…';
        progress.textContent = 'Đang kiểm tra thông tin đăng nhập.';
        if (!window.fetch) return;
        event.preventDefault();

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new URLSearchParams(new FormData(form)),
            });
            if (!response.ok) throw new Error('Login request failed');

            const loginUrl = new URL('login', form.action);
            const destination = new URL(response.url);
            if (destination.origin !== loginUrl.origin || destination.pathname !== loginUrl.pathname) {
                window.location.assign(destination.href);
                return;
            }

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const errors = page.querySelector('#login-errors');
            if (!errors) throw new Error('Login message missing');
            const previous = document.querySelector('#login-errors');
            if (previous) previous.replaceWith(errors);
            else form.before(errors);
            form.setAttribute('aria-describedby', 'login-errors');
            resetSubmit();
        } catch (error) {
            resetSubmit();
            progress.textContent = 'Không thể kiểm tra đăng nhập. Vui lòng thử lại.';
        }
    });
    window.addEventListener('pageshow', resetSubmit);
});
