if (window.jQuery) {
$(window.jQuery).ready(function () {
  const $form = $('#applicationForm');

  // Keep the phone field numeric and limit it to 10 digits.
  $('#phone').on('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 10);
  });

  // jQuery client-side validation before sending data to PHP.
  $form.on('submit', function (event) {
    let valid = true;
    $('.error').text('');
    $('input, select, textarea').removeClass('invalid');

    function showError(field, message) {
      $('#' + field).addClass('invalid');
      $('#' + field + 'Error').text(message);
      valid = false;
    }

    const name = $('#full_name').val().trim();
    const email = $('#email').val().trim();
    const phone = $('#phone').val().trim();
    const dob = $('#dob').val();
    const gender = $('#gender').val();
    const course = $('#course').val();
    const qualification = $('#qualification').val().trim();
    const address = $('#address').val().trim();

    if (name.length < 3) showError('full_name', 'Enter a name with at least 3 characters.');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) showError('email', 'Enter a valid email address.');
    if (!/^[0-9]{10}$/.test(phone)) showError('phone', 'Enter exactly 10 digits.');
    if (!dob) showError('dob', 'Select your date of birth.');
    if (!gender) showError('gender', 'Please select your gender.');
    if (!course) showError('course', 'Please select a programme.');
    if (!qualification) showError('qualification', 'Enter your highest qualification.');
    if (address.length < 8) showError('address', 'Enter your complete address.');
    if (!$('#agree').is(':checked')) {
      $('#agreeError').text('Please confirm the information is accurate.');
      valid = false;
    }

    if (!valid) {
      event.preventDefault();
      const firstError = $('.invalid').first();
      if (firstError.length) firstError.trigger('focus');
    }
  });
});
}

document.addEventListener('DOMContentLoaded', function () {
  const printPreviewBtn = document.getElementById('printPreviewBtn');
  const printPreview = document.getElementById('printPreview');

  if (!printPreviewBtn || !printPreview) return;

  const printPreviewDocument = document.getElementById('printPreviewDocument');
  const closePrintPreview = document.getElementById('closePrintPreview');
  const confirmPrint = document.getElementById('confirmPrint');

  function openPrintPreview() {
    const resultCard = document.querySelector('.result-card');
    if (!resultCard) return;

    const previewCard = resultCard.cloneNode(true);
    previewCard.querySelectorAll('.result-actions, .privacy').forEach(function (element) {
      element.remove();
    });
    printPreviewDocument.replaceChildren(previewCard);
    printPreview.hidden = false;
    document.body.classList.add('preview-open');
    closePrintPreview.focus();
  }

  function closePreview() {
    printPreview.hidden = true;
    document.body.classList.remove('preview-open');
    printPreviewBtn.focus();
  }

  printPreviewBtn.addEventListener('click', openPrintPreview);
  closePrintPreview.addEventListener('click', closePreview);
  confirmPrint.addEventListener('click', function () {
    window.print();
  });
  printPreview.addEventListener('click', function (event) {
    if (event.target === printPreview) closePreview();
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !printPreview.hidden) closePreview();
  });
});
