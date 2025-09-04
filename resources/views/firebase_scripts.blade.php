<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase.js"></script>
<script>
    $(document).ready(function() {
        const firebaseConfig = {
            apiKey: "AIzaSyCsBKGdX9gP4edaitZw7G5uB79bg0kXOoY"
            , authDomain: "smart-hire-a34a7.firebaseapp.com"
            , projectId: "smart-hire-a34a7"
            , storageBucket: "smart-hire-a34a7.appspot.com"
            , messagingSenderId: "468288556246"
            , appId: "1:468288556246:web:bc72eb435898b855570d77"
            , measurementId: "G-WZXN6VTZ0P"
        };

        firebase.initializeApp(firebaseConfig);
        const messaging = firebase.messaging();
        startFCM();

      function startFCM() {
        messaging
            .requestPermission()
            .then(function() {
                return messaging.getToken();
            })
            .then(function(token) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: '/save-token', 
                    type: 'POST',
                    data: {
                        token: token,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'JSON',
                    success: function(response) {
                        console.log("Token saved successfully");
                    },
                    error: function(error) {
                        console.error("Error saving token:", error);
                    }
                });
            }).catch(function(error) {
                console.error("Error requesting permission:", error);
            });
    }

    messaging.onMessage(function(payload) {
       
        var role = '{{ auth()->user()->role }}';
        $.ajax({
            url: '/fetch-notifications',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log(response);
                var notifications = response.notifications;
                var notificationsCount = response.notifications_count;
                var notificationList = $('#header-notification-scroll');
                notificationList.empty();
                $.each(notifications, function(index, notification) {
                var url = role === 'admin' ? notification.admin_url  : notification.company_url; 
                var appUrl = '<?php echo env("APP_URL"); ?>';
                    var created_at = new Date(notification.created_at);
                    var now = new Date();
                    var diffMs = (now - created_at);
                    var diffSec = Math.round(diffMs / 1000); // seconds
                    var diffMin = Math.round(diffSec / 60); // minutes
                    var diffHours = Math.round(diffMin / 60); // hours
                    var diffDays = Math.round(diffHours / 24); // days

                    var timeAgo = '';
                    if (diffDays > 0) {
                        timeAgo = diffDays + ' days ago';
                    } else if (diffHours > 0) {
                        timeAgo = diffHours + ' hours ago';
                    } else if (diffMin > 0) {
                        timeAgo = diffMin + ' minutes ago';
                    } else {
                        timeAgo = diffSec + ' seconds ago';
                    }

                    var listItem = '<li class="dropdown-item">' +
                        '<div class="d-flex align-items-start">' +
                        '<div class="pe-2">' +
                        '<span class="avatar avatar-md bg-primary-transparent avatar-rounded"><i class="ti ti-gift fs-18"></i></span>' +
                        '</div>' +
                        '<div class="flex-grow-1 d-flex align-items-center justify-content-between">' +
                        '<div>' +
                '<p class="mb-0 fw-semibold" id="notification-title-' + notification.id + '">' + notification.title + '</p>' +
                        '<span class="text-muted fw-normal fs-12 header-notification-text">' + notification.body + '</span>' + '<br>' + '<span style="margin-left:12rem;" class="text-muted fw-normal fs-12 header-notification-text">' + timeAgo + '</span>' +
                        '</div>' +
                        '</div>' +
                        '</div>' +
                        '</li>';
                    notificationList.append(listItem);
                     $('#notification-title-' + notification.id).click(function() {
                window.open(appUrl + '/' + url, '_blank');
            });
                });
var count = parseInt($('#notification-icon-badge').text(), 10);
if (isNaN(count)) {
    count = 0;
}
$('#notification-icon-badge').text(count + 1).show();
            },
            error: function(error) {
                console.error("Error fetching notifications:", error);
            }
        });
    });
    });

</script>

<script>
$(document).ready(function() {

});

</script>


