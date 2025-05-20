function displayNotification(message, notificationId) {
    const container = document.getElementById('notifications-container');
    const notification = document.createElement('div');
    notification.classList.add('notification');
    notification.setAttribute('data-id', notificationId);
    
    notification.innerHTML = `
        <p>${message}</p>
        <button class="read-btn" onclick="markAsRead(${notificationId})">Mark as Read</button>
    `;
    
    container.appendChild(notification);
}

function markAsRead(notificationId) {
    const notification = document.querySelector(`[data-id="${notificationId}"]`);
    if (notification) {
        notification.classList.add('read');
        const btn = notification.querySelector('.read-btn');
        if (btn) btn.style.display = 'none';
    }
    fetch('mark-notification-read.php?id=' + notificationId)
        .then(response => response.json());
}


let currentReviewBtn = null;

function leaveReview(notificationId, orderId, btn) {
    document.getElementById('review-notification-id').value = notificationId;
    document.getElementById('review-order-id').value = orderId; // set the order id here!
    document.getElementById('review-modal-overlay').style.display = 'grid';
    currentReviewBtn = btn;
}

function closeReviewModal() {
    document.getElementById('review-modal-overlay').style.display = 'none';
}

// Optional: Handle form submission (AJAX or normal POST)
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('review-form');
    if (form) {
        form.onsubmit = function(e) {
            e.preventDefault();
            // Example: send review via AJAX
            const notificationId = document.getElementById('review-notification-id').value;
            const reviewText = document.getElementById('review-text').value;
            const rating = document.querySelector('input[name="rating"]:checked').value;
            const orderId = document.getElementById('review-order-id').value;
            fetch('../chat/submit_review.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `notification_id=${encodeURIComponent(notificationId)}&order_id=${encodeURIComponent(orderId)}&review=${encodeURIComponent(reviewText)}&rating=${encodeURIComponent(rating)}`
            })
            .then(response => response.json())
            .then(data => {
                alert('Review submitted!');
                closeReviewModal();
                if (currentReviewBtn) currentReviewBtn.style.display = 'none';
                currentReviewBtn = null;
            });
        };
    }
});

//displayNotification('This is a sample notification!', 1);
