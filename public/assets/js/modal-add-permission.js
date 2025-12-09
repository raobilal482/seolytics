/**
 * Add Permission Modal JS
 */

'use strict';

// Add permission form validation
document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    var addPermissionModal = $('#addPermissionModal');
    const addPermissionForm = document.getElementById('addPermissionForm');
    const fv = FormValidation.formValidation(addPermissionForm, {
      fields: {
        name: {
          validators: {
            notEmpty: {
              message: 'Please enter permission name'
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
        data: $(addPermissionForm).serialize(),
        url: `${baseUrl}admin/manage/permissions`,
        type: 'POST',
        processData: false, // important for FormData
        contentType: 'application/x-www-form-urlencoded',
        success: function (status) {
          addPermissionModal.modal('hide');
          // sweetalert
          Swal.fire({
            icon: 'success',
            title: `Successfully ${status}!`,
            text: `Permission ${status} Successfully.`,
            customClass: {
              confirmButton: 'btn btn-success'
            }
          }).then(function () {
            window.location.reload(true);
          });
        },
        error: function (err) {
          addPermissionModal.modal('hide');
          Swal.fire({
            title: 'Duplicate Entry!',
            text: 'Your permission name must be unique.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        }
      });
    });
    addPermissionModal.on('hidden.bs.modal', function (e) {
      fv.resetForm(true);
    });
  })();
});
