// Password Visibility Toggle Listener
document.addEventListener('click', function(e) {
    const button = e.target.closest('.btn-toggle-password');
    if (!button) return;
    
    let input = null;
    if (button.dataset.target) {
        input = document.getElementById(button.dataset.target);
    } else {
        const container = button.closest('.input-icon-wrapper') || button.closest('.input-password-container') || button.parentElement;
        if (container) {
            input = container.querySelector('input[type="password"]') || container.querySelector('input[type="text"]');
        }
    }
    
    if (input) {
        const eyeIcon = button.querySelector('.eye-icon');
        const eyeIconOff = button.querySelector('.eye-icon-off');
        
        if (input.type === 'password') {
            input.type = 'text';
            if (eyeIcon) eyeIcon.style.display = 'none';
            if (eyeIconOff) eyeIconOff.style.display = 'block';
        } else {
            input.type = 'password';
            if (eyeIcon) eyeIcon.style.display = 'block';
            if (eyeIconOff) eyeIconOff.style.display = 'none';
        }
    }
});
