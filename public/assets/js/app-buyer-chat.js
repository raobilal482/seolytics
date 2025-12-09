

/**
 * App Chat
 */

'use strict';
// alert('helo');

document.addEventListener('DOMContentLoaded', function () {
  // Check if WebSocket connection is established


  (function () {


  //   if (localStorage.getItem('chatButtonClicked') === 'true') {
  //     alert('chatButtonClicked');
  // }
    const chatContactsBody = document.querySelector('.app-chat-contacts .sidebar-body'),
      chatContactListItems = [].slice.call(
        document.querySelectorAll('.chat-contact-list-item:not(.chat-contact-list-item-title)')
      ),
      appchathistory = document.querySelector('.app-chat-history'),
      chatHistoryBody = document.querySelector('.chat-history-body'),
      chatSidebarLeftBody = document.querySelector('.app-chat-sidebar-left .sidebar-body'),
      chatSidebarRightBody = document.querySelector('.app-chat-sidebar-right .sidebar-body'),
      chatUserStatus = [].slice.call(document.querySelectorAll(".form-check-input[name='chat-user-status']")),
      chatSidebarLeftUserAbout = $('.chat-sidebar-left-user-about'),
      formSendMessage = document.querySelector('.form-send-message'),
      messageInput = document.querySelector('.message-input'),
      searchInput = document.querySelector('.chat-search-input'),
      speechToText = $('.speech-to-text'), // ! jQuery dependency for speech to text
      userStatusObj = {
        active: 'avatar-online',
        offline: 'avatar-offline',
        away: 'avatar-away',
        busy: 'avatar-busy'
      };

    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });



    // Initialize PerfectScrollbar
    // ------------------------------

    // Chat contacts scrollbar
    if (chatContactsBody) {
      new PerfectScrollbar(chatContactsBody, {
        wheelPropagation: false,
        suppressScrollX: true
      });
    }

    // Chat history scrollbar
    if (chatHistoryBody) {
      new PerfectScrollbar(chatHistoryBody, {
        wheelPropagation: false,
        suppressScrollX: true
      });
    }

    // Sidebar left scrollbar
    if (chatSidebarLeftBody) {
      new PerfectScrollbar(chatSidebarLeftBody, {
        wheelPropagation: false,
        suppressScrollX: true
      });
    }

    // Sidebar right scrollbar
    if (chatSidebarRightBody) {
      new PerfectScrollbar(chatSidebarRightBody, {
        wheelPropagation: false,
        suppressScrollX: true
      });
    }

    // Scroll to bottom function
    function scrollToBottom() {
      chatHistoryBody.scrollTo(0, chatHistoryBody.scrollHeight);
    }
    scrollToBottom();

    // User About Maxlength Init
    if (chatSidebarLeftUserAbout.length) {
      chatSidebarLeftUserAbout.maxlength({
        alwaysShow: true,
        warningClass: 'label label-success bg-success text-white',
        limitReachedClass: 'label label-danger',
        separator: '/',
        validate: true,
        threshold: 120
      });
    }

    // Update user status
    chatUserStatus.forEach(el => {
      el.addEventListener('click', e => {
        let chatLeftSidebarUserAvatar = document.querySelector('.chat-sidebar-left-user .avatar'),
          value = e.currentTarget.value;
        //Update status in left sidebar user avatar
        chatLeftSidebarUserAvatar.removeAttribute('class');
        Helpers._addClass('avatar avatar-xl ' + userStatusObj[value] + '', chatLeftSidebarUserAvatar);
        //Update status in contacts sidebar user avatar
        let chatContactsUserAvatar = document.querySelector('.app-chat-contacts .avatar');
        chatContactsUserAvatar.removeAttribute('class');
        Helpers._addClass('flex-shrink-0 avatar ' + userStatusObj[value] + ' me-3', chatContactsUserAvatar);
      });
    });
    // window.Pusher = Pusher;
    // Echo = new Echo({
    //   // broadcaster: 'pusher',
    //   // key: "app-key",
    //   // cluster: 'mt1',
    //   // wsHost: '127.0.0.1',
    //   // wsPort: 6001,
    //   // wssPort: 443,
    //   // forceTLS: 'http',
    //   // enabledTransports: ['ws', 'wss'],

    //   broadcaster: 'pusher',
    //   key: "app-key",
    //   cluster: 'mt1',
    //   wsHost: '127.0.0.1',
    //   wsPort: 6001,
    //   disableStats: true,
    //   forceTLS: false // Critical if you want to use a non-secure WebSocket connection
    // });

    // Select chat or contact

  //   function setActiveChatContact(chatContactListItem) {
  //     // Remove active class from all chat contact list items
  //     chatContactListItems.forEach(item => {
  //         item.classList.remove('active');
  //     });
  //     // Add active class to the clicked chat contact list item
  //     chatContactListItem.classList.add('active');
  // }

  function fetchChatMessages(dataId, sender_id, chathistory) {
      $.ajax({
          type: 'GET',
          url: baseUrl + 'user/chats/messages',
          data: { dataId: dataId }, // Pass dataId as a parameter
          success: function (response) {
              $('#chat-history-body').empty();
              $('.app-chat-history').show();

              response.data.forEach(messagedata => {
                  if (messagedata.id == chathistory) {
                    messagedata.messages.forEach(message => {
                      if(message.attachments.length > 0){
                        var filePath = message.attachments[0].file_path;
                        var fileName = filePath.split('/').pop();
                        var download = '<a class="unstyled text-success" href="' + baseUrl + filePath + '" download>' +
                        'Download ' + fileName +
                        '</a>';
                      }else{
                       download = '';
                      }
                      let renderMsg = document.createElement('div');
                      renderMsg.className = 'list-unstyled chat-history mb-0';

                    if (message.sender_id == sender_id ) {
                      renderMsg.innerHTML += '<li class="chat-message chat-message-right">' +
                        '<div class="d-flex overflow-hidden">' +
                        '<div class="chat-message-wrapper flex-grow-1">' +
                        '<div class="chat-message-text">' +
                        '<p class="mb-0">' + message.message + '</p>' +
                        download +
                        '</div>' +
                        '<div class="text-end text-muted mt-1">' +
                        '<i class="bx bx-check-double text-success"></i>' +
                        '<small>10:06 AM</small>' +
                        '</div>' +
                        '</div>' +
                        '<div class="user-avatar flex-shrink-0 ms-3">' +
                        '</div>' +
                        '</div>' +
                        '</li>';
                    }
                    if (message.sender_id == dataId) {
                      renderMsg.innerHTML +=
                        '<li class="chat-message">' +
                        '</div>' +
                        '<div class="chat-message-wrapper">' +
                        '<div class="chat-message-text mt-2">' +
                        '<p class="mb-0">' + message.message + '</p>' +
                        download +
                        '</div>' +
                        '<div class="text-muted mt-1">' +
                        '<small>10:05 AM</small>' +
                        '</div>' +
                        '</div>' +
                        '</div>' +
                        '</li>';
                    }

                      document.querySelector('.chat-history-body').append(renderMsg);
                      messageInput.value = '';
                      scrollToBottom();
                    });
                  }
              });
          },
          error: function(xhr, status, error) {
              console.error('Error fetching chat messages:', error);
          }
      });
  }

  // chatContactListItems.forEach(chatContactListItem => {
  //     chatContactListItem.addEventListener('click', e => {
  //         // Set active class for clicked chat contact
  //         setActiveChatContact(chatContactListItem);

  //         // Show chat history and set receiver details
  //         var sender_id = $('#sender_id').val();
  //         var dataId = $(e.currentTarget).data('id');
  //         var receivername = $(e.currentTarget).data('name');
  //         var receiverrole = $(e.currentTarget).data('role');
  //         var chathistory = $(e.currentTarget).data('chat_history');

  //         $('#receiver_id').val(dataId);
  //         $('#receiver_name').html(receivername);
  //         $('#receiver_role').html(receiverrole);
  //         $('#chat_history').html(chathistory);

  //         // Fetch chat messages
  //         fetchChatMessages(dataId, sender_id, chathistory);
  //     });
  // });

    chatContactListItems.forEach(chatContactListItem => {
      // Bind click event to each chat contact list item
      appchathistory
      chatContactListItem.addEventListener('click', e => {
        // alert('helo');

        $(appchathistory).addClass('active');
        $(appchathistory).siblings().removeClass('active');
        $(appchathistory).removeClass('d-none');
        // $(this).siblings().addClass('d-none');
        var sender_id = $('#sender_id').val();
        $('.chat-history-body').empty();
        $('.app-chat-history').show();
        var dataId = $(e.currentTarget).data('id');
        var receivername = $(e.currentTarget).data('name');
        var receiverrole = $(e.currentTarget).data('role');
        var chathistory = $(e.currentTarget).data('chat_history');
        $('#receiver_id').val(dataId);
        $('#receiver_name').html(receivername);
        $('#receiver_role').html(receiverrole);
        $('#chat_history').html(chathistory);
        fetchChatMessages(dataId, sender_id, chathistory);
        // $.ajax({
        //   type: 'GET',
        //   url: baseUrl + 'user/chats/messages',
        //   data: dataId,
        //   success: function (response) {

        //     $('#chat-history-body').empty();
        //     $('.app-chat-history').show();

        //     response.data.forEach(messagedata => {
        //       console.log(messagedata);
        //       if(messagedata.id == chathistory){
        //       messagedata.messages.forEach(message => {
        //         if(message.attachments.length > 0){
        //           var filePath = message.attachments[0].file_path;
        //           var fileName = filePath.split('/').pop();
        //           var download = '<a class="unstyled text-success" href="' + baseUrl + filePath + '" download>' +
        //           'Download ' + fileName +
        //           '</a>';
        //         }else{
        //          download = '';
        //         }
        //         let renderMsg = document.createElement('div');
        //         renderMsg.className = 'list-unstyled chat-history mb-0';

        //       if (message.sender_id == sender_id ) {
        //         renderMsg.innerHTML += '<li class="chat-message chat-message-right">' +
        //           '<div class="d-flex overflow-hidden">' +
        //           '<div class="chat-message-wrapper flex-grow-1">' +
        //           '<div class="chat-message-text">' +
        //           '<p class="mb-0">' + message.message + '</p>' +
        //           download +
        //           '</div>' +
        //           '<div class="text-end text-muted mt-1">' +
        //           '<i class="bx bx-check-double text-success"></i>' +
        //           '<small>10:06 AM</small>' +
        //           '</div>' +
        //           '</div>' +
        //           '<div class="user-avatar flex-shrink-0 ms-3">' +
        //           '</div>' +
        //           '</div>' +
        //           '</li>';
        //       }
        //       if (message.sender_id == dataId) {
        //         renderMsg.innerHTML +=
        //           '<li class="chat-message">' +
        //           '</div>' +
        //           '<div class="chat-message-wrapper">' +
        //           '<div class="chat-message-text mt-2">' +
        //           '<p class="mb-0">' + message.message + '</p>' +
        //           download +
        //           '</div>' +
        //           '<div class="text-muted mt-1">' +
        //           '<small>10:05 AM</small>' +
        //           '</div>' +
        //           '</div>' +
        //           '</div>' +
        //           '</li>';
        //       }

        //         document.querySelector('.chat-history-body').append(renderMsg);
        //         messageInput.value = '';
        //         scrollToBottom();
        //       });
        //     }
        //     });
        //     }
        // });
        // Remove active class from chat contact list item
        chatContactListItems.forEach(chatContactListItem => {
          chatContactListItem.classList.remove('active');
        });
        // Add active class to current chat contact list item
        e.currentTarget.classList.add('active');
      });
    });

    // Filter Chats
    if (searchInput) {
      searchInput.addEventListener('keyup', e => {
        let searchValue = e.currentTarget.value.toLowerCase(),
          searchChatListItemsCount = 0,
          searchContactListItemsCount = 0,
          chatListItem0 = document.querySelector('.chat-list-item-0'),
          contactListItem0 = document.querySelector('.contact-list-item-0'),
          searchChatListItems = [].slice.call(
            document.querySelectorAll('#chat-list li:not(.chat-contact-list-item-title)')
          ),
          searchContactListItems = [].slice.call(
            document.querySelectorAll('#contact-list li:not(.chat-contact-list-item-title)')
          );

        // Search in chats
        searchChatContacts(searchChatListItems, searchChatListItemsCount, searchValue, chatListItem0);
        // Search in contacts
        searchChatContacts(searchContactListItems, searchContactListItemsCount, searchValue, contactListItem0);
      });
    }

    // Search chat and contacts function
    function searchChatContacts(searchListItems, searchListItemsCount, searchValue, listItem0) {
      searchListItems.forEach(searchListItem => {
        let searchListItemText = searchListItem.textContent.toLowerCase();
        if (searchValue) {
          if (-1 < searchListItemText.indexOf(searchValue)) {
            searchListItem.classList.add('d-flex');
            searchListItem.classList.remove('d-none');
            searchListItemsCount++;
          } else {
            searchListItem.classList.add('d-none');
          }
        } else {
          searchListItem.classList.add('d-flex');
          searchListItem.classList.remove('d-none');
          searchListItemsCount++;
        }
      });
      // Display no search fount if searchListItemsCount == 0
      if (searchListItemsCount == 0) {
        listItem0.classList.remove('d-none');
      } else {
        listItem0.classList.add('d-none');
      }
    }
    var sender_id = $('#sender_id').val();
    var dataId = $('#receiver_id').val();
    var chat_id = $('#chat_history').val();
    // Send Message
    formSendMessage.addEventListener('submit', e => {
      e.preventDefault();
       sender_id = $('#sender_id').val();
      var receiver_id = $('#receiver_id').val();
       chat_id = $('#chat_history').val();
       dataId = receiver_id;
       var formData = new FormData(formSendMessage);
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        data:formData,
        url: baseUrl + 'user/chats/messages',
        processData: false, // important for FormData
        contentType: false,
        success: function (response) {
          console.log(response);
          scrollToBottom();

        }
      });

    });
    window.Echo.private('newmessage').stopListening('.MessageEvent');
    window.Echo.private('newmessage')
    .listen('.MessageEvent', (e) => {

      let renderMsg = document.createElement('li');
      renderMsg.className = 'list-unstyled chat-history mb-0';

      if (e.message.sender_id == sender_id && e.message.receiver_id == $('#receiver_id').val())  {
        if(e.message.attachments.length > 0){
          var filePath = message.attachments[0].file_path;
          var fileName = filePath.split('/').pop();
          var downloadUrl = baseUrl + 'download-file/' + message.attachments[0].id;
          var download = '<a class="unstyled text-success" href="' + downloadUrl + '" download>' +
              'Download ' + fileName +
              '</a>';
      }
        else{
         download = '';
        }
        renderMsg.innerHTML += '<li class="chat-message chat-message-right">' +
          '<div class="d-flex overflow-hidden">' +
          '<div class="chat-message-wrapper flex-grow-1">' +
          '<div class="chat-message-text">' +
          '<p class="mb-0">' + e.message.message + '</p>' +
            download +
          '</div>' +
          '<div class="text-end text-muted mt-1">' +
          '<i class="bx bx-check-double text-success"></i>' +
          '<small>' + formatTime(e.message.created_at) + '</small>' +
          '</div>' +
          '</div>' +
          '<div class="user-avatar flex-shrink-0 ms-3">' +
          '</div>' +
          '</div>' +
          '</li>';
      }  if (e.message.sender_id == $('#receiver_id').val() && e.message.receiver_id == sender_id)  {
        renderMsg.innerHTML +=
          '<li class="chat-message">' +
          '</div>' +
          '<div class="chat-message-wrapper">' +
          '<div class="chat-message-text mt-2">' +
          '<p class="mb-0">' + e.message.message + '</p>' +
          '</div>' +
          '<div class="text-muted mt-1">' +
          '<small>' + formatTime(e.message.created_at) + '</small>' +
          '</div>' +
          '</div>' +
          '</div>' +
          '</li>';
      }

      document.querySelector('.chat-history-body').append(renderMsg);

      messageInput.value = '';
      scrollToBottom();

    });





//  // Send Message
//  formSendMessage.addEventListener('submit', e => {
//   e.preventDefault();
//    sender_id = $('#sender_id').val();
//   var receiver_id = $('#receiver_id').val();
//    chat_id = $('#chat_history').val();
//    dataId = receiver_id;
//    var formData = new FormData(formSendMessage);
//   $.ajax({
//     headers: {
//       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//     },
//     type: 'POST',
//     data:formData,
//     url: baseUrl + 'user/chats/messages',
//     processData: false, // important for FormData
//     contentType: false,
//     success: function (response) {
//       console.log(response);
//       scrollToBottom();

//     }
//   });

// });
// window.Echo.private('newmessage').stopListening('.MessageEvent');
// window.Echo.private('newmessage')
//     .listen('.MessageEvent', (e) => {
//         let renderMsg = document.createElement('li');
//         renderMsg.className = 'list-unstyled chat-history mb-0';

//         // Check if message has a file attachment
//         let hasFile = e.message.attachments.length > 0;

//         // Check if the message is from the current sender to the current receiver
//         let isOutgoing = e.message.sender_id == sender_id && e.message.receiver_id == $('#receiver_id').val();

//         // Check if the message is from the current receiver to the current sender
//         let isIncoming = e.message.sender_id == $('#receiver_id').val() && e.message.receiver_id == sender_id;

//         // Construct the message HTML
//         renderMsg.innerHTML = `
//             <li class="chat-message ${isOutgoing ? 'chat-message-right' : ''}">
//                 <div class="d-flex overflow-hidden">
//                     <div class="chat-message-wrapper flex-grow-1">
//                         <div class="chat-message-text">
//                             <p class="mb-0">${e.message.message}</p>
//                             ${hasFile ? renderFileAttachment(e.message.attachments[0]) : ''}
//                         </div>
//                         <div class="text-${isOutgoing ? 'end' : 'start'} text-muted mt-1">
//                             <i class="bx bx-check-double text-success"></i>
//                             <small>${formatTime(e.message.created_at)}</small>
//                         </div>
//                     </div>
//                     <div class="user-avatar flex-shrink-0 ms-3">
//                         ${hasFile ? renderFileThumbnail(e.message.attachments[0]) : ''}
//                     </div>
//                 </div>
//             </li>`;

//         // Append the message to the chat history
//         document.querySelector('.chat-history-body').append(renderMsg);

//         // Scroll to the bottom of the chat history
//         scrollToBottom();
//     });









    // on click of chatHistoryHeaderMenu, Remove data-overlay attribute from chatSidebarLeftClose to resolve overlay overlapping issue for two sidebar
    let chatHistoryHeaderMenu = document.querySelector(".chat-history-header [data-target='#app-chat-contacts']"),
      chatSidebarLeftClose = document.querySelector('.app-chat-sidebar-left .close-sidebar');
    chatHistoryHeaderMenu.addEventListener('click', e => {
      chatSidebarLeftClose.removeAttribute('data-overlay');
    });
    // }

    // Speech To Text
    if (speechToText.length) {
      var SpeechRecognition = SpeechRecognition || webkitSpeechRecognition;
      if (SpeechRecognition !== undefined && SpeechRecognition !== null) {
        var recognition = new SpeechRecognition(),
          listening = false;
        speechToText.on('click', function () {
          const $this = $(this);
          recognition.onspeechstart = function () {
            listening = true;
          };
          if (listening === false) {
            recognition.start();
          }
          recognition.onerror = function (event) {
            listening = false;
          };
          recognition.onresult = function (event) {
            $this.closest('.form-send-message').find('.message-input').val(event.results[0][0].transcript);
          };
          recognition.onspeechend = function (event) {
            listening = false;
            recognition.stop();
          };
        });
      }
    }
  })();
  function formatTime(timestamp) {
    const date = new Date(timestamp);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  }
});

