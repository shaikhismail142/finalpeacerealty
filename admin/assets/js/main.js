// ===== MULTI-STEP FORM LOGIC =====

// Show/hide sections
function showSection(sectionId) {
  const sections = ['step1-hero', 'step2-location', 'step3-profile', 'step4-media', 'step5-pricing', 'step6-amenities'];
  sections.forEach(id => {
    const section = document.getElementById(id);
    if (section) {
      if (id === sectionId) {
        section.classList.remove('d-none');
      } else {
        section.classList.add('d-none');
      }
    }
  });
  window.scrollTo(0, 0);
}

// ===== STEP 1: BASIC DETAILS =====

// Transaction type selection
const transactionPills = document.querySelectorAll('#transactionType .custom-pill');
transactionPills.forEach(pill => {
  pill.addEventListener('click', () => {
    transactionPills.forEach(p => p.classList.remove('active'));
    pill.classList.add('active');
    document.querySelector('input[name="transaction_type"]').value = pill.dataset.value;
  });
});

// Property type selection
const propertyTypePills = document.querySelectorAll('#propertyTypes .chip');
propertyTypePills.forEach(chip => {
  chip.addEventListener('click', () => {
    propertyTypePills.forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    document.querySelector('input[name="property_type"]').value = chip.dataset.value;
  });
});

// Initialize default values
document.addEventListener('DOMContentLoaded', () => {
  document.querySelector('input[name="transaction_type"]').value = 'sell';
  document.querySelector('input[name="property_type"]').value = 'Flat/Apartment';

  const category = document.querySelector('input[name="property_category"]:checked');
  if (category) category.checked = true;
});

// Start Now button
document.getElementById('btnStartNow')?.addEventListener('click', () => {
  const phone = document.querySelector('input[name="phone"]').value;
  if (!phone || phone.trim() === '') {
    alert('Please enter your phone number');
    return;
  }
  showSection('step2-location');
});

// ===== STEP 2: LOCATION =====

// Back to step 1
document.getElementById('backLink')?.addEventListener('click', (e) => {
  e.preventDefault();
  showSection('step1-hero');
});

document.getElementById('backToStep1FromStep2')?.addEventListener('click', (e) => {
  e.preventDefault();
  showSection('step1-hero');
});

document.getElementById('backToStep1FromStep3')?.addEventListener('click', (e) => {
  e.preventDefault();
  showSection('step1-hero');
});

// Continue to step 3
document.getElementById('btnStep2Continue')?.addEventListener('click', () => {
  const city = document.querySelector('input[name="city"]').value;
  const locality = document.querySelector('input[name="locality"]').value;
  
  if (!city || !locality) {
    alert('Please fill in City and Locality');
    return;
  }
  showSection('step3-profile');
});

// ===== STEP 3: PROPERTY PROFILE =====

// Back to step 2
document.getElementById('backToStep2')?.addEventListener('click', (e) => {
  e.preventDefault();
  showSection('step2-location');
});

// Room selection pills (bedrooms, bathrooms, balconies, furnishing, availability)
document.querySelectorAll('.room-select').forEach(group => {
  const pills = group.querySelectorAll('.custom-pill');
  const fieldName = group.dataset.name;
  const hiddenInput = document.querySelector(`input[name="${fieldName}"]`);
  
  pills.forEach(pill => {
    pill.addEventListener('click', () => {
      pills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      if (hiddenInput) {
        hiddenInput.value = pill.dataset.value;
      }
    });
  });
});

// Multi-select pills (other rooms)


// Continue to step 4
document.getElementById('btnStep3Continue')?.addEventListener('click', () => {
  const bedrooms = document.querySelector('input[name="bedrooms"]').value;
  const bathrooms = document.querySelector('input[name="bathrooms"]').value;
  const carpetArea = document.querySelector('input[name="carpet_area"]').value;
  
  if (!bedrooms || !bathrooms || !carpetArea) {
    alert('Please fill in Bedrooms, Bathrooms, and Carpet Area');
    return;
  }
  showSection('step4-media');
});

// ===== STEP 4: PHOTOS & VIDEOS =====

// Back to step 3
document.getElementById('backToStep3')?.addEventListener('click', (e) => {
  e.preventDefault();
  showSection('step3-profile');
});

// Continue to step 5
document.getElementById('btnStep4Continue')?.addEventListener('click', () => {
  showSection('step5-pricing');
});

// ===== STEP 5: PRICING =====

// Back to step 4
document.getElementById('backToStep4')?.addEventListener('click', (e) => {
  e.preventDefault();
  showSection('step4-media');
});

// Continue to step 6
document.getElementById('btnStep5Continue')?.addEventListener('click', () => {
  const expectedPrice = document.querySelector('input[name="expected_price"]').value;
  const description = document.querySelector('textarea[name="description"]').value;
  
  if (!expectedPrice) {
    alert('Please enter Expected Price');
    return;
  }
  
  if (!description || description.length < 30) {
    alert('Please enter a description with at least 30 characters');
    return;
  }
  
  showSection('step6-amenities');
});

// ===== STEP 6: AMENITIES =====

// Back to step 5
document.getElementById('backToStep5')?.addEventListener('click', (e) => {
  e.preventDefault();
  showSection('step5-pricing');
});

// Amenities multi-select


// Features multi-select


// Location Advantages multi-select (was missing event handler)


// ✅ SINGLE multi-select handler (for all multi-select groups)
// MULTI-SELECT (amenities, features, other_rooms, advantages)
document.querySelectorAll('.pill-group.multi-select').forEach(group => {
  const hiddenInput = group.nextElementSibling; // IMPORTANT

  group.querySelectorAll('.custom-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      pill.classList.toggle('active');

      const values = [];
      group.querySelectorAll('.custom-pill.active').forEach(p => {
        values.push(p.dataset.value);
      });

      if (hiddenInput && hiddenInput.type === 'hidden') {
        hiddenInput.value = values.join(',');
      }
    });
  });
});



// Submit button
const form = document.getElementById('propertyProfileForm');
form?.addEventListener('submit', (e) => {
  if (!confirm('Are you sure you want to submit this property listing?')) {
    e.preventDefault();
    return;
  }

  const formData = new FormData(form);
  console.log('Form Data:');
  for (let [key, value] of formData.entries()) {
    console.log(key + ': ' + value);
  }
  // Let browser submit normally after this
});

// ===== UTILITY FUNCTIONS =====

// Handle "more" link clicks
document.querySelectorAll('.more-link').forEach(link => {
  link.addEventListener('click', (e) => {
    e.preventDefault();
    alert('Additional property types will be shown here');
  });
});