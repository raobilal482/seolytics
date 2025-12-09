
      // Variable declaration for table




      // Filter form control to default size
      // ? setTimeout used for multilingual table initialization


      // validating form and updating user's data




      // clearing form data when offcanvas hidden







$(function () {

  var dt_ajax_table = $('.datatables-ajax'),
  dt_filter_table = $('.dt-column-search'),
  dt_adv_filter_table = $('.dt-advanced-search'),
  dt_responsive_table = $('.dt-responsive');
  userAdd = baseUrl + 'admin/manage/users/';
  offCanvasForm = $('#addNewUserForm');
  // dt_user = $('.dt-advanced-search');

  if (dt_adv_filter_table.length) {
    var dt_adv_filter = dt_adv_filter_table.DataTable({
      dom: "<'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6 dataTables_pager'p>>",
      ajax: baseUrl + 'admin/manage/users/',
      columns: [
        // columns according to JSON
        // { data: 'id' },
        { data: '' },
        { data: 'id' },
        { data: 'name' },
        { data: 'email' },
        { data: 'email_verified_at' },
        { data: 'roles',
          name: 'roles',
          orderable: false
        },
        { data: 'status' },
        { data: 'action' }
      ],

      columnDefs: [
        {
          className: 'control',
          orderable: false,
          searchable: false,
          targets: 0,
          render: function (data, type, full, meta) {
            return '';
          }
        }
      ],
      orderCellsTop: true,
      responsive: {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function (row) {
              var data = row.data();
              return 'Details of ' + data['id'];
            }
          }),
          type: 'column',
          renderer: function (api, rowIdx, columns) {
            var data = $.map(columns, function (col, i) {
              values = col.data;
              return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
                ? '<tr data-dt-row="' +
                    col.rowIndex +
                    '" data-dt-column="' +
                    col.columnIndex +
                    '">' +
                    '<td>' +
                    col.title +
                    ':' +
                    '</td> ' +
                    '<td>' +
                    col.data +
                    '</td>' +
                    '</tr>'
                : '';
            }).join('');

            return data ? $('<table class="table"/><tbody />').append(data) : false;
          }
        }
      }
    });
  }


  var addNewUserForm = document.getElementById('addNewUserForm');

  // user form validation
  var fv = FormValidation.formValidation(addNewUserForm, {
    fields: {
      register_type: {
        validators: {
          notEmpty: {
            message: 'Please select role'
          }
        }
      },
      first_name: {
        validators: {
          notEmpty: {
            message: 'Please enter first name'
          }
        }
      },
      last_name: {
        validators: {
          notEmpty: {
            message: 'Please last name'
          }
        }
      },
      email: {
        validators: {
          notEmpty: {
            message: 'Please enter your email'
          },
          emailAddress: {
            message: 'The value is not a valid email address'
          }
        }
      },
      phone_number: {
        validators: {
          notEmpty: {
            message: 'Please enter your phone number'
          }
        }
      },
      whatsaap: {
        validators: {
          notEmpty: {
            message: 'Please enter your whatsaap number'
          }
        }
      },
      identity_number: {
        validators: {
          notEmpty: {
            message: 'Please enter CNIC/Passport Number'
          }
        }
      },
      password: {
        validators: {
          notEmpty: {
            message: 'Please enter password'
          }
        }
      },
      password_confirmation: {
        validators: {
          notEmpty: {
            message: 'Please confirm password'
          },
          identical: {
            compare: function compare() {
              return addNewUserForm.querySelector('[name="password"]').value;
            },
            message: 'The password and its confirm are not the same'
          }
        },
        identity_file: {
          validators: {
            notEmpty: {
              message: 'Please select CNIC/Passport file'
            }
          }
        }
      }
    },
    plugins: {
      trigger: new FormValidation.plugins.Trigger(),
      bootstrap5: new FormValidation.plugins.Bootstrap5({
        // Use this for enabling/changing valid/invalid class
        eleValidClass: '',
        rowSelector: function rowSelector(field, ele) {
          // field is the field name & ele is the field element
          return '.mb-3';
        }
      }),
      submitButton: new FormValidation.plugins.SubmitButton(),
      // Submit the form when all fields are valid
      // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
      autoFocus: new FormValidation.plugins.AutoFocus()
    }
  }).on('core.form.valid', function () {
    var formData = new FormData(addNewUserForm);

    $.ajax({
      data: formData,
      url: ''.concat(baseUrl, 'admin/manage/users'),
      type: 'POST',
      processData: false, // important for FormData
      contentType: false,
      success: function success(status) {
        $('#offcanvasAddUser').offcanvas('hide');

        // // sweetalert
        Swal.fire({
          icon: 'success',
          title: 'Successfully '.concat(status, '!'),
          text: 'User '.concat(status, ' Successfully.'),
          customClass: {
            confirmButton: 'btn btn-success'
          }
        }).then(function () {
          // $('#DataTables_Table_0').redraw();
          dt_adv_filter_table.DataTable().ajax.reload();
          // $('#DataTables_Table_0').DataTable().search('').draw();
        });
      },
      error: function error(err) {
        $('#addNewUserForm').offcanvas('hide');
        Swal.fire({
          title: 'Error!',
          text: err.responseJSON.message,
          icon: 'error',
          customClass: {
            confirmButton: 'btn btn-success'
          }
        });
      }
    });
  });

  $('#addNewUserForm').on('hidden.bs.offcanvas', function () {
    fv.resetForm(true);
  });
  // offcanvasEditUser.on('hidden.bs.offcanvas', function () {
  //   efv.resetForm(true);
  // });
  // var phoneMaskList = document.querySelectorAll('.phone-mask');

  // // Phone Number
  // if (phoneMaskList) {
  //   phoneMaskList.forEach(function (phoneMask) {
  //     new Cleave(phoneMask, {
  //       phone: true,
  //       phoneRegionCode: 'US'
  //     });
  //   });
  // }

  $(document).on('change', '.switch-input', function() {
    var userId = $(this).data('user-id');
    var status = $(this).is(':checked') ? 1 : 0;

    $.ajax({
        url: baseUrl + 'admin/manage/users/toggle-status',
        method: 'GET',
        data: {
            _token: '{{ csrf_token() }}',
            user_id: userId,
            status: status
        },
        success: function(response) {
            if (response.success) {
                $('#message-area').html('<div class="alert alert-success">' + response.message + '</div>');
            } else {
                $('#message-area').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
            }
        }
    });
});



    // edit record
    $(document).on('click', '.edit-record', function () {
      var user_id = $(this).data('id'),
        dtrModal = $('.dtr-bs-modal.show');

      // hide responsive modal in small screen
      if (dtrModal.length) {
        dtrModal.modal('hide');
      }

      // changing the title of offcanvas
      // $('#offcanvasAddUserLabel').html('Edit User');

      // get data
      $.get(''.concat(baseUrl, 'admin/manage/users/').concat(user_id, '/edit'), function (data) {
        var editForm = $('#EditUserForm');
        $(editForm).find('#user_id').val(data.id);
        $(editForm).find('#first_name').val(data.first_name);
        $(editForm).find('#last_name').val(data.last_name);
        $(editForm).find('#email').val(data.email);
        $(editForm).find('#phone_number').val(data.phone_number);
        $(editForm).find('#register_type').val(data.currenct_role);
        $(editForm).find('#whatsapp').val(data.whatsapp);
        $(editForm).find('#identity_number').val(data.identity_number);
        $(editForm).find('#sebt_batch_number').val(data.sebt_batch_number);
      });
    });

    // changing the title
    $('.add-new').on('click', function () {
      $('#user_id').val(''); //reseting input field
      $('#offcanvasAddUserLabel').html('Add User');
    });
// validating form and updating user's data
      var EditUserForm = document.getElementById('EditUserForm');

      // user form validation
      var efv = FormValidation.formValidation(EditUserForm, {
        fields: {
          register_type: {
            validators: {
              notEmpty: {
                message: 'Please select role'
              }
            }
          },
          first_name: {
            validators: {
              notEmpty: {
                message: 'Please enter first name'
              }
            }
          },
          last_name: {
            validators: {
              notEmpty: {
                message: 'Please last name'
              }
            }
          },
          email: {
            validators: {
              notEmpty: {
                message: 'Please enter your email'
              },
              emailAddress: {
                message: 'The value is not a valid email address'
              }
            }
          },
          phone_number: {
            validators: {
              notEmpty: {
                message: 'Please enter your phone number'
              }
            }
          },
          whatsaap: {
            validators: {
              notEmpty: {
                message: 'Please enter your whatsaap number'
              }
            }
          },
          identity_number: {
            validators: {
              notEmpty: {
                message: 'Please enter CNIC/Passport Number'
              }
            }
          }
        },
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            // Use this for enabling/changing valid/invalid class
            eleValidClass: '',
            rowSelector: function rowSelector(field, ele) {
              // field is the field name & ele is the field element
              return '.mb-3';
            }
          }),
          submitButton: new FormValidation.plugins.SubmitButton(),
          // Submit the form when all fields are valid
          // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
          autoFocus: new FormValidation.plugins.AutoFocus()
        }
      }).on('core.form.valid', function () {
        var formData = new FormData(EditUserForm);
        console.log(formData);
        $.ajax({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
          data: formData,
          url: ''.concat(baseUrl, 'admin/manage/users'),
          type: 'POST',
          processData: false, // important for FormData
          contentType:false,
          success: function success(status) {
            $('#offcanvasEditUser').offcanvas('hide');



            // sweetalert
            Swal.fire({
              icon: 'success',
              title: 'Successfully '.concat(status, '!'),
              text: 'User '.concat(status, ' Successfully.'),
              customClass: {
                confirmButton: 'btn btn-success'
              }
            }).then(function(){
              dt_adv_filter_table.DataTable().ajax.reload();
            });
          },
          error: function error(err) {
            offcanvasEditUser.offcanvas('hide');
            Swal.fire({
              title: 'Error!',
              text: err.responseJSON.message,
              icon: 'error',
              customClass: {
                confirmButton: 'btn btn-success'
              }
            });
          }
        });
      });


  $('#filterForm').on('submit', function(e) {
    e.preventDefault();

    $.ajax({
        url: baseUrl + 'admin/manage/users/',
        method: 'GET',
        data: $(this).serialize(), // Serialize the form data
        success: function(response) {
            if (response.status === 'success' && response.data) {
                // Clear existing data and add new data to DataTable
                dt_adv_filter_table.DataTable().clear().rows.add(response.data).draw();
            } else {
              dt_adv_filter_table.DataTable().clear().rows.add([]).draw();
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
        }
    });
});

  // Delete Record
  $(document).on('click', '.delete-record', function () {
    var user_id = $(this).data('id'),

      dtrModal = $('.dtr-bs-modal.show');
      var url = baseUrl + 'admin/manage/users/' + user_id;
      console.log(url)
    // hide responsive modal in small screen
    if (dtrModal.length) {
      dtrModal.modal('hide');
    }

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
          url: baseUrl + 'admin/manage/users/' + user_id,
          success: function success() {
            dt_adv_filter_table.DataTable().ajax.reload();

          },
          error: function error(_error) {
            console.log(_error);
          }
        });

        // success sweetalert
        Swal.fire({
          icon: 'success',
          title: 'Deleted!',
          text: 'The user has been deleted!',
          customClass: {
            confirmButton: 'btn btn-success'
          }
        }).then(function () {
          dt_adv_filter_table.DataTable().ajax.reload();
        });
      } else if (result.dismiss === Swal.DismissReason.cancel) {
        Swal.fire({
          title: 'Cancelled',
          text: 'The User is not deleted!',
          icon: 'error',
          customClass: {
            confirmButton: 'btn btn-success'
          }
        });
      }
    });
  });


  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});
