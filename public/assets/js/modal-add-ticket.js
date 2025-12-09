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
      var formData = new FormData(addTicketForm);
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        // data: $('#addTicketForm').serialize(),
        data:formData,
        url: `${baseUrl}user/tickets`,
        type: 'POST',
        processData: false, // important for FormData
        contentType: false,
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
        error: function (error) {
          var errors = JSON.parse(error.responseText);
          addTicketModal.modal('hide');
          Swal.fire({
            title: 'Failed to create ticket!',
            text: `${errors.message}`,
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
