/**
 * app-ecommerce-ticket-list
 */

'use strict';

// Datatable (jquery)
$(function () {
  let borderColor, bodyBg, headingColor;

  // Variable declaration for table
  var dt_ticket_table = $('.datatables-tickets'),
    ticketAdd = baseUrl + 'user/buyer/tickets/create';
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  // E-commerce tickets datatable

  if (dt_ticket_table.length) {

    var dt_tickets = dt_ticket_table.DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: baseUrl + 'user/buyer/tickets'
    },

      columns: [
        // columns according to JSON
        { data: 'id' },
        { data: 'id' },
        { data: 'subject' },
        { data: 'description' },
        { data: 'type' },
        { data: 'status' },
        { data: 'assigned_to' },
        { data: '' }
      ],
      orderCellsTop: true,
      // columnDefs: [
      //   {
      //     // For Responsive
      //     className: 'control',
      //     searchable: false,
      //     orderable: false,
      //     responsivePriority: 2,
      //     targets: 0,
      //     render: function (data, type, full, meta) {
      //       return '';
      //     }
      //   },
      //   {
      //     // For Checkboxes
      //     targets: 1,
      //     orderable: false,
      //     checkboxes: {
      //       selectAllRender: '<input type="checkbox" class="form-check-input">'
      //     },
      //     render: function () {
      //       return '<input type="checkbox" class="dt-checkboxes form-check-input" >';
      //     },
      //     searchable: false
      //   },
      //   {
      //     // ticket name and ticket_brand
      //     targets: 2,
      //     responsivePriority: 1,
      //     render: function (data, type, full, meta) {
      //       var $subject = full['subject'],
      //         $id = full['id'];
      //       // Creates full output for ticket name and ticket_brand
      //       var $row_output =
      //         '<div class="d-flex justify-content-start align-items-center ticket-name">' +
      //         '<div class="d-flex flex-column">' +
      //         '<h6 class="text-body text-nowrap mb-0">' +
      //         $subject +
      //         '</h6>' +
      //         '</div>' +
      //         '</div>';
      //       return $row_output;
      //     }
      //   },
      //   {
      //     // ticket name and ticket_brand
      //     targets: 3,
      //     responsivePriority: 1,
      //     render: function (data, type, full, meta) {
      //       var $description = full['description'],
      //         $id = full['id'];
      //       // Creates full output for ticket name and ticket_brand
      //       var $row_output =
      //         '<div class="d-flex justify-content-start align-items-center ticket-name">' +
      //         '<div class="d-flex flex-column">' +
      //         '<h6 class="text-body text-nowrap mb-0">' +
      //         $description +
      //         '</h6>' +
      //         '</div>' +
      //         '</div>';
      //       return $row_output;
      //     }
      //   },
      //   {
      //     // Sku
      //     targets: 4,
      //     render: function (data, type, full, meta) {
      //       var $type = full['type'];

      //       return '<span>' + $type + '</span>';
      //     }
      //   },
      //   {
      //     // price
      //     targets: 5,
      //     render: function (data, type, full, meta) {
      //       var $status = full['status'];

      //       return '<span>' + $status + '</span>';
      //     }
      //   },
      //   {
      //     targets: 5,
      //     responsivePriority: 5,
      //     render: function (data, type, full, meta) {
      //         // Assuming 'created_by' contains the creation timestamp
      //         var createdTime = new Date(full['created_at']);
      //         var currentTime = new Date();
      //         var timeDifference = currentTime - createdTime;
      //         var secondsDifference = Math.floor(timeDifference / 1000);

      //         // Define time intervals
      //         var intervals = {
      //             year: 31536000,
      //             month: 2592000,
      //             week: 604800,
      //             day: 86400,
      //             hour: 3600,
      //             minute: 60,
      //             second: 1
      //         };

      //         // Calculate the time ago
      //         var timeAgo;
      //         for (var interval in intervals) {
      //             var value = Math.floor(secondsDifference / intervals[interval]);
      //             if (value >= 1) {
      //                 timeAgo = value + ' ' + interval + (value > 1 ? 's' : '') + ' ago';
      //                 break;
      //             }
      //         }

      //         // If timeAgo is still undefined, it means the time difference is less than a second
      //         if (!timeAgo) {
      //             timeAgo = 'just now';
      //         }

      //         return "<span class='text-truncate d-flex align-items-center'>" + timeAgo + '</span>';
      //     }
      // },

      //   {
      //     // Status
      //     targets: -3,
      //     render: function (data, type, full, meta) {
      //       return '<span class="badge text-capitalized>' + full['assigned_to'] + '</span>';
      //     }
      //   },
      //   {
      //     // Actions
      //     targets: -1,
      //     title: 'Actions',
      //     searchable: false,
      //     orderable: false,
      //     render: function (data, type, full, meta) {
      //       return (
      //         '<button data-id="' +
      //         full['id'] +
      //         '" class="btn btn-sm btn-icon delete-record"><i class="bx bx-trash"></i></button></span>'
      //       );
      //     }
      //   }
      // ],

      // order: [2, 'asc'], //set any columns order asc/desc
      // dom:
      //   '<"card-header d-flex border-top rounded-0 flex-wrap py-md-0"' +
      //   '<"me-5 ms-n2 pe-5"f>' +
      //   '<"d-flex justify-content-start justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex align-items-start align-items-md-center justify-content-sm-center mb-3 mb-sm-0"lB>>' +
      //   '>t' +
      //   '<"row mx-2"' +
      //   '<"col-sm-12 col-md-6"i>' +
      //   '<"col-sm-12 col-md-6"p>' +
      //   '>',
      // lengthMenu: [7, 10, 20, 50, 70, 100], //for length of menu
      // language: {
      //   sLengthMenu: '_MENU_',
      //   search: '',
      //   searchPlaceholder: 'Search ticket',
      //   info: 'Displaying _START_ to _END_ of _TOTAL_ entries'
      // },
    //   Buttons with Dropdown
      // buttons: [
      //   {
      //     extend: 'collection',
      //     className: 'btn btn-label-secondary dropdown-toggle me-3',
      //     text: '<i class="bx bx-export me-1"></i>Export',
      //     buttons: [
      //       {
      //         extend: 'print',
      //         text: '<i class="bx bx-printer me-2" ></i>Print',
      //         className: 'dropdown-item',
      //         exportOptions: {
      //           columns: [1, 2, 3, 4, 5, 6, 7],
      //           format: {
      //             body: function (inner, coldex, rowdex) {
      //               if (inner.length <= 0) return inner;
      //               var el = $.parseHTML(inner);
      //               var result = '';
      //               $.each(el, function (index, item) {
      //                 if (item.classList !== undefined && item.classList.contains('ticket-name')) {
      //                   result = result + item.lastChild.firstChild.textContent;
      //                 } else if (item.innerText === undefined) {
      //                   result = result + item.textContent;
      //                 } else result = result + item.innerText;
      //               });
      //               return result;
      //             }
      //           }
      //         },

      //         customize: function (win) {
      //           // Customize print view for dark
      //           $(win.document.body)
      //             .css('color', headingColor)
      //             .css('border-color', borderColor)
      //             .css('background-color', bodyBg);
      //           $(win.document.body)
      //             .find('table')
      //             .addClass('compact')
      //             .css('color', 'inherit')
      //             .css('border-color', 'inherit')
      //             .css('background-color', 'inherit');
      //         }
      //       },
      //       {
      //         extend: 'csv',
      //         text: '<i class="bx bx-file me-2" ></i>Csv',
      //         className: 'dropdown-item',
      //         exportOptions: {
      //           columns: [1, 2, 3, 4, 5, 6, 7],
      //           format: {
      //             body: function (inner, coldex, rowdex) {
      //               if (inner.length <= 0) return inner;
      //               var el = $.parseHTML(inner);
      //               var result = '';
      //               $.each(el, function (index, item) {
      //                 if (item.classList !== undefined && item.classList.contains('ticket-name')) {
      //                   result = result + item.lastChild.firstChild.textContent;
      //                 } else if (item.innerText === undefined) {
      //                   result = result + item.textContent;
      //                 } else result = result + item.innerText;
      //               });
      //               return result;
      //             }
      //           }
      //         }
      //       },
      //       {
      //         extend: 'excel',
      //         text: '<i class="bx bxs-file-export me-2"></i>Excel',
      //         className: 'dropdown-item',
      //         exportOptions: {
      //           columns: [1, 2, 3, 4, 5, 6, 7],
      //           format: {
      //             body: function (inner, coldex, rowdex) {
      //               if (inner.length <= 0) return inner;
      //               var el = $.parseHTML(inner);
      //               var result = '';
      //               $.each(el, function (index, item) {
      //                 if (item.classList !== undefined && item.classList.contains('ticket-name')) {
      //                   result = result + item.lastChild.firstChild.textContent;
      //                 } else if (item.innerText === undefined) {
      //                   result = result + item.textContent;
      //                 } else result = result + item.innerText;
      //               });
      //               return result;
      //             }
      //           }
      //         }
      //       },
      //       {
      //         extend: 'pdf',
      //         text: '<i class="bx bxs-file-pdf me-2"></i>Pdf',
      //         className: 'dropdown-item',
      //         exportOptions: {
      //           columns: [1, 2, 3, 4, 5, 6, 7],
      //           format: {
      //             body: function (inner, coldex, rowdex) {
      //               if (inner.length <= 0) return inner;
      //               var el = $.parseHTML(inner);
      //               var result = '';
      //               $.each(el, function (index, item) {
      //                 if (item.classList !== undefined && item.classList.contains('ticket-name')) {
      //                   result = result + item.lastChild.firstChild.textContent;
      //                 } else if (item.innerText === undefined) {
      //                   result = result + item.textContent;
      //                 } else result = result + item.innerText;
      //               });
      //               return result;
      //             }
      //           }
      //         }
      //       },
      //       {
      //         extend: 'copy',
      //         text: '<i class="bx bx-copy me-2" ></i>Copy',
      //         className: 'dropdown-item',
      //         exportOptions: {
      //           columns: [1, 2, 3, 4, 5, 6, 7],
      //           format: {
      //             body: function (inner, coldex, rowdex) {
      //               if (inner.length <= 0) return inner;
      //               var el = $.parseHTML(inner);
      //               var result = '';
      //               $.each(el, function (index, item) {
      //                 if (item.classList !== undefined && item.classList.contains('ticket-name')) {
      //                   result = result + item.lastChild.firstChild.textContent;
      //                 } else if (item.innerText === undefined) {
      //                   result = result + item.textContent;
      //                 } else result = result + item.innerText;
      //               });
      //               return result;
      //             }
      //           }
      //         }
      //       }
      //     ]
      //   },
      //   {
      //       text: '<i class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Add Ticket</span>',
      //       className: 'add-new btn btn-primary',
      //       action: function () {
      //           $('#addTicketModal').modal('toggle');
      //       }
      //   }

      // ],
    //   For responsive popup
      // responsive: {
      //   details: {
      //     display: $.fn.dataTable.Responsive.display.modal({
      //       header: function (row) {
      //         var data = row.data();
      //         return 'Details of ' + data['ticket_name'];
      //       }
      //     }),
      //     type: 'column',
      //     renderer: function (api, rowIdx, columns) {
      //       var data = $.map(columns, function (col, i) {
      //         return col.title !== ''
      //           ? '<tr data-dt-row="' +
      //               col.rowIndex +
      //               '" data-dt-column="' +
      //               col.columnIndex +
      //               '">' +
      //               '<td>' +
      //               col.title +
      //               ':' +
      //               '</td> ' +
      //               '<td>' +
      //               col.data +
      //               '</td>' +
      //               '</tr>'
      //           : '';
      //       }).join('');

      //       return data ? $('<table class="table"/><tbody />').append(data) : false;
      //     }
      //   }
      // },
      initComplete: function () {}
    });
    $('.dataTables_length').addClass('mt-0 mt-md-3 me-3');
    // To remove default btn-secondary in export buttons
    $('.dt-buttons > .btn-group > button').removeClass('btn-secondary');
    $('.dt-buttons').addClass('d-flex flex-wrap');
  }

  // Delete Record
  // $('.datatables-tickets tbody').on('click', '.delete-record', function () {
  //   dt_tickets.row($(this).parents('tr')).remove().draw();
  // });
// Delete With sweet alert
$(document).on('click', '.delete-record', function () {
  var object_id = $(this).data('id');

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
        url: `${baseUrl}user/buyer/tickets/${object_id}`,
        success: function () {},
        error: function (error) {
          console.log(error);
        }
      });

      // success sweetalert
      Swal.fire({
        icon: 'success',
        title: 'Deleted!',
        text: 'The Ticket has been deleted!',
        customClass: {
          confirmButton: 'btn btn-success'
        }
      }).then(function () {
        window.location.reload(true);
      });
    } else if (result.dismiss === Swal.DismissReason.cancel) {
      Swal.fire({
        title: 'Cancelled',
        text: 'The Ticket is not deleted!',
        icon: 'error',
        customClass: {
          confirmButton: 'btn btn-success'
        }
      });
    }
  });
});
//   Filter form control to default size
//   ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);

});
