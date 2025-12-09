/**
 * DataTables Advanced (jquery)
 */

// 'use strict';

$(function () {
  var sitesGetUrl = baseUrl + 'admin/general/sites/';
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
        url: sitesGetUrl,
        data: d => $.extend({}, d, formData)
      },
      columns: [
        { data: 'id' },
        // { data: 'deleted_at' },
        { data: 'title' },
        { data: 'rank' },
        { data: 'price' },
        { data: 'language_name' },
        { data: 'category_name' },
        { data: 'is_active' },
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

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});

// $(function () {
//   const sitesGetUrl = `${baseUrl}admin/general/sites/`;
//   const dtAdvFilterTable = $('.dt-advanced-search');
//   let table;

//   $.ajaxSetup({
//     headers: {
//       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//     }
//   });

//   const getFormData = () => ({
//     title: $('#title').val(),
//     language: $('#language').val(),
//     category: $('#category').val(),
//     is_active: $('#is_active').is(':checked') ? 1 : 0,
//     price_with_articles: $('#price_with_articles').val(),
//     price_without_articles: $('#price_without_articles').val(),
//     moz_da: $('#moz_da').val(),
//     semrush_as: $('#semrush_as').val(),
//     semrush_trafic: $('#semrush_trafic').val(),
//     ahref_dr: $('#ahref_dr').val(),
//     ahref_trafic: $('#ahref_trafic').val(),
//     ahref_referring_domains: $('#ahref_referring_domains').val(),
//     ahref_linked_domains: $('#ahref_linked_domains').val(),
//     order_by: $('#order_by').val(),
//     sort: $('#sort').val(),
//     show_trash_sites: $('#show_trash_sites').is(':checked') ? 1 : 0
//   });

//   const initializeDataTable = (formData = {}) => {
//     table = dtAdvFilterTable.DataTable({
//       processing: true,
//       serverSide: true,
//       ajax: {
//         url: sitesGetUrl,
//         data: d => $.extend({}, d, formData)
//       },
//       columns: [
//         { data: 'id' },
//         { data: 'title' },
//         { data: 'rank' },
//         { data: 'price' },
//         { data: 'language_name' },
//         { data: 'category_name' },
//         { data: 'is_active' },
//         { data: 'action' }
//       ],
//     });
//   };

//   $('#filterForm').on('submit', function (e) {
//     e.preventDefault();
//     const formData = getFormData();
//     const hasFilters = Object.values(formData).some(field => field !== '');

//     if (hasFilters) {
//       table.destroy();
//       initializeDataTable(formData);
//     }
//   });

//   $('.form-range').each(function () {
//     const $input = $(this);
//     const $minLabel = $input.parent().find('.price-labels:first');

//     $input.on('input', function () {
//       const changedValue = $(this).val();
//       $minLabel.text(changedValue);
//     });
//   });

//   $('.show_filters').on('change', function () {
//     const filterBox = $('.filterbox');
//     filterBox.toggleClass('d-none', !$(this).prop('checked'));
//   });

//   // Run only after DataTable is fully initialized
//   setTimeout(() => {
//     $('.dataTables_filter .form-control').removeClass('form-control-sm');
//     $('.dataTables_length .form-select').removeClass('form-select-sm');
//   }, 200);

//   // Initial DataTable setup
//   initializeDataTable();
// });


//   function filterColumn(i, minVal, maxVal) {
//     $.fn.dataTable.ext.search = [];
//     $.fn.dataTable.ext.search.push(
//         function(settings, data, dataIndex) {
//             var value = parseFloat(data[i]) || 0; // Assuming numerical values in the column
//             if ((isNaN(minVal) || value >= minVal) && (isNaN(maxVal) || value <= maxVal)) {
//                 return true;
//             }
//             return false;
//         }
//     );

//     dt_adv_filter_table.DataTable().draw();
// }

//   function filterColumns(i, val) {

//       dt_adv_filter_table.DataTable().column(i).search(val, false, true).draw();
//     }

// if (dt_adv_filter_table.length) {
//   var dt_adv_filter = dt_adv_filter_table.DataTable({
//     // dom: "<'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6 dataTables_pager'p>>",
//     ajax: baseUrl + 'admin/general/sites',
//     // processing: true,
//     // serverSide: true,
//     columns: [
//       // columns according to JSON
//       { data: 'id' },
//       // { data: 'deleted_at' },
//       { data: 'title' },
//       { data: 'rank' },
//       { data: 'price' },
//       { data: 'language_name' },
//       { data: 'category_name' },
//       { data: 'is_active' },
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
//       },

//     ],
//     orderCellsTop: true,
// responsive: {
//   details: {
//     display: $.fn.dataTable.Responsive.display.modal({
//       header: function (row) {
//         var data = row.data();
//         return 'Details of ' + data['id'];
//       }
//     }),
//     type: 'column',
//     renderer: function (api, rowIdx, columns) {
//       var data = $.map(columns, function (col, i) {
//         values = col.data;
//         return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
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

//   });
// }




// $('#submitBtn').on('click', function(e) {
//   data = $(this).serialize(); // Serialize the form data
// })

//   $('#filterForm').on('submit', function(e) {
//     e.preventDefault();

//     $.ajax({
//         url: baseUrl + 'admin/general/sites',
//         method: 'GET',
//         data: $(this).serialize(), // Serialize the form data

//         success: function(response) {
//             if (response.status === 'success' && response.data) {
//               // $('.dt-advanced-search').empty();

//               $('.dt-advanced-search').DataTable().clear().rows.add(response.data).draw();
//             } else {
//               dt_adv_filter_table.DataTable().clear().rows.add([]).draw();
//             }
//         },
//         error: function(xhr, status, error) {
//             console.error('Error:', error);
//         }
//     });
// });


