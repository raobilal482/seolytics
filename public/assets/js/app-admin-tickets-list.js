$(function () {
  var dt_ajax_table = $('.datatables-ajax'),
  dt_filter_table = $('.dt-column-search'),
  dt_adv_filter_table = $('.dt-advanced-search'),
  dt_responsive_table = $('.dt-responsive');
  ticketAdd = baseUrl + 'user/tickets/create';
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
        url: baseUrl + 'admin/general/tickets',
        data: function (d) {
          return $.extend({}, d, formData);
        }
      },
      columns: [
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
    var formData = {
      subject: $('#subject').val(),
      description: $('#description').val(),
      order_status: $('#order_status').val(),
      ticket_type: $('#ticket_type').val(),
      show_trash_tickets: $('#show_trash_tickets').is(':checked') ? 1 : 0
    };
    table.destroy();
    if (Object.values(formData).some(field => field !== '')) {
      initializeDataTable(formData);
    } else {
      initializeDataTable();
    }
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
  // if (dt_adv_filter_table.length) {
  //   var dt_adv_filter = dt_adv_filter_table.DataTable({
  //     // dom: "<'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6 dataTables_pager'p>>",
  //     ajax: baseUrl + 'admin/general/tickets',
  //     processing: true,
  //     serverSide: true,
  //     columns: [
  //       // columns according to JSON
  //       // { data: 'id' },
  //       { data: 'id' },
  //       { data: 'subject' },
  //       { data: 'description' },
  //       { data: 'type' },
  //       { data: 'status' },
  //       { data: 'assigned_to' },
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

  //   });
  // }
  //   $('#price').on('input', function() {
  //     var changedValue = $(this).val();
  //     console.log(changedValue);
  //     $('#min-price').text(changedValue); // Update min price label
  // });
  // $('.form-range').each(function() {
  //   var $input = $(this);
  //   var $minLabel = $input.parent().find('.price-labels:first');

  //   $input.on('input', function() {
  //       var changedValue = $(this).val();
  //       $minLabel.text(changedValue);
  //   });
  // });


    // $.ajax({
    //     url: baseUrl + 'admin/general/tickets',
    //     method: 'GET',
    //     data: $(this).serialize(), // Serialize the form data
    //     processing: true,

    //     success: function(response) {
    //         if (response.status === 'success' && response.data) {
    //             // Clear existing data and add new data to DataTable
    //             dt_adv_filter_table.DataTable().clear().rows.add(response.data).draw();
    //         } else {
    //           dt_adv_filter_table.DataTable().clear().rows.add([]).draw();
    //         }
    //     },
    //     error: function(xhr, status, error) {
    //         console.error('Error:', error);
    //     }
    // });


  // $(document).on('click', '.delete-record', function () {
  //   var object_id = $(this).data('id');
  //   console.log(object_id);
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
  //         url: `${baseUrl}user/tickets/${object_id}`,
  //         success: function () {},
  //         error: function (error) {
  //           console.log(error);
  //         }
  //       });

  //       // success sweetalert
  //       Swal.fire({
  //         icon: 'success',
  //         title: 'Deleted!',
  //         text: 'The Ticket has been deleted!',
  //         customClass: {
  //           confirmButton: 'btn btn-success'
  //         }
  //       }).then(function () {
  //         window.location.reload(true);
  //       });
  //     } else if (result.dismiss === Swal.DismissReason.cancel) {
  //       Swal.fire({
  //         title: 'Cancelled',
  //         text: 'The Ticket is not deleted!',
  //         icon: 'error',
  //         customClass: {
  //           confirmButton: 'btn btn-success'
  //         }
  //       });
  //     }
  //   });
  // });

