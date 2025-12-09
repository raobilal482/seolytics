
/**
 * DataTables Advanced (jquery)
 */

// 'use strict';

$(function () {
  var dt_ajax_table = $('.datatables-ajax'),
  dt_filter_table = $('.dt-column-search'),
  dt_adv_filter_table = $('.dt-advanced-search'),
  dt_responsive_table = $('.dt-responsive');
  ticketAdd = baseUrl + 'admin/general/disputes/create';


  var dt_adv_filter_table = $('.dt-advanced-search');
  var table;
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  function initializeDataTable(formData = {}) {
    table = dt_adv_filter_table.DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: baseUrl + 'admin/general/disputes',
        data: function (d) {
          return $.extend({}, d, formData);
        }
      },
      columns: [
        // { data: 'id' },
        { data: 'id' },
        { data: 'reason' },
        { data: 'description' },
        // { data: 'type' },
        { data: 'status' },
        { data: 'order' },
        { data: 'action' }
      ],

    });
  }
  initializeDataTable();
  $('#filterForm').on('submit', function (e) {
    e.preventDefault();
    var formData = {
      reason: $('#reason').val(),
      description: $('#description').val(),
      dispute_status: $('#dispute_status').val(),
      user_filter: $('#user_filter').val(),
      show_trash_disputes: $('#show_trash_disputes').is(':checked') ? 1 : 0
    };
    table.destroy();
    if (Object.values(formData).some(field => field !== '')) {
      initializeDataTable(formData);
    } else {
      initializeDataTable();
    }
  });
  // if (dt_adv_filter_table.length) {
  //   var dt_adv_filter = dt_adv_filter_table.DataTable({
  //     // dom: "<'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6 dataTables_pager'p>>",
  //     ajax: baseUrl + 'admin/general/disputes',
  //     processing: true,
  //     serverSide: true,
  //     columns: [
  //       // columns according to JSON
  //       // { data: 'id' },
  //       { data: 'id' },
  //       { data: 'reason' },
  //       { data: 'description' },
  //       // { data: 'type' },
  //       { data: 'status' },
  //       { data: 'order' },
  //       { data: 'action' }
  //     ],


  //     columnDefs: [
  //       {
  //         className: 'control',
  //         orderable: false,
  //         searchable: false,
  //         targets: 0,
  //         render: function (data, type, full, meta) {
  //           return '';
  //         }
  //       }
  //     ],
  //     orderCellsTop: true,
  //     responsive: {
  //       details: {
  //         display: $.fn.dataTable.Responsive.display.modal({
  //           header: function (row) {
  //             var data = row.data();
  //             return 'Details of ' + data['id'];
  //           }
  //         }),
  //         type: 'column',
  //         renderer: function (api, rowIdx, columns) {
  //           var data = $.map(columns, function (col, i) {
  //             values = col.data;
  //             return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
  //               ? '<tr data-dt-row="' +
  //                   col.rowIndex +
  //                   '" data-dt-column="' +
  //                   col.columnIndex +
  //                   '">' +
  //                   '<td>' +
  //                   col.title +
  //                   ':' +
  //                   '</td> ' +
  //                   '<td>' +
  //                   col.data +
  //                   '</td>' +
  //                   '</tr>'
  //               : '';
  //           }).join('');

  //           return data ? $('<table class="table"/><tbody />').append(data) : false;
  //         }
  //       }
  //     }
  //   });
  // }
//   $('#price').on('input', function() {
//     var changedValue = $(this).val();
//     console.log(changedValue);
//     $('#min-price').text(changedValue); // Update min price label
// });
$('.form-range').each(function() {
  var $input = $(this);
  var $minLabel = $input.parent().find('.price-labels:first');

  $input.on('input', function() {
      var changedValue = $(this).val();
      $minLabel.text(changedValue);
  });
});


//   $('#filterForm').on('submit', function(e) {
//     e.preventDefault();

//     $.ajax({
//         url: baseUrl + 'admin/general/disputes',
//         method: 'GET',
//         data: $(this).serialize(), // Serialize the form data
//         success: function(response) {
//             if (response.status === 'success' && response.data) {
//                 // Clear existing data and add new data to DataTable
//                 dt_adv_filter_table.DataTable().clear().rows.add(response.data).draw();
//             } else {
//               dt_adv_filter_table.DataTable().clear().rows.add([]).draw();
//             }
//         },
//         error: function(xhr, status, error) {
//             console.error('Error:', error);
//         }
//     });
// });

$(document).on('click', '.delete-record', function () {
  var object_id = $(this).data('id');
  console.log(object_id);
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
        url: `${baseUrl}admin/general/disputes/${object_id}`,
        success: function () {},
        error: function (error) {
          console.log(error);
        }
      });

      // success sweetalert
      Swal.fire({
        icon: 'success',
        title: 'Deleted!',
        text: 'The Dispute has been deleted!',
        customClass: {
          confirmButton: 'btn btn-success'
        }
      }).then(function () {
        window.location.reload(true);
      });
    } else if (result.dismiss === Swal.DismissReason.cancel) {
      Swal.fire({
        title: 'Cancelled',
        text: 'The Dispute is not deleted!',
        icon: 'error',
        customClass: {
          confirmButton: 'btn btn-success'
        }
      });
    }
  });
});
$('.show_filters').click(function(){
  if($(this).prop('checked')){
    // Show the div when the checkbox is checked
   $('.filterbox').removeClass('d-none');
  } else {
    // Hide the div when the checkbox is unchecked
    $('.filterbox').addClass('d-none');
  }
});
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});
