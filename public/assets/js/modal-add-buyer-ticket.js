/**
 * Add Language Modal JS
 */

'use strict';

// Add language form validation
document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    var addTicketModal = $('#addTicketModal');
    const addTicketForm = document.getElementById('addTicketForm');
    const fv = FormValidation.formValidation(addTicketForm, {
      fields: {
      name: {
          validators: {
            notEmpty: {
              message: 'Please enter Ticket name'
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
          rowSelector: '.col-12'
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
        data: $(addTicketForm).serialize(),
        url: `${baseUrl}user/buyer/tickets`,
        type: 'POST',
        processData: false, // important for FormData
        contentType: 'application/x-www-form-urlencoded',
        success: function (status) {
          addTicketModal.modal('hide');
          // sweetalert
          Swal.fire({
            icon: 'success',
            title: `Successfully ${status}!`,
            text: `Ticket ${status} Successfully.`,
            customClass: {
              confirmButton: 'btn btn-success'
            }
          }).then(function () {
            window.location.reload(true);
          });
        },
        error: function (err) {
          addTicketModal.modal('hide');
          Swal.fire({
            title: 'Duplicate Entry!',
            text: 'Your Ticket name must be unique.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        }
      });
    });
    addTicketModal.on('hidden.bs.modal', function (e) {
      fv.resetForm(true);
    });
  })();
});
