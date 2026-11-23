/**
 * LFA scholarships: application form helpers.
 * Personal statement character counter and the 5MB supporting-document limit.
 */
(() => {
  'use strict';
  const form = document.getElementById('lfa-scholarship-application-form');
  if (!form) return;
  const statement = form.querySelector('#lfa-scholarships-statement');
  const counter = form.querySelector('#lfa-scholarships-statement-count');
  const documentInput = form.querySelector('#lfa-scholarships-document');
  const maxBytes = 5 * 1024 * 1024;

  const updateCounter = () => { counter.textContent = `${statement.value.length} / ${statement.maxLength} characters`; };
  statement.addEventListener('input', updateCounter);

  documentInput.addEventListener('change', () => {
    const file = documentInput.files[0];
    documentInput.setCustomValidity(file && file.size > maxBytes ? 'Please choose a file of 5MB or smaller.' : '');
    documentInput.reportValidity();
  });

  form.addEventListener('reset', () => requestAnimationFrame(() => {
    documentInput.setCustomValidity('');
    updateCounter();
  }));

  updateCounter();
})();
