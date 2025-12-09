/**
 * Add Category Modal JS
 */

'use strict';

// Add category form validation

document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    var addFundModal = $('#addFundModal');
    const addFundForm = document.getElementById('addFundForm');
    // console.log(addFundModal)
    const fv = FormValidation.formValidation(addFundForm, {
      fields: {
        type_id: {
          validators: {
            notEmpty: {
              message: 'Please select Fund'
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
        data: $(addFundForm).serialize(),
        url: `${baseUrl}user/buyer/funds`,
        type: 'POST',
        processData: false, // important for FormData
        contentType: 'application/x-www-form-urlencoded',
        success: function (status) {
          console.log(status)
          addFundModal.modal('hide');
          // sweetalert
          Swal.fire({
            icon: 'success',
            title: `Successfully ${status}!`,
            text: `Account Config ${status} Successfully.`,
            customClass: {
              confirmButton: 'btn btn-success'
            }
          }).then(function () {
            window.location.reload(true);
          });
        },
        error: function (err) {
          addFundModal.modal('hide');
          Swal.fire({
            title: 'Error Occurred!',
            text: 'Your code some thing missing.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        }
      });
    });
    addFundModal.on('hidden.bs.modal', function (e) {
      fv.resetForm(true);
    });
  })();
});
