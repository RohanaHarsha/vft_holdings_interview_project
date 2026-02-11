<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }

        /* NAVBAR */
        nav { background: #1877f2; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        nav h1 { color: white; font-size: 1.5rem; }
        .nav-right { display: flex; align-items: center; gap: 15px; }
        .nav-right span { color: white; font-size: 0.9rem; }
        .role-badge { padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: bold; }
        .superuser-badge { background: #e74c3c; color: white; }
        .miniuser-badge  { background: white; color: #1877f2; }
        .logout-btn { background: transparent; border: 1px solid white; color: white; padding: 6px 14px; border-radius: 6px; cursor: pointer; }
        .logout-btn:hover { background: rgba(255,255,255,0.2); }

        /* LAYOUT */
        .layout { max-width: 1100px; margin: 20px auto; padding: 0 15px; display: grid; grid-template-columns: 250px 1fr 250px; gap: 20px; }

        /* SIDEBAR */
        .sidebar { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); height: fit-content; }
        .sidebar h3 { color: #333; margin-bottom: 12px; font-size: 0.95rem; border-bottom: 1px solid #eee; padding-bottom: 8px; }
        .user-item { display: flex; align-items: center; gap: 8px; padding: 8px 0; border-bottom: 1px solid #f5f5f5; }
        .avatar { width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.85rem; color: white; flex-shrink: 0; }
        .av-super { background: #e74c3c; }
        .av-mini  { background: #1877f2; }
        .user-info { flex: 1; }
        .user-info .uname { font-size: 0.85rem; font-weight: bold; color: #333; }
        .user-info .urole { font-size: 0.75rem; color: #888; }

        /* ADMIN PANEL */
        .admin-panel { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); height: fit-content; }
        .admin-panel h3 { color: #e74c3c; margin-bottom: 12px; font-size: 0.95rem; border-bottom: 1px solid #eee; padding-bottom: 8px; }
        .admin-btn { display: block; width: 100%; padding: 8px 12px; margin-bottom: 8px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.85rem; text-align: left; }
        .btn-red   { background: #fde8e8; color: #e74c3c; }
        .btn-blue  { background: #e8f0fe; color: #1877f2; }
        .btn-green { background: #e8f8e8; color: #27ae60; }
        .admin-btn:hover { opacity: 0.8; }

        /* FEED */
        .feed { display: flex; flex-direction: column; gap: 15px; }

        /* POST COMPOSER */
        .composer { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .composer-top { display: flex; gap: 10px; align-items: flex-start; }
        .composer textarea { flex: 1; border: 1px solid #ddd; border-radius: 6px; padding: 10px; font-size: 0.95rem; resize: none; font-family: inherit; }
        .composer textarea:focus { outline: none; border-color: #1877f2; }
        .composer-bottom { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }
        .image-input { display: flex; align-items: center; gap: 8px; }
        .image-input input { width: 200px; padding: 6px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.85rem; }
        .post-btn { background: #1877f2; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .post-btn:hover { background: #166fe5; }

        /* POST CARD */
        .post-card { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .post-header { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .post-header .avatar { width: 40px; height: 40px; font-size: 1rem; }
        .post-meta { flex: 1; }
        .post-meta .pname { font-weight: bold; font-size: 0.95rem; color: #333; }
        .post-meta .ptime { font-size: 0.78rem; color: #888; }
        .post-actions { display: flex; gap: 8px; }
        .btn-edit   { background: #e8f0fe; color: #1877f2; border: none; padding: 5px 12px; border-radius: 5px; cursor: pointer; font-size: 0.8rem; }
        .btn-delete { background: #fde8e8; color: #e74c3c; border: none; padding: 5px 12px; border-radius: 5px; cursor: pointer; font-size: 0.8rem; }
        .post-content { color: #333; line-height: 1.5; font-size: 0.95rem; margin-bottom: 10px; }
        .post-image { width: 100%; max-height: 300px; object-fit: cover; border-radius: 6px; margin-top: 8px; }

        /* EDIT MODAL */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 200; justify-content: center; align-items: center; }
        .modal-overlay.active { display: flex; }
        .modal { background: white; border-radius: 10px; padding: 20px; width: 90%; max-width: 500px; }
        .modal h3 { margin-bottom: 15px; }
        .modal textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; resize: none; font-family: inherit; font-size: 0.95rem; }
        .modal-btns { display: flex; gap: 10px; margin-top: 15px; justify-content: flex-end; }
        .btn-save   { background: #1877f2; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; }
        .btn-cancel { background: #eee; color: #333; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; }

        /* USERS ADMIN MODAL */
        .users-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; margin-top: 10px; }
        .users-table th, .users-table td { padding: 8px; text-align: left; border-bottom: 1px solid #eee; }
        .users-table th { background: #f8f9fa; }
        .btn-del-user { background: #e74c3c; color: white; border: none; padding: 3px 10px; border-radius: 4px; cursor: pointer; font-size: 0.8rem; }

        /* MESSAGES */
        .toast { position: fixed; bottom: 20px; right: 20px; background: #333; color: white; padding: 12px 20px; border-radius: 8px; font-size: 0.9rem; z-index: 300; display: none; }
        .toast.show { display: block; }
        .toast.success { background: #27ae60; }
        .toast.error   { background: #e74c3c; }

        .loading { text-align: center; padding: 20px; color: #888; }
        .hidden { display: none !important; }

        @media (max-width: 768px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar, .admin-panel { display: none; }
        }
    </style>
</head>
<body>

<nav>
    <h1>SocialApp</h1>
    <div class="nav-right">
        <span id="navName">Loading...</span>
        <span class="role-badge" id="navRole"></span>
        <button class="logout-btn" onclick="logout()">Logout</button>
    </div>
</nav>


<div class="modal-overlay" id="editModal">
    <div class="modal">
        <h3> Edit Post</h3>
        <input type="hidden" id="editPostId">
        <textarea id="editContent" rows="4" placeholder="Edit your post..."></textarea>
        <div class="modal-btns">
            <button class="btn-cancel" onclick="closeModal()">Cancel</button>
            <button class="btn-save" onclick="saveEdit()">Save Changes</button>
        </div>
    </div>
</div>


<div class="modal-overlay" id="usersModal">
    <div class="modal" style="max-width:650px;">
        <h3> Manage Users</h3>
        <div id="usersTableContainer"><p>Loading...</p></div>
        <div class="modal-btns">
            <button class="btn-cancel" onclick="closeUsersModal()">Close</button>
        </div>
    </div>
</div>


<div class="toast" id="toast"></div>


<div class="layout">

   
    <div class="sidebar">
        <h3> Users</h3>
        <div id="usersList"><p style="font-size:0.85rem;color:#888;">Loading...</p></div>
    </div>

  
    <div class="feed">

        <div class="composer">
            <div class="composer-top">
                <div class="avatar av-mini" id="composerAvatar">U</div>
                <textarea id="postContent" rows="3" placeholder="What's on your mind?"></textarea>
            </div>
            <div class="composer-bottom">
                <div class="image-input">
                     <input type="text" id="postImage" placeholder="Image URL (optional)">
                </div>
                <button class="post-btn" onclick="createPost()">Post</button>
            </div>
        </div>

        <div id="postsList">
            <div class="loading">Loading feed...</div>
        </div>

    </div>

    <!-- RIGHT SIDEBAR: Admin Panel (superuser only) -->
    <div class="admin-panel" id="adminPanel" style="display:none;">
        <h3>Admin Panel</h3>
        <button class="admin-btn btn-blue" onclick="loadUsers()"> Manage Users</button>
        <button class="admin-btn btn-green" onclick="loadPosts()"> Refresh Feed</button>
        <button class="admin-btn btn-red" onclick="confirmDeleteAll()"> Delete All Posts</button>
        <hr style="margin: 10px 0;">
        <p style="font-size:0.8rem;color:#888;">Logged in as Superuser.<br>You can edit/delete any post.</p>
    </div>
    <div id="emptyRight" style="display:none;"></div>

</div>

<script>
    const BASE_URL = '<?= base_url() ?>';
    const token    = localStorage.getItem('jwt_token');
    const user     = JSON.parse(localStorage.getItem('user') || '{}');

    // =============================================
    // INIT - Redirect if not logged in
    // =============================================
    if (!token || !user.id) {
        window.location.href = BASE_URL + 'login';
    }

    // =============================================
    // SETUP USER INFO
    // =============================================
    document.getElementById('navName').textContent = user.name || 'User';
    const roleEl = document.getElementById('navRole');
    roleEl.textContent = user.role === 'superuser' ? ' Superuser' : ' Mini User';
    roleEl.className = 'role-badge ' + (user.role === 'superuser' ? 'superuser-badge' : 'miniuser-badge');

    const composerAvatar = document.getElementById('composerAvatar');
    composerAvatar.textContent = (user.name || 'U')[0].toUpperCase();
    composerAvatar.className   = 'avatar ' + (user.role === 'superuser' ? 'av-super' : 'av-mini');

    // Show admin panel for superuser
    if (user.role === 'superuser') {
        document.getElementById('adminPanel').style.display = 'block';
        document.getElementById('emptyRight').style.display = 'none';
    } else {
        document.getElementById('adminPanel').style.display = 'none';
        document.getElementById('emptyRight').style.display = 'block';
    }

    // =============================================
    // HEADERS (used for all API calls)
    // =============================================
    function authHeaders() {
        return {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token
        };
    }

    // =============================================
    // LOAD POSTS (Feed)
    // =============================================
    async function loadPosts() {
        try {
            const res    = await fetch(BASE_URL + 'posts', { headers: authHeaders() });
            const result = await res.json();

            const container = document.getElementById('postsList');

            if (!result.data || result.data.length === 0) {
                container.innerHTML = '<div class="loading">No posts yet. Be the first to post!</div>';
                return;
            }

            container.innerHTML = result.data.map(post => {
                const isOwner   = post.user_id == user.id;
                const canEdit   = isOwner || user.role === 'superuser';
                const initials  = (post.author || 'U')[0].toUpperCase();
                const avatarCls = post.author_role === 'superuser' ? 'av-super' : 'av-mini';
                const time      = new Date(post.created_at).toLocaleString();
                const imageHtml = post.image ? `<img src="${post.image}" alt="Post Image" class="post-image" onerror="this.style.display='none'">` : '';

                return `
                    <div class="post-card" id="post-${post.id}">
                        <div class="post-header">
                            <div class="avatar ${avatarCls}">${initials}</div>
                            <div class="post-meta">
                                <div class="pname">${post.author}
                                    ${post.author_role === 'superuser' ? '<span style="color:#e74c3c;font-size:0.75rem;"> 🔴 Admin</span>' : ''}
                                </div>
                                <div class="ptime">${time}</div>
                            </div>
                            ${canEdit ? `
                            <div class="post-actions">
                                <button class="btn-edit" onclick="openEdit(${post.id}, '${escapeQuotes(post.content)}')">Edit</button>
                                <button class="btn-delete" onclick="deletePost(${post.id})">Delete</button>
                            </div>` : ''}
                        </div>
                        <div class="post-content">${post.content}</div>
                        ${imageHtml}
                    </div>
                `;
            }).join('');

        } catch (err) {
            document.getElementById('postsList').innerHTML = '<div class="loading">Error loading posts.</div>';
            console.error(err);
        }
    }

    function escapeQuotes(str) {
        return (str || '').replace(/'/g, "\\'").replace(/"/g, '&quot;');
    }

    // =============================================
    // CREATE POST
    // =============================================
    async function createPost() {
        const content = document.getElementById('postContent').value.trim();
        const image   = document.getElementById('postImage').value.trim();

        if (!content) { showToast('Please write something!', 'error'); return; }

        try {
            const res = await fetch(BASE_URL + 'posts', {
                method: 'POST',
                headers: authHeaders(),
                body: JSON.stringify({ content, image: image || null })
            });

            const result = await res.json();

            if (res.ok) {
                document.getElementById('postContent').value = '';
                document.getElementById('postImage').value   = '';
                showToast('Post shared!', 'success');
                loadPosts();
            } else {
                showToast(result.message || 'Failed to post', 'error');
            }
        } catch (err) {
            showToast('Error: ' + err.message, 'error');
        }
    }

    // =============================================
    // EDIT POST
    // =============================================
    function openEdit(id, content) {
        document.getElementById('editPostId').value  = id;
        document.getElementById('editContent').value = content;
        document.getElementById('editModal').classList.add('active');
    }

    function closeModal() {
        document.getElementById('editModal').classList.remove('active');
    }

    async function saveEdit() {
        const id      = document.getElementById('editPostId').value;
        const content = document.getElementById('editContent').value.trim();

        if (!content) { showToast('Content cannot be empty!', 'error'); return; }

        try {
            const res = await fetch(BASE_URL + 'posts/' + id, {
                method: 'PUT',
                headers: authHeaders(),
                body: JSON.stringify({ content })
            });

            const result = await res.json();

            if (res.ok) {
                closeModal();
                showToast('Post updated!', 'success');
                loadPosts();
            } else {
                showToast(result.message || 'Update failed', 'error');
            }
        } catch (err) {
            showToast('Error: ' + err.message, 'error');
        }
    }

    // =============================================
    // DELETE POST
    // =============================================
    async function deletePost(id) {
        if (!confirm('Delete this post?')) return;

        try {
            const res = await fetch(BASE_URL + 'posts/' + id, {
                method: 'DELETE',
                headers: authHeaders()
            });

            const result = await res.json();

            if (res.ok) {
                showToast('Post deleted!', 'success');
                document.getElementById('post-' + id)?.remove();
            } else {
                showToast(result.message || 'Delete failed', 'error');
            }
        } catch (err) {
            showToast('Error: ' + err.message, 'error');
        }
    }

    // =============================================
    // LOAD USERS SIDEBAR
    // =============================================
    async function loadUsersSidebar() {
        try {
            const res    = await fetch(BASE_URL + 'posts/users', { headers: authHeaders() });
            const result = await res.json();

            if (!result.data) return;

            document.getElementById('usersList').innerHTML = result.data.map(u => `
                <div class="user-item">
                    <div class="avatar ${u.role === 'superuser' ? 'av-super' : 'av-mini'}">
                        ${u.name[0].toUpperCase()}
                    </div>
                    <div class="user-info">
                        <div class="uname">${u.name}</div>
                        <div class="urole">${u.role}</div>
                    </div>
                </div>
            `).join('');
        } catch (e) {
            document.getElementById('usersList').innerHTML = '<p style="font-size:0.85rem;color:#888;">Could not load users</p>';
        }
    }

    // =============================================
    // MANAGE USERS MODAL (Superuser only)
    // =============================================
    async function loadUsers() {
        document.getElementById('usersModal').classList.add('active');

        try {
            const res    = await fetch(BASE_URL + 'posts/users', { headers: authHeaders() });
            const result = await res.json();

            if (!result.data) {
                document.getElementById('usersTableContainer').innerHTML = '<p>No users found</p>';
                return;
            }

            document.getElementById('usersTableContainer').innerHTML = `
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${result.data.map(u => `
                            <tr>
                                <td>${u.id}</td>
                                <td>${u.name}</td>
                                <td>${u.email}</td>
                                <td><span class="role-badge ${u.role === 'superuser' ? 'superuser-badge' : 'miniuser-badge'}">${u.role}</span></td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        } catch (e) {
            document.getElementById('usersTableContainer').innerHTML = '<p>Error loading users</p>';
        }
    }

    function closeUsersModal() {
        document.getElementById('usersModal').classList.remove('active');
    }

    // =============================================
    // SUPERUSER: Delete All Posts
    // =============================================
    async function confirmDeleteAll() {
        if (!confirm('Delete ALL posts? This cannot be undone!')) return;

        try {
            const res    = await fetch(BASE_URL + 'posts', { headers: authHeaders() });
            const result = await res.json();

            if (result.data) {
                for (const post of result.data) {
                    await fetch(BASE_URL + 'posts/' + post.id, {
                        method: 'DELETE',
                        headers: authHeaders()
                    });
                }
                showToast('All posts deleted!', 'success');
                loadPosts();
            }
        } catch (e) {
            showToast('Error: ' + e.message, 'error');
        }
    }

    // =============================================
    // TOAST NOTIFICATION
    // =============================================
    function showToast(msg, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = msg;
        toast.className   = 'toast show ' + type;
        setTimeout(() => toast.className = 'toast', 3000);
    }

    // =============================================
    // LOGOUT
    // =============================================
    function logout() {
        localStorage.removeItem('jwt_token');
        localStorage.removeItem('user');
        window.location.href = BASE_URL + 'login';
    }

    // =============================================
    // INIT
    // =============================================
    loadPosts();
    loadUsersSidebar();
</script>
</body>
</html>