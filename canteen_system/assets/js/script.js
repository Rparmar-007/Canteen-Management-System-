document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Auto-hide Bootstrap Alerts after 4 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 4000);
    });

    // 2. Confirmation for Delete Actions
    const deleteButtons = document.querySelectorAll('.btn-danger');
    deleteButtons.forEach(button => {
        if(button.innerText === 'Delete' || button.innerText === 'Remove') {
            button.addEventListener('click', function(e) {
                if(!confirm('Are you sure you want to perform this action?')) {
                    e.preventDefault();
                }
            });
        }
    });

    // 3. Dynamic Cart Total Calculation (Optional Frontend Check)
    const qtyInputs = document.querySelectorAll('.cart-qty-input');
    qtyInputs.forEach(input => {
        input.addEventListener('change', function() {
            if(this.value < 1) this.value = 1;
            // Note: PHP handle karta hai logic, but yahan se auto-submit karwa sakte hain
            // this.form.submit(); 
        });
    });

    // 4. Form Validation Tooltip
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

});