/**
 * app-ecommerce-product-list
 */

// 'use strict';

// Datatable (jquery)
$(function () {
  let borderColor, bodyBg, headingColor;

  // Variable declaration for table
  var dt_product_table = $('.datatables-sites'),
    productAdd = baseUrl + 'user/buyer/sites/create',
    productEdit = baseUrl + 'user/buyer/sites/';

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  // E-commerce Products datatable

  if (dt_product_table.length) {

    var dt_products = dt_product_table.DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: baseUrl + 'user/buyer/sites'
      },
      columns: [
        // columns according to JSON
        { data: 'id' },
        // { data: 'id' },
        { data: 'domain_article_link' },
        { data: 'articles' },
        // { data: 'sku' },
        { data: 'price' },
        { data: 'category_name' },
        { data: 'is_active' },
        // { data: '' }
      ],
      columnDefs: [
        {
          // For Responsive
          className: 'control',
          searchable: false,
          orderable: false,
          responsivePriority: 2,
          targets: 0,
          render: function (data, type, full, meta) {
            return '';
          }
        },
        // {
        //   // For Checkboxes
        //   targets: 1,
        //   orderable: false,
        //   checkboxes: {
        //     selectAllRender: '<input type="checkbox" class="form-check-input">'
        //   },
        //   render: function () {
        //     return '<input type="checkbox" class="dt-checkboxes form-check-input" >';
        //   },
        //   searchable: false
        // },
        {
          // User full name and email
          targets: 1,
          responsivePriority: 4,
          render: function (data, type, full, meta) {
            var $title = full['title'],
              $domain_article_link = full['domain_article_link']
            // Creates full output for row
            var $row_output =
              '<div class="d-flex justify-content-start align-items-center user-name">' +

              '<div class="d-flex flex-column">' +
              '<span class="fw-medium">' +
               $title  +
              '</span> '+
              '<small class="text-muted">' +
              $domain_article_link +
              '</small>' +
              '</div>' +
              '</div>';
            return $row_output;
          }
        },
        {
          // price
          targets: 2,
          render: function (data, type, full, meta) {
              var $articles = full['articles'];

              if ($articles == 1) {
                  return '<div class="d-flex justify-content-center align-items-center"><i class="fa fa-check fa-sm p-2 text-success"></i></div>';
              } else {
                  return '<div class="d-flex justify-content-center align-items-center"><i class="fa fa-times fa-sm p-2 text-danger"></i></div>';
              }
          }
      },
        {
          // Sku
          targets: 3,
          sortable: false,
          render: function (data, type, full, meta) {
            var $moz_da = full['moz_da'];
            var $semrush_as = full['semrush_as'];
            var $semrush_trafic = full['semrush_trafic'];
            var $ahref_dr = full['ahref_dr'];
            var $ahref_trafic = full['ahref_trafic'];
            var $ahref_reffering_domain = full['ahref_reffering_domain'];
            var $ahref_linked_domains = full['ahref_linked_domains'];

            return '<div class="d-flex justify-content-between"> <strong>Moz Domain Authority:</strong> <span>' + $moz_da + '</span></div>'+
            '<div class="d-flex justify-content-between"> <strong>SEMRush Authority Score:</strong> <span>' + $semrush_as + '</span></div>'+
            '<div class="d-flex justify-content-between"> <strong>SEMRush Traffic:</strong> <span>' + $semrush_trafic + '</span></div>'+
            '<div class="d-flex justify-content-between"> <strong>Ahrefs Domain Rating:</strong> <span>' + $ahref_dr + '</span></div>'+
            '<div class="d-flex justify-content-between"> <strong>Ahrefs Traffic:</strong> <span>' + $ahref_trafic + '</span></div>'+
            '<div class="d-flex justify-content-between"> <strong>Ahrefs Referring Domains:</strong> <span>' + $ahref_reffering_domain + '</span></div>'+
            '<div class="d-flex justify-content-between"> <strong>Ahref Linked Domains:</strong> <span>' + $ahref_linked_domains + '</span></div>';
          }
        },
        {
          // price
          targets: 4,
          render: function (data, type, full, meta) {
            var $price = full['price'];

            return '<span>' + $price + '</span>';
          }
        },
        {
          // Product Category
          targets: 5,
          responsivePriority: 5,
          render: function (data, type, full, meta) {
            return "<span class='text-truncate d-flex align-items-center'>" + full['category_name'] + '</span>';
          }
        },
        {
          // Status
          targets: 6,
          render: function (data, type, full, meta) {
            return full['is_active'] ? 'Yes' : 'No';
          }
        },
        {
          // Actions
          targets: 7,
          title: 'Actions',
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return (    '<a href="'+baseUrl+'user/buyer/sites/'+full['id']+'" class="btn btn-sm btn-primary">View</a>'
              // '<div class="d-inline-block text-nowrap">' +
              // '<a href="' +

              // full['id'] +
              // '/edit" class="btn btn-sm btn-icon"><i class="bx bx-edit"></i></a>' +
              // '<button class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded me-2"></i></button>' +
              // '<div class="dropdown-menu dropdown-menu-end m-0">' +
              // '<a href="javascript:0;" class="dropdown-item">View</a>' +
              // '<a href="javascript:0;" class="dropdown-item">Suspend</a>' +
              // '</div>' +
              // '</div>'
            );
          }
        }
      ],
      order: [2, 'asc'], //set any columns order asc/desc
      dom:
        '<"card-header d-flex border-top rounded-0 flex-wrap py-md-0"' +
        '<"me-5 ms-n2 pe-5"f>' +
        '<"d-flex justify-content-start justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex align-items-start align-items-md-center justify-content-sm-center mb-3 mb-sm-0"lB>>' +
        '>t' +
        '<"row mx-2"' +
        '<"col-sm-12 col-md-6"i>' +
        '<"col-sm-12 col-md-6"p>' +
        '>',
      lengthMenu: [7, 10, 20, 50, 70, 100], //for length of menu
      language: {
        sLengthMenu: '_MENU_',
        search: '',
        searchPlaceholder: 'Search Product',
        info: 'Displaying _START_ to _END_ of _TOTAL_ entries'
      },
      // Buttons with Dropdown
      buttons: [
        {
          extend: 'collection',
          className: 'btn btn-label-secondary dropdown-toggle me-3',
          text: '<i class="bx bx-export me-1"></i>Export',
          buttons: [
            {
              extend: 'print',
              text: '<i class="bx bx-printer me-2" ></i>Print',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('product-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              },
              customize: function (win) {
                // Customize print view for dark
                $(win.document.body)
                  .css('color', headingColor)
                  .css('border-color', borderColor)
                  .css('background-color', bodyBg);
                $(win.document.body)
                  .find('table')
                  .addClass('compact')
                  .css('color', 'inherit')
                  .css('border-color', 'inherit')
                  .css('background-color', 'inherit');
              }
            },
            {
              extend: 'csv',
              text: '<i class="bx bx-file me-2" ></i>Csv',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('product-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'excel',
              text: '<i class="bx bxs-file-export me-2"></i>Excel',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('product-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'pdf',
              text: '<i class="bx bxs-file-pdf me-2"></i>Pdf',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('product-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'copy',
              text: '<i class="bx bx-copy me-2" ></i>Copy',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('product-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            }
          ]
        },
        // {
        //   text: '<i class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Add Site</span>',
        //   className: 'add-new btn btn-primary',
        //   action: function () {
        //     window.location.href = productAdd;
        //   }
        // }
      ],
      // For responsive popup
      responsive: {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function (row) {
              var data = row.data();
              return 'Details of ' + data['product_name'];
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
        // this.api()
        // .columns(3)
        // .every(function () {
        //   var column = this;
        //   var select = $(
        //     '<select id="price" class="form-select text-capitalize "><option value=""> Select Price </option></select>'
        //   )
        //     .appendTo('.price')
        //     .on('change', function () {
        //       var val = $.fn.dataTable.util.escapeRegex($(this).val());
        //       column.search(val ? val : '', false, false).draw();
        //     });

        //   column
        //     .data()
        //     .unique()
        //     .sort()
        //     .each(function (d, j) {
        //       select.append('<option value="' + d + '">' + d + '</option>');
        //     });
        // });
      }
    });
    $('.dataTables_length').addClass('mt-0 mt-md-3 me-3');
    // To remove default btn-secondary in export buttons
    $('.dt-buttons > .btn-group > button').removeClass('btn-secondary');
    $('.dt-buttons').addClass('d-flex flex-wrap');
  }

  // Delete Record
  $('.datatables-products tbody').on('click', '.delete-record', function () {
    dt_products.row($(this).parents('tr')).remove().draw();
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);
});
