
/**
 * DataTables Advanced (jquery)
 */

// 'use strict';

$(function () {



  var ticketsGetUrl = baseUrl + 'user/tickets';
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
        url: ticketsGetUrl,
        data: d => $.extend({}, d, formData)
      },
      columns: [
      //  { data: 'id' },
        { data: 'id' },
        { data: 'subject' },
        { data: 'description' },
        { data: 'type' },
        { data: 'status' },
        { data: 'assigned_to' },
        { data: 'action' }
      ],

    });
  }
  initializeDataTable();
  $('#filterForm').on('submit', function (e) {
    e.preventDefault();
    var formData = {};
    // Loop through all input fields including checkboxes
    $('#filterForm :input').each(function () {
      // Check the type of the element
      switch (this.type) {
        case 'checkbox':
          // For checkboxes, assign 1 if checked, 0 if not checked
          formData[this.name] = this.checked ? 1 : 0;
          break;
        case 'select-one':
          // For select boxes, assign the selected option value
          formData[this.name] = $(this).val();
          break;
        default:
          // For other input fields, assign their values
          formData[this.name] = $(this).val();
      }
    });

    table.destroy();
    if (Object.values(formData).some(field => field !== '')) {
      initializeDataTable(formData);
    } else {
      initializeDataTable();
    }
  });
  $('.form-range').each(function () {
    var $input = $(this);
    var $minLabel = $input.parent().find('.price-labels:first');

    $input.on('input', function () {
      var changedValue = $(this).val();
      $minLabel.text(changedValue);
    });
  });
  $('.show_filters').click(function () {
    if ($(this).prop('checked')) {
      // Show the div when the checkbox is checked
      $('.filterbox').removeClass('d-none');
    } else {
      // Hide the div when the checkbox is unchecked
      $('.filterbox').addClass('d-none');
    }
  });
//   var dt_ajax_table = $('.datatables-ajax'),
//   dt_filter_table = $('.dt-column-search'),
//   dt_adv_filter_table = $('.dt-advanced-search'),
//   dt_responsive_table = $('.dt-responsive');
//   ticketAdd = baseUrl + 'user/tickets/create';

//   if (dt_adv_filter_table.length) {
//     var dt_adv_filter = dt_adv_filter_table.DataTable({
//       // dom: "<'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6 dataTables_pager'p>>",
//       serverSide:true,
//       processing:true,
//       ajax: {
//       url : baseUrl + 'user/tickets',
//       },
//       columns: [
//         // columns according to JSON
//         // { data: 'id' },
//         { data: 'id' },
//         { data: 'subject' },
//         { data: 'description' },
//         { data: 'type' },
//         { data: 'status' },
//         { data: 'assigned_to' },
//         { data: 'action' }
//       ],


//       // columnDefs: [
//       //   {
//       //     className: 'control',
//       //     orderable: false,
//       //     searchable: false,
//       //     targets: 0,
//       //     render: function (data, type, full, meta) {
//       //       return '';
//       //     }
//       //   }
//       // ],
//       orderCellsTop: true,
//       // responsive: {
//       //   details: {
//       //     display: $.fn.dataTable.Responsive.display.modal({
//       //       header: function (row) {
//       //         var data = row.data();
//       //         return 'Details of ' + data['id'];
//       //       }
//       //     }),
//       //     type: 'column',
//       //     renderer: function (api, rowIdx, columns) {
//       //       var data = $.map(columns, function (col, i) {
//       //         values = col.data;
//       //         return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
//       //           ? '<tr data-dt-row="' +
//       //               col.rowIndex +
//       //               '" data-dt-column="' +
//       //               col.columnIndex +
//       //               '">' +
//       //               '<td>' +
//       //               col.title +
//       //               ':' +
//       //               '</td> ' +
//       //               '<td>' +
//       //               col.data +
//       //               '</td>' +
//       //               '</tr>'
//       //           : '';
//       //       }).join('');

//       //       return data ? $('<table class="table"/><tbody />').append(data) : false;
//       //     }
//       //   }
//       // }
//     });
//   }
// //   $('#price').on('input', function() {
// //     var changedValue = $(this).val();
// //     console.log(changedValue);
// //     $('#min-price').text(changedValue); // Update min price label
// // });
// $('.form-range').each(function() {
//   var $input = $(this);
//   var $minLabel = $input.parent().find('.price-labels:first');

//   $input.on('input', function() {
//       var changedValue = $(this).val();
//       $minLabel.text(changedValue);
//   });
// });


//   $('#filterForm').on('submit', function(e) {
//     e.preventDefault();

//     $.ajax({
//         url: baseUrl + 'user/tickets',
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
        url: `${baseUrl}user/tickets/${object_id}`,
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
