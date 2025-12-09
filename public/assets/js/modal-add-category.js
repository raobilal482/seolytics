/**
 * Add Category Modal JS
 */

'use strict';

// Add category form validation
document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    var addCategoryModal = $('#addCategoryModal');
    const addCategoryForm = document.getElementById('addCategoryForm');
    const fv = FormValidation.formValidation(addCategoryForm, {
      fields: {
        name: {
          validators: {
            notEmpty: {
              message: 'Please enter category name'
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
        data: $(addCategoryForm).serialize(),
        url: `${baseUrl}admin/general/categories`,
        type: 'POST',
        processData: false, // important for FormData
        contentType: 'application/x-www-form-urlencoded',
        success: function (status) {
          addCategoryModal.modal('hide');
          // sweetalert
          Swal.fire({
            icon: 'success',
            title: `Successfully ${status}!`,
            text: `Category ${status} Successfully.`,
            customClass: {
              confirmButton: 'btn btn-success'
            }
          }).then(function () {
            window.location.reload(true);
          });
        },
        error: function (err) {
          addCategoryModal.modal('hide');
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
    addCategoryModal.on('hidden.bs.modal', function (e) {
      fv.resetForm(true);
    });
  })();
});
