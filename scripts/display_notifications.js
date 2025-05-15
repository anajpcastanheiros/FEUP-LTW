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

displayNotification('This is a sample notification!', 1);
