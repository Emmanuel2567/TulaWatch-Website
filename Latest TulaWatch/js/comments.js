

const commentsSection = document.getElementById('commentsSection');
const commentsList = document.getElementById('commentsList');
const commentText = document.getElementById('commentText');

// Sample comments data (replace with actual data from your backend)
const commentsData = [
    { id: 1, text: 'This is a great website!', replies: [] },
    { id: 2, text: 'I love the content. Keep it up!', replies: [] },
];

// Function to display comments
function displayComments() {
    commentsList.innerHTML = ''; // Clear existing comments
    commentsData.forEach(comment => {
        const commentElement = createCommentElement(comment);
        commentsList.appendChild(commentElement);
    });
}

// Function to create a comment element
function createCommentElement(comment) {
    const commentElement = document.createElement('div');
    commentElement.classList.add('comment');
    commentElement.innerHTML = `<p>${comment.text}</p>`;
    
    // Add reply button
    const replyButton = document.createElement('button');
    replyButton.textContent = 'Reply';
    replyButton.onclick = () => showReplyForm(comment.id);
    commentElement.appendChild(replyButton);

    // Display replies
    comment.replies.forEach(reply => {
        const replyElement = createReplyElement(reply);
        commentElement.appendChild(replyElement);
    });

    return commentElement;
}

// Function to show the reply form
function showReplyForm(commentId) {
    const replyForm = document.createElement('div');
    replyForm.innerHTML = `
        <textarea id="replyText" placeholder="Write your reply..."></textarea>
        <button onclick="postReply(${commentId})">Post Reply</button>
    `;
    const commentElement = document.querySelector(`.comment[data-comment-id="${commentId}"]`);
    commentElement.appendChild(replyForm);
}

// Function to post a comment
function postComment() {
    const newComment = {
        id: commentsData.length + 1,
        text: commentText.value,
        replies: [],
    };
    commentsData.push(newComment);
    displayComments();
    commentText.value = ''; // Clear the textarea
}

// Function to post a reply
function postReply(commentId) {
    const replyText = document.getElementById('replyText').value;
    const comment = commentsData.find(comment => comment.id === commentId);
    const newReply = {
        text: replyText,
    };
    comment.replies.push(newReply);
    displayComments();
}
// Display initial comments
displayComments();
