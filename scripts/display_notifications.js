// Function to display a notification
function displayNotification(message, notificationId) {
    const container = document.getElementById('notifications-container');
    const notification = document.createElement('div');
    notification.classList.add('notification');
    notification.setAttribute('data-id', notificationId);
    
    // Create the content for the notification
    notification.innerHTML = `
        <p>${message}</p>
        <button class="read-btn" onclick="markAsRead(${notificationId})">Mark as Read</button>
    `;
    
    // Append notification to the container
    container.appendChild(notification);
}

// Function to mark a notification as read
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

// Example usage: Adding a notification
displayNotification('This is a sample notification!', 1); // Notification ID is passed for identification
