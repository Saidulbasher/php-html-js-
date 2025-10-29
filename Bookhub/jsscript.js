// API base URL
const API_BASE = window.location.origin;

// Complete book data with 20 books
const booksData = {
    'top10': [
        { id: 1, title: 'The Thursday Murder Club', author: 'Richard Osman', year: 2020, category: 'crime', rank: 1 },
        { id: 2, title: 'Where the Crawdads Sing', author: 'Delia Owens', year: 2020, category: 'fiction', rank: 2 },
        { id: 3, title: 'Atomic Habits', author: 'James Clear', year: 2021, category: 'non-fiction', rank: 3 },
        { id: 4, title: 'It Ends With Us', author: 'Colleen Hoover', year: 2022, category: 'romance', rank: 4 },
        { id: 5, title: 'The Midnight Library', author: 'Matt Haig', year: 2021, category: 'fiction', rank: 5 },
        { id: 6, title: 'The Seven Husbands of Evelyn Hugo', author: 'Taylor Jenkins Reid', year: 2021, category: 'fiction', rank: 6 },
        { id: 7, title: 'The Silent Patient', author: 'Alex Michaelides', year: 2020, category: 'thriller', rank: 7 },
        { id: 8, title: 'Educated', author: 'Tara Westover', year: 2020, category: 'memoir', rank: 8 },
        { id: 9, title: 'Normal People', author: 'Sally Rooney', year: 2020, category: 'fiction', rank: 9 },
        { id: 10, title: 'The Vanishing Half', author: 'Brit Bennett', year: 2021, category: 'fiction', rank: 10 }
    ],
    'online': [
        { id: 11, title: 'Project Hail Mary', author: 'Andy Weir', year: 2021, category: 'sci-fi' },
        { id: 12, title: 'The Four Winds', author: 'Kristin Hannah', year: 2021, category: 'historical fiction' },
        { id: 13, title: 'The Invisible Life of Addie LaRue', author: 'V.E. Schwab', year: 2021, category: 'fantasy' },
        { id: 14, title: 'The Guest List', author: 'Lucy Foley', year: 2021, category: 'mystery' },
        { id: 15, title: 'Such a Fun Age', author: 'Kiley Reid', year: 2021, category: 'fiction' }
    ],
    'printed': [
        { id: 16, title: 'A Promised Land', author: 'Barack Obama', year: 2020, category: 'memoir' },
        { id: 17, title: 'Greenlights', author: 'Matthew McConaughey', year: 2020, category: 'memoir' },
        { id: 18, title: 'The Song of Achilles', author: 'Madeline Miller', year: 2021, category: 'historical fiction' },
        { id: 19, title: 'Circe', author: 'Madeline Miller', year: 2020, category: 'fantasy' },
        { id: 20, title: 'Klara and the Sun', author: 'Kazuo Ishiguro', year: 2021, category: 'sci-fi' }
    ]
};

// Publishers data
const publishersData = [
    { name: 'Penguin Random House', established: 2013, headquarters: 'Sydney' },
    { name: 'HarperCollins', established: 1989, headquarters: 'Melbourne' },
    { name: 'Allen & Unwin', established: 1990, headquarters: 'Sydney' }
];

// Book cover URLs
const bookCoverUrls = {
    1: 'https://covers.openlibrary.org/b/isbn/9780241988268-M.jpg',
    2: 'https://covers.openlibrary.org/b/isbn/9780735219113-M.jpg',
    3: 'https://covers.openlibrary.org/b/isbn/9780735211292-M.jpg',
    4: 'https://covers.openlibrary.org/b/isbn/9781501110368-M.jpg',
    5: 'https://covers.openlibrary.org/b/isbn/9781786892706-M.jpg',
    6: 'https://covers.openlibrary.org/b/isbn/9781501161933-M.jpg',
    7: 'https://covers.openlibrary.org/b/isbn/9781250301697-M.jpg',
    8: 'https://covers.openlibrary.org/b/isbn/9780399590504-M.jpg',
    9: 'https://covers.openlibrary.org/b/isbn/9781984822178-M.jpg',
    10: 'https://covers.openlibrary.org/b/isbn/9780525536291-M.jpg',
    11: 'https://covers.openlibrary.org/b/isbn/9780593135204-M.jpg',
    12: 'https://covers.openlibrary.org/b/isbn/9781250178602-M.jpg',
    13: 'https://covers.openlibrary.org/b/isbn/9780765387561-M.jpg',
    14: 'https://covers.openlibrary.org/b/isbn/9780062868930-M.jpg',
    15: 'https://covers.openlibrary.org/b/isbn/9780525541905-M.jpg',
    16: 'https://covers.openlibrary.org/b/isbn/9780241491515-M.jpg',
    17: 'https://covers.openlibrary.org/b/isbn/9780593139134-M.jpg',
    18: 'https://covers.openlibrary.org/b/isbn/9780062060624-M.jpg',
    19: 'https://covers.openlibrary.org/b/isbn/9781408890042-M.jpg',
    20: 'https://covers.openlibrary.org/b/isbn/9780571364886-M.jpg'
};

// Page numbers mapping
const pageNumbers = {
    'index.html': 'Page: 1 of 8',
    'top10.html': 'Page: 2 of 8',
    'online.html': 'Page: 3 of 8',
    'printed.html': 'Page: 4 of 8',
    'publishers.html': 'Page: 5 of 8',
    'about.html': 'Page: 6 of 8',
    'contact.html': 'Page: 7 of 8',
    'login.html': 'Page: 8 of 8'
};

// ========== AUTHENTICATION FUNCTIONS ==========
async function apiRequest(endpoint, options = {}) {
    try {
        const response = await fetch(endpoint, {
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        });
        
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('API request failed:', error);
        return { success: false, message: 'Network error occurred' };
    }
}

async function loginUser(credentials) {
    return await apiRequest('login.php', {
        method: 'POST',
        body: JSON.stringify(credentials)
    });
}

async function logoutUser() {
    return await apiRequest('logout.php', { method: 'POST' });
}

function getCurrentUser() {
    const user = localStorage.getItem('user');
    return user ? JSON.parse(user) : null;
}

// ========== AUTH NAVIGATION ==========
function updateAuthLinks() {
    const authLinksContainer = document.getElementById('auth-links');
    if (!authLinksContainer) return;

    const user = getCurrentUser();

    if (user) {
        // User is logged in
        authLinksContainer.innerHTML = `
            <span style="color: var(--primary); margin-right: 1rem;">Welcome, ${user.username}</span>
            <a href="#" id="logout-link" class="login-btn">Logout</a>
        `;
        
        // Add logout event listener
        const logoutLink = document.getElementById('logout-link');
        if (logoutLink) {
            logoutLink.addEventListener('click', async (e) => {
                e.preventDefault();
                await logout();
            });
        }
    } else {
        // User is not logged in - SHOW LOGIN/REGISTER BUTTONS
        authLinksContainer.innerHTML = `
            <a href="login.html" class="login-btn">Login</a>
            <a href="register.html" class="login-btn">Register</a>
        `;
    }
}

async function logout() {
    try {
        await logoutUser();
    } catch (error) {
        console.error('Logout error:', error);
    } finally {
        localStorage.removeItem('user');
        updateAuthLinks();
        window.location.href = 'index.html';
    }
}

// ========== COMMENT FUNCTIONS ==========
async function postComment(commentData) {
    console.log('Posting comment data:', commentData);
    
    try {
        const response = await fetch('comments.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(commentData)
        });
        
        const result = await response.json();
        console.log('Comment response:', result);
        
        if (result.success) {
            // Reload comments from database after successful post
            const path = window.location.pathname.split('/').pop();
            let pageType = 'home';
            if (path.includes('online')) pageType = 'online';
            else if (path.includes('printed')) pageType = 'printed';
            else if (path.includes('top10')) pageType = 'top10';
            else if (path === 'index.html' || path === '') pageType = 'home';
            
            // Load real comments from database
            await loadCommentsFromDatabase(pageType);
            return result;
        } else {
            alert('Failed to post comment: ' + result.message);
            return result;
        }
    } catch (error) {
        console.error('Error posting comment:', error);
        alert('Error posting comment. Please try again.');
        return { success: false, message: 'Error posting comment' };
    }
}

// Setup comment form submission
function setupCommentForm() {
    const commentForm = document.getElementById('comment-form');
    if (!commentForm) {
        console.log('Comment form not found');
        return;
    }
    
    console.log('Setting up comment form');
    
    commentForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const user = getCurrentUser();
        console.log('Form submit - User:', user);
        
        // TEMPORARY FIX: Allow commenting without login for testing
        // if (!user) {
        //     alert('Please login to post comments');
        //     window.location.href = 'login.html';
        //     return;
        // }
        
        const commentText = document.getElementById('comment-text').value;
        const ratingInputs = document.querySelectorAll('input[name="rating"]:checked');
        const rating = ratingInputs.length > 0 ? parseInt(ratingInputs[0].value) : null;
        
        if (!commentText.trim()) {
            alert('Please enter a comment');
            return;
        }
        
        // Get current page type from URL
        const path = window.location.pathname.split('/').pop();
        let pageType = 'home';
        
        if (path.includes('online')) pageType = 'online';
        else if (path.includes('printed')) pageType = 'printed';
        else if (path.includes('top10')) pageType = 'top10';
        else if (path === 'index.html' || path === '') pageType = 'home';
        
        const commentData = {
            comment: commentText.trim(),
            rating: rating,
            page_type: pageType,
            book_id: null,
            user_id: user ? user.id : 4 // Use logged in user or default user
        };
        
        console.log('Submitting comment:', commentData);
        
        const button = this.querySelector('button[type="submit"]');
        const originalText = button.textContent;
        
        button.textContent = 'Posting...';
        button.disabled = true;
        
        try {
            const result = await postComment(commentData);
            if (result.success) {
                commentForm.reset();
                // Clear star ratings
                document.querySelectorAll('input[name="rating"]').forEach(radio => {
                    radio.checked = false;
                });
                alert('Comment posted successfully!');
            }
        } finally {
            button.textContent = originalText;
            button.disabled = false;
        }
    });
}

async function loadComments(pageType) {
    const commentsContainer = document.getElementById('comments-container');
    const commentForm = document.getElementById('comment-form');
    const loginPrompt = document.getElementById('login-prompt');
    
    if (!commentsContainer) {
        console.log('Comments container not found');
        return;
    }
    
    console.log('Loading comments for page:', pageType);
    
    const user = getCurrentUser();
    
    // Show/hide form based on login status
    if (commentForm && loginPrompt) {
        if (user) {
            commentForm.style.display = 'block';
            loginPrompt.style.display = 'none';
        } else {
            commentForm.style.display = 'none';
            loginPrompt.style.display = 'block';
        }
    }
    
    // Try to load real comments from database first
    await loadCommentsFromDatabase(pageType);
}

// NEW FUNCTION: Load comments from database
async function loadCommentsFromDatabase(pageType) {
    const commentsContainer = document.getElementById('comments-container');
    if (!commentsContainer) return;
    
    try {
        console.log('Loading comments from database for:', pageType);
        const result = await apiRequest(`comments.php?page_type=${pageType}`);
        console.log('Database comments response:', result);
        
        if (result.success && result.comments && result.comments.length > 0) {
            console.log('Found comments in database:', result.comments.length);
            displayComments(result.comments);
        } else {
            // If no comments in database, show sample comments
            console.log('No comments in database, showing sample comments');
            const sampleComments = getSampleComments(pageType);
            displayComments(sampleComments);
        }
    } catch (error) {
        console.error('Error loading comments from database:', error);
        // On error, show sample comments
        const sampleComments = getSampleComments(pageType);
        displayComments(sampleComments);
    }
}

// NEW FUNCTION: Get sample comments
function getSampleComments(pageType) {
    const baseComments = [
        { 
            username: 'BookLover42', 
            comment: 'Great selection of books! I really enjoyed reading them.', 
            rating: 5, 
            created_at: '2024-01-15 14:30:00' 
        },
        { 
            username: 'ReadingFan', 
            comment: 'I enjoyed reading these recommendations. The collection is amazing!', 
            rating: 4, 
            created_at: '2024-01-10 09:15:00' 
        }
    ];
    
    // Add page-specific comments
    if (pageType === 'top10') {
        baseComments.push({
            username: 'Top10Reader',
            comment: 'The top 10 list is perfectly curated! Love all the books.',
            rating: 5,
            created_at: '2024-01-08 11:20:00'
        });
    } else if (pageType === 'online') {
        baseComments.push({
            username: 'EbookFan',
            comment: 'Digital books are so convenient. Great collection!',
            rating: 4,
            created_at: '2024-01-07 16:45:00'
        });
    } else if (pageType === 'printed') {
        baseComments.push({
            username: 'PhysicalBookLover',
            comment: 'Nothing beats the feel of a physical book. Nice selection!',
            rating: 5,
            created_at: '2024-01-06 09:30:00'
        });
    }
    
    return baseComments;
}

function displayComments(comments) {
    const container = document.getElementById('comments-container');
    if (!container) {
        console.log('Comments container not found for display');
        return;
    }
    
    console.log('Displaying comments:', comments);
    
    if (comments.length === 0) {
        container.innerHTML = '<p>No comments yet. Be the first to comment!</p>';
        return;
    }
    
    container.innerHTML = comments.map(comment => `
        <div class="comment-item">
            <div class="comment-header">
                <strong>${comment.username || 'Anonymous'}</strong>
                <span class="comment-date">${formatDate(comment.created_at)}</span>
                ${comment.rating ? `
                    <span class="comment-rating">
                        ${generateStarIcons(comment.rating)} ${comment.rating}/5
                    </span>
                ` : ''}
            </div>
            <div class="comment-text">${comment.comment}</div>
        </div>
    `).join('');
}

function generateStarIcons(rating) {
    let stars = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= rating) {
            stars += '⭐';
        } else {
            stars += '☆';
        }
    }
    return stars;
}

function formatDate(dateString) {
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) {
            return 'Recent';
        }
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    } catch (error) {
        return 'Recent';
    }
}

// ========== BOOK FUNCTIONS ==========
function getBookCoverUrl(bookId) {
    return bookCoverUrls[bookId] || 'https://via.placeholder.com/200x300/64748b/ffffff?text=No+Cover';
}

function loadTop10Books() {
    const container = document.getElementById('top10-books');
    if (!container) return;
    
    const books = booksData.top10;
    
    container.innerHTML = books.map(book => `
        <div class="book-item">
            <div class="rank">${book.rank}</div>
            <div class="book-info">
                <div class="book-card">
                    <img src="${getBookCoverUrl(book.id)}" alt="${book.title}" class="book-image" 
                         onerror="this.src='https://via.placeholder.com/150x200/2563eb/ffffff?text=Cover'">
                    <div class="book-details">
                        <h3>${book.title}</h3>
                        <p class="author">by ${book.author}</p>
                        <p class="meta">${book.year} • ${book.category}</p>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

function loadOnlineBooks() {
    const container = document.getElementById('online-books');
    if (!container) return;
    
    const books = booksData.online;
    
    container.innerHTML = books.map(book => `
        <div class="book-card">
            <img src="${getBookCoverUrl(book.id)}" alt="${book.title}" class="book-image" 
                 onerror="this.src='https://via.placeholder.com/200x300/2563eb/ffffff?text=E-Book'">
            <h3>${book.title}</h3>
            <p>${book.author}</p>
            <p>${book.year} • ${book.category}</p>
            <span class="format-badge">📖 Digital</span>
        </div>
    `).join('');
}

function loadPrintedBooks() {
    const container = document.getElementById('printed-books');
    if (!container) return;
    
    const books = booksData.printed;
    
    container.innerHTML = books.map(book => `
        <div class="book-card">
            <img src="${getBookCoverUrl(book.id)}" alt="${book.title}" class="book-image" 
                 onerror="this.src='https://via.placeholder.com/200x300/10b981/ffffff?text=Printed'">
            <h3>${book.title}</h3>
            <p>${book.author}</p>
            <p>${book.year} • ${book.category}</p>
            <span class="format-badge">📘 Printed</span>
        </div>
    `).join('');
}

function loadRecentBooks() {
    const container = document.getElementById('recent-books');
    if (!container) return;
    
    const recentBooks = booksData.top10.slice(0, 4);
    
    container.innerHTML = recentBooks.map(book => `
        <div class="book-card">
            <img src="${getBookCoverUrl(book.id)}" alt="${book.title}" class="book-image" 
                 onerror="this.src='https://via.placeholder.com/200x300/2563eb/ffffff?text=Best+Seller'">
            <h3>${book.title}</h3>
            <p>${book.author}</p>
            <p>${book.year} • ${book.category}</p>
            <span class="rank-badge">#${book.rank}</span>
        </div>
    `).join('');
}

function loadPublishers() {
    const container = document.getElementById('publishers-container');
    if (!container) return;
    
    container.innerHTML = publishersData.map(publisher => `
        <div class="publisher-card">
            <h3>${publisher.name}</h3>
            <p>Established: ${publisher.established}</p>
            <p>Headquarters: ${publisher.headquarters}</p>
        </div>
    `).join('');
}

function addPageNumber(path) {
    if (pageNumbers[path]) {
        const existingPageNumber = document.querySelector('.page-number');
        if (existingPageNumber) {
            existingPageNumber.remove();
        }

        const pageNumberDiv = document.createElement('div');
        pageNumberDiv.className = 'page-number';
        pageNumberDiv.innerHTML = `<p>${pageNumbers[path]}</p>`;
        
        const main = document.querySelector('main');
        if (main) {
            main.appendChild(pageNumberDiv);
        }
    }
}

function loadPageContent() {
    const path = window.location.pathname.split('/').pop() || 'index.html';
    
    addPageNumber(path);
    
    switch(path) {
        case 'index.html':
        case '':
            loadRecentBooks();
            loadComments('home');
            break;
        case 'top10.html':
            loadTop10Books();
            loadComments('top10');
            break;
        case 'online.html':
            loadOnlineBooks();
            loadComments('online');
            break;
        case 'printed.html':
            loadPrintedBooks();
            loadComments('printed');
            break;
        case 'publishers.html':
            loadPublishers();
            break;
        default:
            console.log('Page not found:', path);
    }
}

// ========== CONTACT FORM FUNCTIONS ==========
async function submitContactForm(formData) {
    console.log('Sending contact form data:', formData);
    
    try {
        const result = await apiRequest('contact.php', {
            method: 'POST',
            body: JSON.stringify(formData)
        });
        
        console.log('Contact form response:', result);
        return result;
    } catch (error) {
        console.error('Contact form error:', error);
        return { 
            success: false, 
            message: 'Network error occurred: ' + error.message 
        };
    }
}

// ========== INITIALIZATION ==========
document.addEventListener('DOMContentLoaded', function() {
    loadPageContent();
    updateAuthLinks();
    setupCommentForm();
});

// Add CSS styles
const style = document.createElement('style');
style.textContent = `
    .rank-badge, .format-badge {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        position: absolute;
        top: 1rem;
        right: 1rem;
    }
    
    .format-badge {
        background: linear-gradient(135deg, #10b981, #059669);
    }
    
    .book-card {
        position: relative;
    }
    
    .page-number {
        text-align: center;
        margin: 2rem 0;
        color: var(--secondary);
        font-size: 0.9rem;
    }
    
    .book-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: white;
        border-radius: 12px;
        box-shadow: var(--shadow);
    }
    
    .rank {
        font-size: 2rem;
        font-weight: bold;
        color: var(--primary);
        margin-right: 1rem;
        min-width: 50px;
        text-align: center;
    }
    
    .publisher-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 1rem;
    }
    
    /* Auth Links Styling */
    #auth-links {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .login-btn {
        background: var(--primary);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 5px;
        text-decoration: none;
        transition: var(--transition);
    }

    .login-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }

    /* Comment Styling */
    .login-prompt {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        text-align: center;
    }

    .comment-form {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
    }

    .star-rating {
        display: flex;
        gap: 0.5rem;
    }

    .star-rating input[type="radio"] {
        display: none;
    }

    .star-rating label {
        font-size: 1.5rem;
        cursor: pointer;
        transition: var(--transition);
    }

    .star-rating input[type="radio"]:checked ~ label {
        color: #ffc107;
    }

    .star-rating label:hover {
        transform: scale(1.2);
    }

    .comment-item {
        background: white;
        padding: 1rem;
        border-radius: 8px;
        box-shadow: var(--shadow);
        margin-bottom: 1rem;
    }

    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .comment-date {
        color: var(--secondary);
        font-size: 0.9rem;
    }

    .comment-rating {
        background: #fffbeb;
        color: #d97706;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.8rem;
    }
`;
document.head.appendChild(style);