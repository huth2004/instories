var user_id = $("#user_id").val();

function addFriend(friend_id, token) {
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/friend/addFriend',
        data: { friend_id: friend_id, token: token },
        success: function(response) {
            // Xử lý phản hồi từ server
            console.log('Friend request sent successfully.');
        },
        error: function(xhr, status, error) {
            // Xử lý lỗi
            console.error('Failed to send friend request:', error);
        }
    });
}

function removeFriend(friend_id, token) {
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/friend/removeFriend',
        data: { friend_id: friend_id, token: token },
        success: function(response) {
            // Xử lý phản hồi từ server
            console.log('Friend removed successfully.');
        },
        error: function(xhr, status, error) {
            // Xử lý lỗi
            console.error('Failed to remove friend:', error);
        }
    });
}

function acceptFriend(friend_id, token) {
    $.ajax({
        type: 'POST',
        url: window.location.origin + '/friend/acceptFriend',
        data: { friend_id: friend_id, token: token },
        success: function(response) {
            // Xử lý phản hồi từ server
            console.log('Friend request accepted successfully.');
        },
        error: function(xhr, status, error) {
            // Xử lý lỗi
            console.error('Failed to accept friend request:', error);
        }
    });
}