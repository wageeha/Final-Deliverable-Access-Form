<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AccessForm - Complete Form ManagementPlatform + Role-Based Access Control + WCAG 2.1 AA + ARIA Compliance</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<!-- ========== AUTH PAGE ========== -->
<div id="authPage" class="page active auth-page">
<div class="auth-page">
    <div class="auth-left">
        <h1><i class="fa-solid fa-file-shield"></i> AccessForm</h1>
        <p>Complete Form Management Platform + Role-Based Access Control + WCAG 2.1 AA + ARIA Compliance</p>
    </div>
</div>
    <div class="auth-right">
        <div class="form-box">

            <!-- SIGNUP -->
            <div id="signupBox">
                <h2><i class="fa-solid fa-user-plus"></i> Signup</h2>

                <form id="signupForm">
                    <div class="row">
                        <input type="text" id="fname" placeholder="First Name" required>
                        <input type="text" id="lname" placeholder="Last Name" required>
                    </div>

                    <input type="email" id="email" placeholder="Email Address" required>
                    <input type="text" id="username" placeholder="Username" required>

                    <div class="row">
                        <input type="password" id="password" placeholder="Password" required>
                        <input type="password" id="confirm" placeholder="Confirm Password" required>
                    </div>

                    <p style="color: #aaa; font-size: 12px; margin: 10px 0;">Select your role:</p>
                    <div class="role-selector">
                        <div class="role-option" onclick="selectRole('respondent', this)">
                            <i class="fa-solid fa-user"></i>
                            <p>Respondent</p>
                        </div>
                        <div class="role-option" onclick="selectRole('form_creator', this)">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <p>Creator</p>
                        </div>
                        <div class="role-option" onclick="selectRole('admin', this)">
                            <i class="fa-solid fa-shield"></i>
                            <p>Admin</p>
                        </div>
                    </div>

                    <input type="hidden" id="selectedRole" value="">

                    <button type="submit">
                        <i class="fa-solid fa-user-check"></i> Signup
                    </button>

                    <p class="switch-text">
                        Already have account?
                        <a onclick="showLogin()">Login</a>
                    </p>
                </form>

                <p id="msg"></p>
            </div>

            <!-- LOGIN -->
            <div id="loginBox" class="hidden">
                <h2><i class="fa-solid fa-right-to-bracket"></i> Login</h2>

                <form id="loginForm">
                    <input type="text" id="loginUser" placeholder="Username" required>
                    <input type="password" id="loginPass" placeholder="Password" required>

                    <button type="submit">
                        <i class="fa-solid fa-lock"></i> Login
                    </button>

                    <p class="switch-text">
                        Create account?
                        <a onclick="showSignup()">Signup</a>
                    </p>
                </form>

                <p id="loginMsg"></p>
            </div>

        </div>
    </div>

</div>

<!-- ========== DASHBOARD PAGE ========== -->
<div id="dashboardPage" class="page dashboard-page hidden">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">
            <i class="fa-solid fa-file-shield"></i>
            <div>
                <h2>AccessForm</h2>
                <span class="admin-badge" id="badgeDisplay">USER</span>
            </div>
        </div>

        <div class="user-info">
            <p>Welcome,</p>
            <p class="user-name" id="currentUser">User</p>
            <span class="role-badge" id="roleDisplay">Role</span>
        </div>

        <!-- RESPONDENT MENU -->
        <div id="respondentMenu" class="menu-section hidden">
            <h3>📋 Forms</h3>
            <div class="menu">
                <button onclick="showSection('forms')">📝 Forms</button>
                <button onclick="showSection('responses')">📊 Responses</button>
                <button onclick="showSection('templates')">🎨 Templates</button>
            </div>
        </div>

        <!-- CREATOR MENU -->
        <div id="creatorMenu" class="menu-section hidden">
            <h3>🛠️ Creator Tools</h3>
            <div class="menu">
                <button onclick="showSection('dashboard')">📈 Dashboard</button>
                <button onclick="showSection('builder')">➕ Create Form</button>
                <button onclick="showSection('myforms')">📄 My Forms</button>
                <button onclick="showSection('formresponses')">📊 Responses</button>
                <button onclick="showSection('settings')">⚙️ Settings</button>
            </div>
        </div>

        <!-- ADMIN MENU -->
        <div id="adminMenu" class="menu-section hidden">
            <h3>📊 Dashboard</h3>
            <div class="menu">
                <button onclick="showAdminSection('admin-dashboard')">📈 Overview</button>
                <button onclick="showAdminSection('analytics')">📉 Analytics</button>
                <button onclick="showAdminSection('reports')">📋 Reports</button>
            </div>

            <h3>👥 User Management</h3>
            <div class="menu">
                <button onclick="showAdminSection('users')">👨‍💼 All Users</button>
                <button onclick="showAdminSection('roles')">🔐 Roles</button>
                <button onclick="showAdminSection('activity')">📍 Activity</button>
            </div>

            <h3>📋 Forms Management</h3>
            <div class="menu">
                <button onclick="showAdminSection('allforms')">📄 Forms</button>
                <button onclick="showAdminSection('responses-admin')">📊 Responses</button>
                <button onclick="showAdminSection('moderation')">🔍 Moderation</button>
            </div>

            <h3>⚙️ System</h3>
            <div class="menu">
                <button onclick="showAdminSection('settings-admin')">🔧 Settings</button>
                <button onclick="showAdminSection('security')">🛡️ Security</button>
                <button onclick="showAdminSection('logs')">📝 Logs</button>
            </div>
        </div>

        <hr style="border: 1px solid rgba(0, 212, 255, 0.2); margin: 20px 0;">

        <button class="logout-btn" onclick="logout()" style="width: 100%; padding: 12px; border: none;">
            🚪 Logout
        </button>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <h1 id="pageTitle">Dashboard</h1>
            <div class="topbar-right">
                <img src="https://i.avatars.githubusercontent.com/u/1?v=4" alt="User">
                <div>
                    <p style="color: #00d4ff; font-weight: bold;" id="topbarUser">User</p>
                    <p style="color: #aaa; font-size: 12px;" id="admin-time">2:30 PM</p>
                </div>
                <button class="logout-btn" onclick="logout()">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </div>
        </div>

        <!-- ========== RESPONDENT SECTIONS ========== -->

        <!-- Forms -->
        <div id="forms" class="section active">
            <div class="admin-box">
                <h2>📝 Available Forms</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Form Name</th>
                            <th>Creator</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Customer Survey</td>
                            <td>Admin</td>
                            <td><span class="status-badge status-active">✓ Open</span></td>
                            <td><button class="btn btn-sm btn-primary">Fill Form</button></td>
                        </tr>
                        <tr>
                            <td>Product Feedback</td>
                            <td>Creator</td>
                            <td><span class="status-badge status-active">✓ Open</span></td>
                            <td><button class="btn btn-sm btn-primary">Fill Form</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Responses (Respondent) -->
        <div id="responses" class="section">
            <div class="admin-box">
                <h2>📊 My Responses</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Form</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Customer Survey</td>
                            <td>2024-05-01</td>
                            <td><span class="status-badge status-active">✓ Completed</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Templates (Respondent) -->
        <div id="templates" class="section">
            <div class="admin-box">
                <h2>🎨 Form Templates</h2>
                <div class="grid-2">
                    <div style="background: rgba(0,0,0,0.2); padding: 20px; border-radius: 8px;">
                        <h3>📋 Survey Template</h3>
                        <p>Collect feedback with rating scales</p>
                        <button class="btn btn-sm btn-primary">Use</button>
                    </div>
                    <div style="background: rgba(0,0,0,0.2); padding: 20px; border-radius: 8px;">
                        <h3>💬 Feedback Template</h3>
                        <p>Customer feedback collection</p>
                        <button class="btn btn-sm btn-primary">Use</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== CREATOR SECTIONS ========== -->

        <!-- Creator Dashboard -->
        <div id="dashboard" class="section">
            <div class="admin-box">
                <h2>📈 Creator Dashboard</h2>
                <div class="admin-stats">
                    <div class="stat-card">
                        <h3>Total Forms</h3>
                        <div class="number">12</div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Responses</h3>
                        <div class="number">234</div>
                    </div>
                    <div class="stat-card">
                        <h3>Active Forms</h3>
                        <div class="number">5</div>
                    </div>
                    <div class="stat-card">
                        <h3>This Month</h3>
                        <div class="number">45</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Builder -->
        <div id="builder" class="section">
            <div class="admin-box">
                <h2>➕ Create New Form</h2>
                
                <input type="text" id="formName" placeholder="Enter form name">
                <textarea id="formDesc" placeholder="Form description..." style="height: 80px;"></textarea>

                <div class="form-builder-container">
                    <div class="field-options">
                        <h3>🛠️ Field Types</h3>
                        
                        <div style="margin-top: 15px;">
                            <p style="color: #00d4ff; font-weight: bold; margin-bottom: 10px;">📝 Text Fields</p>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="name">
                                👤 Name
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="fathername">
                                👨 Father Name
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="age">
                                🎂 Age
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="dob">
                                📅 Date of Birth
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="cnic">
                                🆔 CNIC
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="phone">
                                📱 Phone Number
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="email">
                                📧 Email
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="education">
                                🎓 Education
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="address">
                                📍 Address
                            </div>
                        </div>

                        <div style="margin-top: 15px;">
                            <p style="color: #00d4ff; font-weight: bold; margin-bottom: 10px;">☑️ Checkboxes</p>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="survey_questions">
                                📊 Survey Questions
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="feedback_questions">
                                💬 Feedback Questions
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="custom_checkbox">
                                ➕ Custom Questions
                            </div>
                        </div>

                        <div style="margin-top: 15px;">
                            <p style="color: #00d4ff; font-weight: bold; margin-bottom: 10px;">⭕ Radio Buttons</p>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="gender">
                                👥 Gender
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="experience">
                                ⭐ Experience Level
                            </div>
                            <div class="drag-item" draggable="true" ondragstart="dragStart(event)" data-type="custom_radio">
                                ➕ Custom Options
                            </div>
                        </div>
                    </div>

                    <div class="canvas" id="formCanvas" ondrop="drop(event)" ondragover="allowDrop(event)">
                        <div class="canvas-empty" id="canvasEmpty">
                            🎯 Drag fields here
                        </div>
                    </div>
                </div>

                <button class="btn btn-success" onclick="saveForm()" style="margin-top: 20px;">
                    <i class="fa-solid fa-save"></i> Save Form
                </button>
            </div>
        </div>

        <!-- My Forms -->
        <div id="myforms" class="section">
            <div class="admin-box">
                <h2>📄 My Forms</h2>
                <button class="btn btn-success" style="margin-bottom: 15px;" onclick="showSection('builder')">
                    ➕ Create New Form
                </button>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Form Name</th>
                            <th>Created</th>
                            <th>Responses</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>My Survey</td>
                            <td>2024-04-15</td>
                            <td>12</td>
                            <td>
                                <button class="btn btn-sm btn-primary">Edit</button>
                                <button class="btn btn-sm btn-primary">View</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Form Responses (Creator) -->
        <div id="formresponses" class="section">
            <div class="admin-box">
                <h2>📊 Form Responses</h2>
                <select style="width: 300px; margin-bottom: 15px;">
                    <option>Select form</option>
                </select>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Respondent</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>user@example.com</td>
                            <td>2024-05-02</td>
                            <td><span class="status-badge status-active">✓ Complete</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Settings (Creator) -->
        <div id="settings" class="section">
            <div class="admin-box">
                <h2>⚙️ Creator Settings</h2>
                <label>Business Name:</label>
                <input type="text" placeholder="Your business name">
                
                <label>Email Notifications:</label>
                <label style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" checked> Notify on new responses
                </label>
            </div>

            <div class="accessibility-box">
                <h3>♿ Accessibility Features</h3>
                <p style="margin-bottom: 15px; color: #aaa;">Enable features for blind and deaf users:</p>
                
                <div class="accessibility-option">
                    <input type="checkbox" id="voiceResponse" checked>
                    <label for="voiceResponse">🔊 Voice Response</label>
                </div>
                
                <div class="accessibility-option">
                    <input type="checkbox" id="smsResponse" checked>
                    <label for="smsResponse">📱 SMS Response</label>
                </div>
                
                <div class="accessibility-option">
                    <input type="checkbox" id="screenReader">
                    <label for="screenReader">👁️ Screen Reader Support</label>
                </div>
                
                <div class="accessibility-option">
                    <input type="checkbox" id="largeFonts">
                    <label for="largeFonts">📝 Large Fonts</label>
                </div>
                
                <div class="accessibility-option">
                    <input type="checkbox" id="highContrast">
                    <label for="highContrast">🌗 High Contrast Mode</label>
                </div>
                
                <div class="accessibility-option">
                    <input type="checkbox" id="captionSupport">
                    <label for="captionSupport">📝 Closed Captions</label>
                </div>
                
                <div class="accessibility-option">
                    <input type="checkbox" id="keyboardNav">
                    <label for="keyboardNav">⌨️ Keyboard Navigation</label>
                </div>

                <button class="btn btn-success" style="margin-top: 15px;">💾 Save Settings</button>
            </div>
        </div>

        <!-- ========== ADMIN SECTIONS ========== -->

        <!-- Admin Dashboard -->
        <div id="admin-dashboard" class="section">
            <div class="admin-box">
                <h2>🛡️ Admin Dashboard</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <div class="admin-stats" style="margin-top: 20px;">
                    <div class="stat-card">
                        <h3>Total Users</h3>
                        <div class="number">1,245</div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Active Forms</h3>
                        <div class="number">89</div>
                    </div>
                    
                    <div class="stat-card warning">
                        <h3>Pending</h3>
                        <div class="number">234</div>
                    </div>
                    
                    <div class="stat-card danger">
                        <h3>Alerts</h3>
                        <div class="number">8</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Users -->
        <div id="users" class="section">
            <div class="admin-box">
                <h2>👨‍💼 User Management</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <button class="btn btn-primary">➕ Add New User</button>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTable">
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin Roles -->
        <div id="roles" class="section">
            <div class="admin-box">
                <h2>🔐 Roles & Permissions</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <button class="btn btn-primary">➕ Create Role</button>
                
                <div style="margin-top: 20px;">
                    <div style="background: rgba(0, 212, 255, 0.1); padding: 15px; border-radius: 8px;">
                        <h4>👑 Super Admin - Full Access</h4>
                        <button class="btn btn-sm btn-primary">Edit</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Activity -->
        <div id="activity" class="section">
            <div class="admin-box">
                <h2>📍 User Activity</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Action</th>
                            <th>Date</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Admin User</td>
                            <td>Login</td>
                            <td>2024-05-03 14:30</td>
                            <td>192.168.1.100</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin All Forms -->
        <div id="allforms" class="section">
            <div class="admin-box">
                <h2>📄 All Forms</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Form ID</th>
                            <th>Title</th>
                            <th>Owner</th>
                            <th>Responses</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#F001</td>
                            <td>Customer Survey</td>
                            <td>user123</td>
                            <td>45</td>
                            <td><span class="status-badge status-active">✓ Active</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin Responses -->
        <div id="responses-admin" class="section">
            <div class="admin-box">
                <h2>📊 Responses</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Response ID</th>
                            <th>Form</th>
                            <th>Respondent</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#R001</td>
                            <td>Survey</td>
                            <td>user@example.com</td>
                            <td><span class="status-badge status-active">✓ Complete</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin Moderation -->
        <div id="moderation" class="section">
            <div class="admin-box">
                <h2>🔍 Moderation</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Content</th>
                            <th>Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>User Form</td>
                            <td>Form</td>
                            <td><span class="status-badge status-active">✓ Active</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin Settings -->
        <div id="settings-admin" class="section">
            <div class="admin-box">
                <h2>⚙️ System Settings</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <label>System Name:</label>
                <input type="text" value="AccessForm Pro">
                
                <label>SMTP Server:</label>
                <input type="text" placeholder="mail.example.com">
                
                <button class="btn btn-success" style="margin-top: 15px;">✓ Save</button>
            </div>
        </div>

        <!-- Admin Security -->
        <div id="security" class="section">
            <div class="admin-box">
                <h2>🛡️ Security Settings</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <label>Session Timeout (min):</label>
                <input type="number" value="30">
                
                <label>Max Login Attempts:</label>
                <input type="number" value="5">
                
                <button class="btn btn-success" style="margin-top: 15px;">✓ Save</button>
            </div>
        </div>

        <!-- Admin Logs -->
        <div id="logs" class="section">
            <div class="admin-box">
                <h2>📝 System Logs</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Level</th>
                            <th>Event</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2024-05-03 14:45</td>
                            <td>INFO</td>
                            <td>Admin login successful</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin Analytics -->
        <div id="analytics" class="section">
            <div class="admin-box">
                <h2>📉 Analytics</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
            </div>
        </div>

        <!-- Admin Reports -->
        <div id="reports" class="section">
            <div class="admin-box">
                <h2>📋 Reports</h2>
                <span class="access-badge">🔐 Admin Access Required</span>
                
                <button class="btn btn-primary">📥 Generate Report</button>
            </div>
        </div>

    </div>

</div>

<!-- Scripts -->
<script src="assets/js/main.js"></script>
<script src="assets/js/accessibility.js"></script>

</body>
</html>
