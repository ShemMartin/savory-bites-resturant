/**
 * Savory Bites Restaurant - Booking System
 * Handles form submission and date availability
 */

(function () {
    'use strict';

    const BOOKING_API = 'booking-handler.php';
    let fullyBookedDates = [];

    /**
     * Fetch fully booked dates from the server
     */
    async function fetchFullyBookedDates() {
        try {
            const response = await fetch(BOOKING_API);
            const data = await response.json();

            if (data.success) {
                fullyBookedDates = data.fullyBookedDates || [];
                updateDatePicker();
            }
        } catch (error) {
            console.error('Error fetching booked dates:', error);
        }
    }

    /**
     * Update date picker to disable fully booked dates
     */
    function updateDatePicker() {
        const dateInput = document.getElementById('date');
        if (!dateInput) return;

        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);

        // Add event listener to check selected date
        dateInput.addEventListener('change', function () {
            const selectedDate = this.value;

            if (fullyBookedDates.includes(selectedDate)) {
                alert('Sorry, this date is fully booked. Please select another date.');
                this.value = '';
                this.classList.add('border-red-500');
            } else {
                this.classList.remove('border-red-500');
            }
        });

        // Add visual indicator for fully booked dates (requires custom date picker)
        // This is a basic implementation - for better UX, consider using a library like flatpickr
        dateInput.addEventListener('focus', function () {
            if (fullyBookedDates.length > 0) {
                const tooltip = document.createElement('div');
                tooltip.id = 'date-tooltip';
                tooltip.className = 'absolute bg-red-100 border border-red-300 text-red-700 px-3 py-2 rounded text-sm mt-1 z-10';
                tooltip.innerHTML = `
                    <strong>Fully Booked Dates:</strong><br>
                    ${fullyBookedDates.map(date => new Date(date).toLocaleDateString()).join('<br>')}
                `;

                // Remove existing tooltip
                const existing = document.getElementById('date-tooltip');
                if (existing) existing.remove();

                // Add new tooltip
                this.parentElement.style.position = 'relative';
                this.parentElement.appendChild(tooltip);
            }
        });

        dateInput.addEventListener('blur', function () {
            setTimeout(() => {
                const tooltip = document.getElementById('date-tooltip');
                if (tooltip) tooltip.remove();
            }, 200);
        });
    }

    /**
     * Show toast notification
     */
    function showToast(message, type = 'success') {
        // Remove existing toast
        const existingToast = document.getElementById('booking-toast');
        if (existingToast) existingToast.remove();

        const toast = document.createElement('div');
        toast.id = 'booking-toast';
        toast.className = `fixed top-24 left-1/2 transform -translate-x-1/2 z-50 px-6 py-4 rounded-full shadow-2xl flex items-center gap-3 transition-all duration-300 ${type === 'success'
                ? 'bg-green-600 text-white'
                : 'bg-red-600 text-white'
            }`;

        toast.innerHTML = `
            <i class="fa-solid ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} text-xl"></i>
            <span class="font-medium">${message}</span>
        `;

        document.body.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translate(-50%, 0)';
        }, 10);

        // Remove after 5 seconds
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translate(-50%, -100%)';
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }

    /**
     * Show loading state on submit button
     */
    function setButtonLoading(button, loading) {
        if (loading) {
            button.disabled = true;
            button.innerHTML = `
                <i class="fa-solid fa-spinner fa-spin mr-2"></i>
                Sending...
            `;
        } else {
            button.disabled = false;
            button.innerHTML = `
                Send Event Inquiry
                <i class="fa-solid fa-paper-plane ml-2"></i>
            `;
        }
    }

    /**
     * Handle form submission
     */
    async function handleFormSubmit(event) {
        event.preventDefault();

        const form = event.target;
        const submitButton = form.querySelector('button[type="submit"]');

        // Get form data
        const formData = {
            name: form.name.value,
            email: form.email.value,
            phone: form.phone.value,
            event_type: form.event_type.value,
            date: form.date.value,
            time: form.time.value,
            guests: form.guests.value,
            message: form.message.value
        };

        // Validate date is not fully booked
        if (fullyBookedDates.includes(formData.date)) {
            showToast('This date is fully booked. Please select another date.', 'error');
            return;
        }

        // Show loading state
        setButtonLoading(submitButton, true);

        try {
            const response = await fetch(BOOKING_API, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (data.success) {
                showToast(data.message, 'success');
                form.reset();

                // Refresh fully booked dates
                await fetchFullyBookedDates();
            } else {
                showToast(data.message || 'An error occurred. Please try again.', 'error');
            }
        } catch (error) {
            console.error('Error submitting form:', error);
            showToast('Failed to submit reservation. Please try again or call us directly.', 'error');
        } finally {
            setButtonLoading(submitButton, false);
        }
    }

    /**
     * Initialize booking system
     */
    function init() {
        // Fetch fully booked dates on page load
        fetchFullyBookedDates();

        // Attach form submit handler
        const form = document.querySelector('#contact form');
        if (form) {
            form.addEventListener('submit', handleFormSubmit);
        }

        // Refresh booked dates every 5 minutes
        setInterval(fetchFullyBookedDates, 5 * 60 * 1000);
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
