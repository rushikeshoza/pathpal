/**
 * Handle profile-related form submissions via AJAX.
 *
 * @param {HTMLFormElement} form
 * @param {Object} config - Configuration containing CSRF token and other routes.
 * @param {Function} toggleModal - Function to close modals.
 * @returns {Promise<void>}
 */
export async function handleProfileFormSubmit(form, config, toggleModal) {
  const formData = new FormData(form);
  const action = form.getAttribute('action');
  const submitBtn = form.querySelector('button[type="submit"]');
  const originalBtnText = submitBtn.innerHTML;

  // Clear previous errors
  form.querySelectorAll('.text-danger').forEach(el => el.remove());
  form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

  submitBtn.disabled = true;
  submitBtn.innerHTML = 'Updating...';

  try {
    const response = await fetch(action, {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': config.csrfToken,
        'Accept': 'application/json'
      },
      body: formData
    });

    const result = await response.json();
    const modal = form.closest('.profile-modal');

    if (response.ok) {
      if (result.success) {
        if (result.unchanged && modal && toggleModal) {
          toggleModal(modal.id, false);
        } else {
          location.reload();
        }
      } else {
        alert(result.error || result.message || 'Update failed');
      }
    } else if (response.status === 422) {
      // Validation errors
      Object.keys(result.errors).forEach(field => {
        const input = form.querySelector(`[name="${field}"]`) ||
          form.querySelector(`[name="${field}_number"]`) ||
          form.querySelector(`[name="${field}_country_code"]`);

        if (input) {
          input.classList.add('is-invalid');
          const errorMsg = document.createElement('span');
          errorMsg.className = 'text-danger';
          errorMsg.style.display = 'block';
          errorMsg.style.marginTop = '5px';
          errorMsg.style.fontSize = '12px';
          errorMsg.innerText = result.errors[field][0];

          // Special case for mobile number/country code error container
          const errorContainer = form.querySelector('.mobile-error-container');
          if (errorContainer && (field.includes('mobile_') || field.includes('phone'))) {
            errorContainer.appendChild(errorMsg);
          } else {
            input.parentNode.appendChild(errorMsg);
          }
        }
      });
    } else {
      alert(result.error || result.message || 'An error occurred');
    }
  } catch (error) {
    console.error('Profile form submission failed:', error);
    alert('An unexpected error occurred');
  } finally {
    submitBtn.disabled = false;
    submitBtn.innerHTML = originalBtnText;
  }
}

/**
 * Helper to submit a hidden form (for non-AJAX POST actions).
 *
 * @param {string} action
 * @param {Object} fields
 */
export function submitHiddenForm(action, fields) {
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = action;

  Object.keys(fields).forEach(key => {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = key;
    input.value = fields[key];
    form.appendChild(input);
  });

  document.body.appendChild(form);
  form.submit();
}
