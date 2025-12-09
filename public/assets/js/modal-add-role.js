/**
 * Add new role Modal JS
 */

'use strict';

document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    var addRoleModal = $('#addRoleModal');
    $('.add-new-role').on('click', function () {
      $('#role_id').val(''); //reseting input field
      addRoleModal.find('.modal-title').html('Add Role');
    });
    // edit record
    $(document).on('click', '.edit-record', function () {
      var role_id = $(this).data('id');

      // changing the title of model
      addRoleModal.find('.modal-title').html('Edit Role');

      // get data
      $.get(`${baseUrl}admin/manage/roles\/${role_id}\/edit`, function (data) {
        $('#role_id').val(data.role.id);
        $('#name').val(data.role.name);
        var permissionsToUncheck = data.permissions;

        $('.permissions').each(function (index, item) {
          if (permissionsToUncheck.includes(parseInt($(item).val()))) {
            $(item).prop('checked', true);
          }
        });
      });
    });
    // delete record
    $(document).on('click', '.delete-record', function () {
      var role_id = $(this).data('id');

      // sweetalert for confirmation of delete
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        customClass: {
          confirmButton: 'btn btn-primary me-3',
          cancelButton: 'btn btn-label-secondary'
        },
        buttonsStyling: false
      }).then(function (result) {
        if (result.value) {
          // delete the data
          $.ajax({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'DELETE',
            url: `${baseUrl}admin/manage/roles/${role_id}`,
            success: function () {},
            error: function (error) {
              console.log(error);
            }
          });

          // success sweetalert
          Swal.fire({
            icon: 'success',
            title: 'Deleted!',
            text: 'The role has been deleted!',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          }).then(function () {
            window.location.reload(true);
          });
        } else if (result.dismiss === Swal.DismissReason.cancel) {
          Swal.fire({
            title: 'Cancelled',
            text: 'The Role is not deleted!',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        }
      });
    });
    // add role form validation
    const addRoleForm = document.getElementById('addRoleForm');
    const fv = FormValidation.formValidation(addRoleForm, {
      fields: {
        name: {
          validators: {
            notEmpty: {
              message: 'Please enter role name'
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
        data: $(addRoleForm).serialize(),
        url: `${baseUrl}admin/manage/roles`,
        type: 'POST',
        processData: false, // important for FormData
        contentType: 'application/x-www-form-urlencoded',
        success: function (status) {
          addRoleModal.modal('hide');
          // sweetalert
          Swal.fire({
            icon: 'success',
            title: `Successfully ${status}!`,
            text: `Role ${status} Successfully.`,
            customClass: {
              confirmButton: 'btn btn-success'
            }
          }).then(function () {
            window.location.reload(true);
          });
        },
        error: function (err) {
          addRoleModal.modal('hide');
          Swal.fire({
            title: 'Duplicate Entry!',
            text: 'Your role name must be unique.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        }
      });
    });

    addRoleModal.on('hidden.bs.modal', function (e) {
      fv.resetForm(true);
      $('.permissions').each(function (index, edititem) {
        $(item).prop('checked', false);
      });
    });

    // Select All checkbox click
    const selectAll = document.querySelector('#selectAll'),
      checkboxList = document.querySelectorAll('[type="checkbox"]');
    selectAll.addEventListener('change', t => {
      checkboxList.forEach(e => {
        e.checked = t.target.checked;
      });
    });
  })();
});
