/**
 * App user list (jquery)
 */

'use strict';

$(function () {
  var dataTableFundHistory = $('.datatables-fund-history');
  var dt_history;
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  // Categories List datatable
  if (dataTableFundHistory.length) {
     dt_history = dataTableFundHistory.DataTable({
      processing: true,
      serverSide: true,
      // pagingType: 'simple_numbers',
      ajax: {
        url: baseUrl + 'admin/general/funds/histroy'
      },
      columns: [
        // columns according to JSON
        { data: '' },
        { data: 'id' },
        { data: 'additional_description' },
        { data: 'total_items_price' },
        { data: 'seller_id' },
        { data: 'buyer_id' },
        { data: 'pay_for_seller' },
        { data: 'admin_profit' },
        // { data: '' }
      ],
      columnDefs: [
        {
          // For Responsive
          className: 'control',
          orderable: false,
          searchable: false,
          responsivePriority: 2,
          targets: 0,
          render: function (data, type, full, meta) {
            return '';
          }
        },
        {
          targets: 1,
          searchable: false,
          visible: false
        },
        {
          // Discription
          targets: 2,
          render: function (data, type, full, meta) {
            var $name = full['additional_description'];
            return '<span class="text-nowrap">' + $name + '</span>';
          }
        },
        {
          // total_items_price
          targets: 3,
          render: function (data, type, full, meta) {
            var $name = full['total_items_price'];
            return '<span class="text-nowrap">' + $name + '</span>';
          }
        },
        {
          // seller
          targets: 4,
          render: function (data, type, full, meta) {
            var $name = full['seller_id'];
            return '<span class="text-nowrap">' + $name + '</span>';
          }
        },
        {
          // buyer
          targets: 5,
          render: function (data, type, full, meta) {
            var $name = full['buyer_id'];
            return '<span class="text-nowrap">' + $name + '</span>';
          }
        },
        {
          // pay_for_seller
          targets: 6,
          render: function (data, type, full, meta) {
            var $name = full['pay_for_seller'];
            return '<span class="text-nowrap">' + $name + '</span>';
          }
        },
        {
          // pay_for_seller
          targets: 7,
          render: function (data, type, full, meta) {
            var $name = full['admin_profit'];
            return '<span class="text-nowrap">' + $name + '</span>';
          }
        },


        // {
        //   // Actions
        //   targets: -1,
        //   searchable: false,
        //   title: 'Actions',
        //   orderable: false,
        //   render: function (data, type, full, meta) {
        //     return (
        //       '<span class="text-nowrap"><button class="btn btn-sm btn-icon me-2 edit-record" data-id="' +
        //       full['id'] +
        //       '" data-bs-target="#editCategoryModal" data-bs-toggle="modal" data-bs-dismiss="modal"><i class="bx bx-edit"></i></button>' +
        //       '<button data-id="' +
        //       full['id'] +
        //       '" class="btn btn-sm btn-icon delete-record"><i class="bx bx-trash"></i></button></span>'
        //     );
        //   }
        // }
      ],
      order: [[1, 'asc']],

      dom:
        '<"row mx-1"' +
        '<"col-sm-12 col-md-3" l>' +
        '<"col-sm-12 col-md-9"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-md-end justify-content-center flex-wrap me-1"<"me-3"f>B>>' +
        '>t' +
        '<"row mx-2"' +
        '<"col-sm-12 col-md-6"i>' +
        '<"col-sm-12 col-md-6"p>' +
        '>',
      language: {
        sLengthMenu: '_MENU_',
        search: 'Search',
        searchPlaceholder: 'Search..'
      },
      // Buttons with Dropdown
      buttons: [
        // {
        //   text: 'Add Category',
        //   className: 'add-new btn btn-primary mb-3 mb-md-0',
        //   attr: {
        //     'data-bs-toggle': 'modal',
        //     'data-bs-target': '#addCategoryModal'
        //   },
        //   init: function (api, node, config) {
        //     $(node).removeClass('btn-secondary');
        //   }
        // }
      ],
      // orderCellsTop: true,
      // For responsive popup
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
      },
      initComplete: function () {
        // Adding role filter once table initialized
        this.api()
          .columns(2)
          .every(function () {
            var column = this;
            var select = $(
              '<select id="UserRole" class="form-select text-capitalize"><option value=""> Select Role </option></select>'
            )
              .appendTo('.user_role')
              .on('change', function () {
                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                column.search(val ? '^' + val + '$' : '', true, false).draw();
              });

            column
              .data()
              .unique()
              .sort()
              .each(function (d, j) {
                select.append('<option value="' + d + '" class="text-capitalize">' + d + '</option>');
              });
          });
      }
    });
  }

  // $(document).on('click', '.edit-record', function () {
  //   var object_id = $(this).data('id');

  //   // get data
  //   $.get(`${baseUrl}admin/general/categories\/${object_id}\/edit`, function (data) {
  //     $('#editCategoryForm').find('#id').val(data.id);
  //     $('#editCategoryForm').find('#name').val(data.name);
  //   });
  // });

  // Delete Record
  // $('.datatables-categories tbody').on('click', '.delete-record', function () {
  //   dt_category.row($(this).parents('tr')).remove().draw();
  // });
  // $(document).on('click', '.delete-record', function () {
  //   var object_id = $(this).data('id');

  //   // sweetalert for confirmation of delete
  //   Swal.fire({
  //     title: 'Are you sure?',
  //     text: "You won't be able to revert this!",
  //     icon: 'warning',
  //     showCancelButton: true,
  //     confirmButtonText: 'Yes, delete it!',
  //     customClass: {
  //       confirmButton: 'btn btn-primary me-3',
  //       cancelButton: 'btn btn-label-secondary'
  //     },
  //     buttonsStyling: false
  //   }).then(function (result) {
  //     if (result.value) {
  //       // delete the data
  //       $.ajax({
  //         headers: {
  //           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //         },
  //         type: 'DELETE',
  //         url: `${baseUrl}admin/general/categories/${object_id}`,
  //         success: function () {},
  //         error: function (error) {
  //           console.log(error);
  //         }
  //       });

  //       // success sweetalert
  //       Swal.fire({
  //         icon: 'success',
  //         title: 'Deleted!',
  //         text: 'The role has been deleted!',
  //         customClass: {
  //           confirmButton: 'btn btn-success'
  //         }
  //       }).then(function () {
  //         window.location.reload(true);
  //       });
  //     } else if (result.dismiss === Swal.DismissReason.cancel) {
  //       Swal.fire({
  //         title: 'Cancelled',
  //         text: 'The Category is not deleted!',
  //         icon: 'error',
  //         customClass: {
  //           confirmButton: 'btn btn-success'
  //         }
  //       });
  //     }
  //   });
  // });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);
});
