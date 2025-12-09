/**
 * DataTables Advanced (jquery)
 */

// 'use strict';

$(function () {
  var ordersGetUrl = baseUrl + 'admin/general/orders/';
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
        url: ordersGetUrl,
        data: d => $.extend({}, d, formData)
      },
      columns: [
        { data: 'id' },
        { data: 'id' },
        { data: 'order_placed_at' },
        { data: 'total_price' },
        { data: 'status' },
        { data: 'action' }
      ],

    });
  }
  initializeDataTable();
  $('#filterForm').on('submit', function (e) {
    e.preventDefault();
    var formData = {};
    $('#filterForm :input').each(function () {
      // Check the type of the element
      switch(this.type) {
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
    console.log(formData);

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
      $('.filterbox').removeClass('d-none');
    } else {
      $('.filterbox').addClass('d-none');
    }
  });
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});




// $(function () {
//   var dt_adv_filter_table = $('.dt-advanced-search');
//   if (dt_adv_filter_table.length) {
//     var dt_adv_filter = dt_adv_filter_table.DataTable({
//       // dom: "<'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6 dataTables_pager'p>>",
//       ajax: baseUrl + 'admin/general/orders',
//       processing: true,
//       serverSide: true,
//       columns: [
//         // columns according to JSON
//         { data: 'id' },
//         { data: 'id' },
//         { data: 'order_placed_at' },
//         { data: 'total_price' },
//         { data: 'status' },
//         { data: 'action' }
//       ],

//       columnDefs: [
//         {
//           className: 'control',
//           orderable: false,
//           searchable: false,
//           targets: 0,
//           render: function (data, type, full, meta) {
//             return '';
//           }
//         }
//       ],
//       orderCellsTop: true,

//     });
//   }

// $('.form-range').each(function() {
//   var $input = $(this);
//   var $minLabel = $input.parent().find('.price-labels:first');

//   $input.on('input', function() {
//       var changedValue = $(this).val();
//       $minLabel.text(changedValue);
//   });
// });
// $('#filterForm').on('submit', function(e) {
//   e.preventDefault();

//   $.ajax({
//       url: baseUrl + 'admin/general/orders',
//       method: 'GET',
//       data: $(this).serialize(), // Serialize the form data
//       success: function(response) {
//           if (response.status === 'success' && response.data) {
//               // Clear existing data and add new data to DataTable
//               dt_adv_filter_table.DataTable().clear().rows.add(response.data).draw();
//           } else {
//             dt_adv_filter_table.DataTable().clear().rows.add([]).draw();
//           }
//       },
//       error: function(xhr, status, error) {
//           console.error('Error:', error);
//       }
//   });
// });
// $('.show_filters').click(function(){
// if($(this).prop('checked')){
//   // Show the div when the checkbox is checked
//  $('.filterbox').removeClass('d-none');
// } else {
//   // Hide the div when the checkbox is unchecked
//   $('.filterbox').addClass('d-none');
// }
// });

// setTimeout(() => {
//   $('.dataTables_filter .form-control').removeClass('form-control-sm');
//   $('.dataTables_length .form-select').removeClass('form-select-sm');
// }, 200);
// });

//   $('#price').on('input', function() {
//     var changedValue = $(this).val();
//     console.log(changedValue);
//     $('#min-price').text(changedValue); // Update min price label
// });

//   $('select.dt-input').on('change', function() {
//     var selectedValue = $(this).val();
//     var columnIndex = $(this).data('column');

//     if (selectedValue === '') { // If no option is selected
//       dt_adv_filter_table.DataTable().column(columnIndex).search('').draw(); // Clear column search
//     } else {
//       filterColumns(columnIndex, selectedValue); // Apply selected value as filter
//     }
//   });
//   $('#formRange2').on('input', function() {
//     var selectedValue = $(this).val();
//     var max = $(this).attr('max');
//     $('#price-labels').html(selectedValue);
//     var columnIndex = $(this).data('column');
//     if (selectedValue === '') { // If no option is selected
//       dt_adv_filter_table.DataTable().column(columnIndex).search('').draw(); // Clear column search
//     } else {
//       filterColumn(columnIndex, selectedValue, max); // Apply selected value as filter
//     }
// });

// $('#with_articles').on('change', function() {
//   var isChecked = $(this).prop('checked');
//   var columnIndex = $(this).data('column');
//   var selectedValue = isChecked ? 'Yes' : 'No';
//   filterColumns(columnIndex, selectedValue);
// });

// $('#is_active').on('change', function() {
//   var isChecked = $(this).prop('checked');
//   var columnIndex = $(this).data('column');
//   var selectedValue = isChecked ? 'Yes' : 'No';

//   filterColumns(columnIndex, selectedValue);
// });


//   // on key up from input field
//   $('input.dt-input').on('keyup', function () {
//     filterColumns($(this).attr('data-column'), $(this).val());
//   });



