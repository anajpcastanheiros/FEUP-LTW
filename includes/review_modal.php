<link rel="stylesheet" href="../../styles/modal.css">

<div id="review-modal-overlay" class="modal-overlay" style="display:none;">
  <div id="review-modal" class="modal-content">
    <span class="close" onclick="closeReviewModal()">&times;</span>
    <h2>Leave a Review</h2>
    <form id="review-form">
      <input type="hidden" name="notification_id" id="review-notification-id">
      <input type="hidden" name="order_id" id="review-order-id">
      <div class="star-rating">
        <input type="radio" id="star5" name="rating" value="5" required /><label for="star5" title="5 stars">&#9733;</label>
        <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="4 stars">&#9733;</label>
        <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="3 stars">&#9733;</label>
        <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="2 stars">&#9733;</label>
        <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="1 star">&#9733;</label>
      </div>
      <textarea name="review" id="review-text" rows="4" placeholder="Write your review here..." required></textarea>
      <br>
      <button type="submit">Submit Review</button>
    </form>
  </div>
</div>