// Ensure DOM is fully loaded
document.addEventListener('DOMContentLoaded', function() {
    const clientDropdown = document.getElementById('client_id');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');

    if (clientDropdown) {
        clientDropdown.addEventListener('change', function() {
            const clientId = this.value;

            if (clientId) {
                fetch(`${baseUrl}admin/contact-user/info/${clientId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Client not found');
                        return response.json();
                    })
                    .then(data => {
                        emailInput.value = data.email || '';
                        phoneInput.value = data.phone || '';
                    })
                    .catch(() => {
                        emailInput.value = '';
                        phoneInput.value = '';
                    });
            } else {
                // Clear inputs if no client selected
                emailInput.value = '';
                phoneInput.value = '';
            }
        });
    }
});
