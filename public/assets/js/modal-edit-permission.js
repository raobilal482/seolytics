/**
 * Edit Permission Modal JS
 */

'use strict';

// Edit permission form validation
document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    var editPermissionModal = $('#editPermissionModal');
    const editPermissionForm = document.getElementById('editPermissionForm');
    const fv = FormValidation.formValidation(editPermissionForm, {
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
        data: $(editPermissionForm).serialize(),
        url: `${baseUrl}admin/manage/permissions`,
        type: 'POST',
        processData: false, // important for FormData
        contentType: 'application/x-www-form-urlencoded',
        success: function (status) {
          editPermissionModal.modal('hide');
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
          editPermissionModal.modal('hide');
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
    editPermissionModal.on('hidden.bs.modal', function (e) {
      fv.resetForm(true);
    });
  })();
});
