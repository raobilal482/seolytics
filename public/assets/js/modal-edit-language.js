/**
 * Edit Language Modal JS
 */

'use strict';

// Edit language form validation
document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    var editLanguageModal = $('#editLanguageModal');
    const editLanguageForm = document.getElementById('editLanguageForm');
    const fv = FormValidation.formValidation(editLanguageForm, {
      fields: {
        name: {
          validators: {
            notEmpty: {
              message: 'Please enter language name'
            }
          }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          // Use this for enabling/changing valid/invalid class
          // eleInvalidClass: '',
          eleValidClass: '',
          rowSelector: '.col-sm-9'
        }),
        submitButton: new FormValidation.plugins.SubmitButton(),
        // Submit the form when all fields are valid
        // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
        autoFocus: new FormValidation.plugins.AutoFocus()
      }
    }).on('core.form.valid', function () {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: $(editLanguageForm).serialize(),
        url: `${baseUrl}admin/general/languages`,
        type: 'POST',
        processData: false, // important for FormData
        contentType: 'application/x-www-form-urlencoded',
        success: function (status) {
          editLanguageModal.modal('hide');
          // sweetalert
          Swal.fire({
            icon: 'success',
            title: `Successfully ${status}!`,
            text: `Language ${status} Successfully.`,
            customClass: {
              confirmButton: 'btn btn-success'
            }
          }).then(function () {
            window.location.reload(true);
          });
        },
        error: function (err) {
          editLanguageModal.modal('hide');
          Swal.fire({
            title: 'Duplicate Entry!',
            text: 'Your language name must be unique.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        }
      });
    });
    editLanguageModal.on('hidden.bs.modal', function (e) {
      fv.resetForm(true);
    });
  })();
});
