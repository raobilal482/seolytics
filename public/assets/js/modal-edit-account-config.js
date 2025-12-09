// /**
//  * Edit Account Config Modal JS
//  */
'use strict';

// Add category form validation
document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    var editAccountConfigModal = $('#editAccountConfigModal');
    const addAccountConfigForm = document.getElementById('editAccountConfigForm');
    // console.log(addAccountConfigForm);
    // console.log('addAccountConfigForm');

    const fv = FormValidation.formValidation(addAccountConfigForm, {
      fields: {
        type_id: {
          validators: {
            notEmpty: {
              message: 'Please select Account Config'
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
        data: $(addAccountConfigForm).serialize(),
        url: `${baseUrl}admin/general/accountconfig`,
        type: 'POST',
        processData: false, // important for FormData
        contentType: 'application/x-www-form-urlencoded',
        success: function (status) {
    editAccountConfigModal.modal('hide');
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
    editAccountConfigModal.modal('hide');
          Swal.fire({
            title: 'Duplicate Entry!',
            text: 'Your category name must be unique.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        }
      });
    });
    editAccountConfigModal.on('hidden.bs.modal', function (e) {
      fv.resetForm(true);
    });
  })();
});
