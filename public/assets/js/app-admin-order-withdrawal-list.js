/**
 * DataTables Advanced (jquery)
 */

// 'use strict';

$(function () {
  var dt_ajax_table = $('.datatables-ajax'),
  dt_filter_table = $('.dt-column-search'),
  dt_adv_filter_table = $('.dt-advanced-search'),
  dt_responsive_table = $('.dt-responsive');

  if (dt_adv_filter_table.length) {
    var dt_adv_filter = dt_adv_filter_table.DataTable({
      processing: true,
      serverSide: true,
      dom: "<'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6 dataTables_pager'p>>",
      ajax: baseUrl + 'admin/manage/approved-admin/index/'+seller_id,
      columns: [
        // columns according to JSON
        { data: 'id' },
        { data: 'id' },
        { data: 'order_placed_at' },
        { data: 'total_price' },
        {data: 'is_eligible_withdrawal_amount'},
        {data: 'is_request_withdrawal_amount'},
        {data: 'is_sending_withdrawal_amount'},
        { data: 'status' },
        { data: 'action' }

        // { data: 'id' },
        // { data: 'id' },
        // { data: 'amount' },
        // { data: 'seller_id' },
        // { data: 'order_id' },
        // { data: 'payment_id' },
        // { data: 'is_approve' },
        // { data: 'action' }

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
      },
      order: [[1, 'asc']],
      dom:
        '<"card-header d-flex align-items-md-center pb-md-2 flex-wrap"' +
        '<"me-5 ms-n2"f>' +
        '<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-end align-items-md-center justify-content-md-end pt-0 gap-3 flex-wrap"l<"review_filter"> <"mx-0 me-md-n3 mt-sm-0"B>>' +
        '>t' +
        '<"row mx-2"' +
        '<"col-sm-12 col-md-6"i>' +
        '<"col-sm-12 col-md-6"p>' +
        '>',
      language: {
        sLengthMenu: '_MENU_',
        search: '',
        searchPlaceholder: 'Search Order'
      },
      buttons:[]
    });
  }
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


  $('#filterForm').on('submit', function(e) {
    e.preventDefault();
      console.log($(this).serialize())
    $.ajax({
        url: baseUrl + 'user/seller/withdrawal-request',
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
