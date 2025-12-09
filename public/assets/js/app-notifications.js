



document.addEventListener('DOMContentLoaded', function () {
  var admin = 'admin';
  var user = 'user';
  var adminRole = 'admin';
  var buyerRole = 'Buyer';
  var sellerRole = 'Seller';
  var messageUrlBuyer = baseUrl + 'user/buyer/chats/chat-management/';
  var messageUrlSeller = baseUrl + 'user/seller/chats';
  var orderUrlSeller = baseUrl + 'user/seller/orders/';
  var orderUrlBuyer = baseUrl + 'user/buyer/orders/';
  var siteUrlBuyer = baseUrl + 'user/buyer/sites';
  var ticketUrlBuyer = baseUrl + 'user/buyer/tickets';
  var ticketUrlSeller = baseUrl + 'user/seller/tickets';
  var disputeUrlBuyer = baseUrl + 'user/buyer/disputes/';
  var disputeUrlSeller = baseUrl + 'user/seller/disputes/';
  var fundUrlBuyer = baseUrl + 'user/buyer/funds';
  var fundUrlSeller = baseUrl + 'user/seller/funds';
  var reviewUrlBuyer = baseUrl + 'user/buyer/reviews';
  var reviewUrlSeller = baseUrl + 'user/seller/reviews';
  var ticketUrladmin = baseUrl + 'admin/general/tickets/';
  var disputeUrladmin = baseUrl + 'admin/general/disputes/';
  var orderUrladmin = baseUrl + 'admin/general/orders/';
  var switchUserAccount = baseUrl + 'admin/manage/users/'
  var notificationCount = document.querySelector('#notification-count');
  var nc = 0;
  notificationCount.innerText = nc
  window.Pusher = Pusher;

  Echo = new Echo({
    broadcaster: 'pusher',
    key: app_key,
    wsHost: host,
    wsPort: port,
    wssPort: port,
    forceTLS: true,
    encrypted: true,
    disableStats: false,
    enabledTransports: ['ws','wss'],
    cluster: "mt1",
    logToConsole: true

  });

  window.Echo.private('testingnotification')
  .listen('.TestingEvent', (e) => {
    console.log('testing_event');
    alert('helo');
  });

  var login_in_user_role = $('#user-role').data('current_role');
  var login_in_id = $('#user-id').data('id');


  $(".list-group").on("click", ".list-group-item", function () {
    notificationCount.innerText = 0;
    nc = 0;
    var currentRole = $(this).data('current_role');
    var notification_of = $(this).data('notification_of');
    var notification_of_id = $(this).data('notification_of_id');
    var notification_id = $(this).data('notification_id');
    var created_for_id = $(this).data('created_for_id');
    var created_by_id = $(this).data('created_by_id');

    if (currentRole == buyerRole && notification_of == 'order_place') {
      window.location.href = orderUrlBuyer + notification_of_id;
    } else if (currentRole === sellerRole && notification_of == 'order_place') {
      window.location.href = orderUrlSeller + notification_of_id;
    } else if (currentRole == adminRole && notification_of == 'order_place') {
      window.location.href = orderUrladmin + notification_of_id;
    }
    if (currentRole == buyerRole && notification_of == 'message') {
      window.location.href = messageUrlBuyer + created_by_id + '/' + created_for_id;
    } else if (currentRole === sellerRole && notification_of == 'message') {
      window.location.href = messageUrlSeller;
    }

    if (currentRole == buyerRole && notification_of == 'ticket_created') {
      window.location.href = ticketUrlBuyer + notification_of_id;
    } else if (currentRole === sellerRole && notification_of == 'ticket_created') {
      window.location.href = ticketUrlSeller + notification_of_id;
    } else if (currentRole == adminRole && notification_of == 'ticket_created') {
      window.location.href = ticketUrladmin + notification_of_id;
    }

    if (currentRole == buyerRole && notification_of == 'dispute_created') {
      window.location.href = ticketUrlBuyer + notification_of_id;
    } else if (currentRole === sellerRole && notification_of == 'dispute_created') {
      window.location.href = ticketUrlSeller + notification_of_id;
    } else if (currentRole == adminRole && notification_of == 'dispute_created') {
      window.location.href = disputeUrladmin + notification_of_id;
    }


    if (currentRole == buyerRole && notification_of == 'buyer_account_switch_request' || notification_of == 'seller_account_switch_request') {
      window.location.href = switchUserAccount + notification_of_id;
    } else if (currentRole === sellerRole && notification_of == 'buyer_account_switch_request' || notification_of == 'seller_account_switch_request') {
      window.location.href = switchUserAccount + notification_of_id;
    } else if (currentRole == adminRole && notification_of == 'buyer_account_switch_request' || notification_of == 'seller_account_switch_request') {
      window.location.href = switchUserAccount + notification_of_id;

    }


    if (currentRole == buyerRole || currentRole == sellerRole) {
      markNotificationsAsRead(user,notification_id);
    }
    else if (currentRole == adminRole) {
      if(currentRole == adminRole && notification_of == 'buyer_account_switch_request' || notification_of == 'seller_account_switch_request'){
        fetchNotifications(admin);

      }else {
        markNotificationsAsRead(admin,notification_id);
        fetchNotifications(admin);
      }
    }
  });


  if (login_in_user_role == adminRole) {
    fetchNotifications(admin);

    window.Echo.private('adminorderplacenotification.' + login_in_id)
      .listen('.AdminOrderPlaceEvent', (e) => {
        console.log('admin_order_place')
        fetchNotifications(admin);
      });

    window.Echo.private('adminorderstatuschangenotification.' + login_in_id)
      .listen('.AdminOrderStatusChangeEvent', (e) => {
        console.log('admin_order_status_change')
        fetchNotifications(admin);
      });

    window.Echo.private('admindisputecreatenotification.' + login_in_id)
      .listen('.AdminDisputeCreateEvent', (e) => {
        console.log('admin_dispute_create')
        fetchNotifications(admin);
      });
    window.Echo.private('adminticketcreatenotification.' + login_in_id)
      .listen('.AdminTicketCreateEvent', (e) => {
        console.log('admin_ticket_create')
        fetchNotifications(admin);
      });

      // window.Echo.private('admindisputecreatenotification.' + login_in_id)
      // .listen('.AdminDisputeCreateEvent', (e) => {
      //   console.log('admin_dispute_create')
      //   fetchNotifications(admin);
      // });

  } else if (login_in_user_role == buyerRole) {
    fetchNotifications(user);
    window.Echo.private('buyerorderstatuschangenotification.' + login_in_id)
      .listen('.BuyerOrderStatusChangeEvent', (e) => {
        console.log('buyer_order_status_change')
        fetchNotifications(user);
      });
    window.Echo.private('buyerticketcreatenotification.' + login_in_id)
      .listen('.BuyerTicketCreateEvent', (e) => {
        console.log('buyer_ticket_create')
        fetchNotifications(user);
      });
    window.Echo.private('buyerdisputecreatenotification.' + login_in_id)
      .listen('.BuyerDisputeCreateEvent', (e) => {
        console.log('buyer_dispute_create')
        fetchNotifications(user);
      });
  }
  else if (login_in_user_role == sellerRole) {
    fetchNotifications(user);
    window.Echo.private('sellerorderplacenotification.' + login_in_id)
      .listen('.SellerOrderPlaceEvent', (e) => {
        console.log('seller')
        fetchNotifications(user);
      });
    window.Echo.private('sellerorderstatuschangenotification.' + login_in_id)
      .listen('.SellerOrderStatusChangeEvent', (e) => {
        console.log('seller_order_status_change')
        fetchNotifications(user);
      });
    window.Echo.private('sellerticketcreatenotification.' + login_in_id)
      .listen('.SellerTicketCreateEvent', (e) => {
        console.log('seller_ticket_create')
        fetchNotifications(user);
      });
    window.Echo.private('sellerdisputecreatenotification.' + login_in_id)
      .listen('.SellerDisputeCreateEvent', (e) => {
        console.log('seller_dispute_create')
        fetchNotifications(user);
      });
  }
  if (login_in_user_role == buyerRole || login_in_user_role == sellerRole) {
    window.Echo.private('pushmessagenotification')
      .listen('.MessagePushEvent', (e) => {
        console.log(e)
        fetchNotifications(user);
      });
  }
  //  window.Echo.private('pushmessagenotification').stopListening('.MessagePushEvent');

  function markNotificationsAsRead(userOradmin,notification_is_read_id) {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: 'PUT',
      url: baseUrl + userOradmin + '/notification/' + notification_is_read_id,
      success: function (response) {
        notificationCount.innerText = 0;
      }
    });
  }

  function fetchNotifications(userOradmin) {

    console.log(userOradmin)
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: 'GET',
      url: baseUrl + userOradmin + '/notification',
      success: function (response) {
        renderNotifications(response.data);
      }
    });
  };

  function renderNotifications(notifications) {
    notificationCount.innerText = 0;
    nc = 0;
    $('.list-group').empty();
    notifications.forEach(notification => {
      nc++;
      if(nc>99){
        notificationCount.innerText = 99+'+';
      }else{
        notificationCount.innerText = nc;
      }

      const notificationItem = `
          <li class="list-group-item list-group-item-action dropdown-notifications-item"
              data-current_role="${notification.created_for.current_role}"
              data-notification_of="${notification.reference_type}"
              data-notification_of_id="${notification.reference_id}"
              data-notification_id="${notification.id}"
              data-created_for_id="${notification.created_for.id}"
              data-created_by_id="${notification.created_by.id}"
              >
              <div class="d-flex">
                  <div class="flex-shrink-0 me-3">
                      <div class="avatar">
                          <img src="https://source.unsplash.com/random" alt class="w-px-45 h-px-45 rounded-circle">
                      </div>
                  </div>
                  <div class="flex-grow-1">
                      <h6 class="mb-1">${notification.content}</h6>
                      <p class="mb-0">From ${notification.created_by.first_name} ${notification.created_by.last_name}</p>
                      <small class="text-muted">${formatTime(notification.created_at)}</small>
                  </div>
                  <div class="flex-shrink-0 dropdown-notifications-actions">
                      <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                      <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="bx bx-x"></span></a>
                  </div>
              </div>
          </li>`;
      $('.list-group').append(notificationItem);
    });
  }

  function formatTime(timestamp) {
    const date = new Date(timestamp);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  }


  // Switch between buyer and seller
  const switchInput = document.querySelector('#switchForm input[type="checkbox"]');
  const switchForm = document.getElementById('switchForm');
// console.log(switchInput)
if(switchInput!=null){
  switchInput.addEventListener('change', function() {
      if (this.checked) {
          switchForm.submit();
      }
  });

}


  //   function getNotifications() {
  //     $.ajax({
  //         headers: {
  //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //         },
  //         type: 'GET',
  //         url: `${baseUrl}user/notification`,
  //         success: function (response) {
  //             notificationCount.innerText = 0;
  //             $('.list-group').empty();
  //             response.data.forEach(notification => {
  //                 notificationCount.innerText++;
  //                 const notificationUrl = notification.created_for.current_role === 'Buyer' ?
  //                     `${baseUrl}user/buyer/chats` :
  //                     `${baseUrl}user/seller/chats`;
  //                 const notificationItem = `
  //                     <li class="list-group-item list-group-item-action dropdown-notifications-item" data-id="${notification.id}">
  //                         <div class="d-flex">
  //                             <div class="flex-shrink-0 me-3">
  //                                 <div class="avatar">
  //                                     <img src="https://source.unsplash.com/random" alt class="w-px-45 h-px-45 rounded-circle">
  //                                 </div>
  //                             </div>
  //                             <div class="flex-grow-1">
  //                                 <h6 class="mb-1">${notification.content}</h6>
  //                                 <p class="mb-0">Sent by ${notification.created_by.first_name} ${notification.created_by.last_name}</p>
  //                                 <small class="text-muted">${formatTime(notification.created_at)}</small>
  //                             </div>
  //                             <div class="flex-shrink-0 dropdown-notifications-actions">
  //                                 <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
  //                                 <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="bx bx-x"></span></a>
  //                             </div>
  //                         </div>
  //                         <small><a class="btn btn-sm btn-primary" href="${notificationUrl}">View</a></small>
  //                     </li>`;
  //                 $('.list-group').append(notificationItem);
  //             });
  //         }
  //     });
  // }


  // window.Echo.private('buyerorderplacenotification')
  // .listen('.BuyerOrderPlaceEvent', (e) => {


  //   const notification = `
  //   <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
  //       <div class="d-flex">
  //           <div class="flex-shrink-0 me-3">
  //               <div class="avatar">
  //               <img src="https://source.unsplash.com/random" alt class="w-px-45 h-px-45 rounded-circle">
  //               </div>
  //           </div>
  //           <div class="flex-grow-1">
  //               <h6 class="mb-1">${e.message.content}</h6>
  //               <p class="mb-0">Sent by ${e.message.created_by.first_name} ${e.message.created_by.last_name}</p>
  //               <small class="text-muted">${formatTime(e.message.created_at)}</small>
  //           </div>
  //           <div class="flex-shrink-0 dropdown-notifications-actions">
  //               <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
  //               <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="bx bx-x"></span></a>
  //           </div>
  //       </div>
  //   </li>
  //   `;
  //   document.querySelector('.list-group').insertAdjacentHTML('beforebegin', notification);
  // });





});
