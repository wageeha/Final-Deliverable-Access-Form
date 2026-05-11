// ========== CONFIGURATION ==========
const API_BASE = './pages/auth.php';
const DASHBOARD_API = './pages/dashboard.php';

// ========== ROLE SELECTION ==========
function selectRole(role, element){
    // Remove previous selection
    document.querySelectorAll(".role-option").forEach(el => {
        el.classList.remove("selected");
    });
    
    // Add selected class
    element.classList.add("selected");
    
    // Store selected role
    document.getElementById("selectedRole").value = role;
}

// ========== AUTH FUNCTIONS ==========
function showLogin(){
    document.getElementById("signupBox").classList.add("hidden");
    document.getElementById("loginBox").classList.remove("hidden");
    document.getElementById("loginMsg").innerText = "";
}

function showSignup(){
    document.getElementById("loginBox").classList.add("hidden");
    document.getElementById("signupBox").classList.remove("hidden");
    document.getElementById("msg").innerText = "";
    
    // Reset role selection
    document.querySelectorAll(".role-option").forEach(el => {
        el.classList.remove("selected");
    });
    document.getElementById("selectedRole").value = "";
}

// SIGNUP with PHP backend
document.getElementById("signupForm")?.addEventListener("submit", async function(e){
    e.preventDefault();

    let fname = document.getElementById("fname").value;
    let lname = document.getElementById("lname").value;
    let email = document.getElementById("email").value;
    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirm").value;
    let role = document.getElementById("selectedRole").value;
    let msg = document.getElementById("msg");

    if(!role){
        msg.style.color = "#ff3333";
        msg.innerText = "❌ Please select a role!";
        return;
    }

    if(password !== confirm){
        msg.style.color = "#ff3333";
        msg.innerText = "❌ Passwords do not match!";
        return;
    }

    try {
        const formData = new FormData();
        formData.append('action', 'signup');
        formData.append('fname', fname);
        formData.append('lname', lname);
        formData.append('email', email);
        formData.append('username', username);
        formData.append('password', password);
        formData.append('confirm', confirm);
        formData.append('role', role);

        const response = await fetch(API_BASE, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if(data.success) {
            msg.style.color = "#00ff00";
            msg.innerText = data.message;
            document.getElementById("signupForm").reset();
            
            // Reset role selection
            document.querySelectorAll(".role-option").forEach(el => {
                el.classList.remove("selected");
            });
            
            setTimeout(() => showLogin(), 2000);
        } else {
            msg.style.color = "#ff3333";
            msg.innerText = data.message;
        }
    } catch(error) {
        console.error('Signup error:', error);
        msg.style.color = "#ff3333";
        msg.innerText = "❌ Signup failed! Try again.";
    }
});

// LOGIN with PHP backend
document.getElementById("loginForm")?.addEventListener("submit", async function(e){
    e.preventDefault();

    let username = document.getElementById("loginUser").value;
    let password = document.getElementById("loginPass").value;
    let msg = document.getElementById("loginMsg");

    if(!username || !password){
        msg.style.color = "#ff3333";
        msg.innerText = "❌ Please enter username and password!";
        return;
    }

    try {
        const formData = new FormData();
        formData.append('action', 'login');
        formData.append('username', username);
        formData.append('password', password);

        const response = await fetch(API_BASE, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if(data.success) {
            msg.style.color = "#00ff00";
            msg.innerText = data.message;
            
            // Store user in localStorage
            localStorage.setItem("currentUser", JSON.stringify(data.user));
            
            setTimeout(() => {
                // Show dashboard
                document.getElementById("authPage").classList.remove("active");
                document.getElementById("dashboardPage").classList.add("active");
                
                // Initialize dashboard with proper role-based view
                initializeDashboard(data.user);
            }, 1500);
        } else {
            msg.style.color = "#ff3333";
            msg.innerText = data.message;
        }
    } catch(error) {
        console.error('Login error:', error);
        msg.style.color = "#ff3333";
        msg.innerText = "❌ Login failed! Try again.";
    }
});

// ========== DASHBOARD INITIALIZATION ==========
function initializeDashboard(user){
    // Set user info
    document.getElementById("currentUser").innerText = user.fname + " " + user.lname;
    document.getElementById("topbarUser").innerText = user.fname + " " + user.lname;
    document.getElementById("roleDisplay").innerText = user.role.replace("_", " ").toUpperCase();
    
    let roleDisplay = document.getElementById("roleDisplay");
    roleDisplay.classList.remove("admin", "creator", "respondent");
    
    // Hide all menus first
    document.getElementById("respondentMenu").classList.add("hidden");
    document.getElementById("creatorMenu").classList.add("hidden");
    document.getElementById("adminMenu").classList.add("hidden");
    
    // Hide all sections
    document.querySelectorAll(".section").forEach(sec => sec.classList.remove("active"));
    
    // Show appropriate menu and section based on role
    if(user.role === "respondent"){
        roleDisplay.classList.add("respondent");
        document.getElementById("badgeDisplay").innerText = "USER";
        document.getElementById("respondentMenu").classList.remove("hidden");
        document.getElementById("forms").classList.add("active");
        document.getElementById("pageTitle").innerText = "📝 Available Forms";
        loadRespondentForms(user.id);
    }
    else if(user.role === "form_creator"){
        roleDisplay.classList.add("creator");
        document.getElementById("badgeDisplay").innerText = "CREATOR";
        document.getElementById("creatorMenu").classList.remove("hidden");
        document.getElementById("dashboard").classList.add("active");
        document.getElementById("pageTitle").innerText = "📈 Creator Dashboard";
        loadCreatorDashboard(user.id);
    }
    else if(user.role === "admin"){
        roleDisplay.classList.add("admin");
        document.getElementById("badgeDisplay").innerText = "ADMIN";
        document.getElementById("adminMenu").classList.remove("hidden");
        document.getElementById("admin-dashboard").classList.add("active");
        document.getElementById("pageTitle").innerText = "🛡️ Admin Dashboard";
        loadAdminDashboard();
    }
}

function showSection(sectionId){
    // Hide all sections
    document.querySelectorAll(".section").forEach(sec => sec.classList.remove("active"));
    
    // Show selected section
    document.getElementById(sectionId).classList.add("active");
    
    // Update page title
    let titles = {
        "forms": "📝 Available Forms",
        "responses": "📊 My Responses",
        "templates": "🎨 Templates",
        "dashboard": "📈 Creator Dashboard",
        "builder": "➕ Create Form",
        "myforms": "📄 My Forms",
        "formresponses": "📊 Form Responses",
        "settings": "⚙️ Settings"
    };
    document.getElementById("pageTitle").innerText = titles[sectionId] || "Dashboard";
}

function showAdminSection(sectionId){
    // Hide all sections
    document.querySelectorAll(".section").forEach(sec => sec.classList.remove("active"));
    
    // Show selected section
    document.getElementById(sectionId).classList.add("active");
    
    // Update page title
    let titles = {
        "admin-dashboard": "🛡️ Admin Dashboard",
        "analytics": "📉 Analytics",
        "reports": "📋 Reports",
        "users": "👥 User Management",
        "roles": "🔐 Roles",
        "activity": "📍 Activity",
        "allforms": "📄 All Forms",
        "responses-admin": "📊 Responses",
        "moderation": "🔍 Moderation",
        "settings-admin": "⚙️ Settings",
        "security": "🛡️ Security",
        "logs": "📝 Logs"
    };
    document.getElementById("pageTitle").innerText = titles[sectionId] || "Admin";
}

async function logout(){
    if(confirm("Sure you want to logout?")){
        try {
            const formData = new FormData();
            formData.append('action', 'logout');

            await fetch(API_BASE, {
                method: 'POST',
                body: formData
            });

            localStorage.removeItem("currentUser");
            
            document.getElementById("signupForm").reset();
            document.getElementById("loginForm").reset();
            
            document.getElementById("dashboardPage").classList.remove("active");
            document.getElementById("authPage").classList.add("active");
            
            showSignup();
        } catch(error) {
            console.error('Logout error:', error);
        }
    }
}

// ========== LOAD DATA FROM DATABASE ==========

async function loadRespondentForms(userId) {
    try {
        const formData = new FormData();
        formData.append('action', 'get_available_forms');
        formData.append('user_id', userId);

        const response = await fetch(DASHBOARD_API, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if(data.success) {
            let tbody = document.querySelector("#forms .admin-table tbody") || 
                       document.querySelector(".admin-table tbody");
            tbody.innerHTML = "";
            
            if(data.forms.length > 0) {
                data.forms.forEach(form => {
                    let row = tbody.insertRow();
                    row.innerHTML = `
                        <td>${form.title}</td>
                        <td>${form.creator_name}</td>
                        <td><span class="status-badge status-active">✓ ${form.status}</span></td>
                        <td><button class="btn btn-sm btn-primary" onclick="fillForm(${form.id})">Fill Form</button></td>
                    `;
                });
            } else {
                tbody.innerHTML = "<tr><td colspan='4' style='text-align:center; color: #aaa;'>No forms available</td></tr>";
            }
        }
    } catch(error) {
        console.error('Load forms error:', error);
    }
}

async function loadCreatorDashboard(userId) {
    try {
        const formData = new FormData();
        formData.append('action', 'get_creator_stats');
        formData.append('user_id', userId);

        const response = await fetch(DASHBOARD_API, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if(data.success) {
            document.querySelectorAll(".stat-card .number").forEach((el, index) => {
                const stats = [
                    data.stats.total_forms,
                    data.stats.total_responses,
                    data.stats.active_forms,
                    data.stats.this_month_responses
                ];
                el.innerText = stats[index] || 0;
            });
        }
    } catch(error) {
        console.error('Load creator dashboard error:', error);
    }
}

async function loadAdminDashboard() {
    try {
        const formData = new FormData();
        formData.append('action', 'get_admin_stats');

        const response = await fetch(DASHBOARD_API, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if(data.success) {
            document.querySelectorAll("#admin-dashboard .stat-card .number").forEach((el, index) => {
                const stats = [
                    data.stats.total_users,
                    data.stats.active_forms,
                    data.stats.pending_items,
                    data.stats.alerts
                ];
                el.innerText = stats[index] || 0;
            });
        }
        
        loadAdminUsers();
    } catch(error) {
        console.error('Load admin dashboard error:', error);
    }
}

async function loadAdminUsers(){
    try {
        const formData = new FormData();
        formData.append('action', 'get_all_users');

        const response = await fetch(DASHBOARD_API, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if(data.success) {
            let tbody = document.getElementById("usersTable");
            tbody.innerHTML = "";
            
            data.users.forEach((user, index) => {
                let row = tbody.insertRow();
                row.innerHTML = `
                    <td>#${String(index + 1).padStart(3, '0')}</td>
                    <td>${user.fname} ${user.lname}</td>
                    <td>${user.email}</td>
                    <td><strong>${user.role.replace("_", " ").toUpperCase()}</strong></td>
                    <td><span class="status-badge status-active">✓ Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-primary">Edit</button>
                        <button class="btn btn-sm btn-danger">Block</button>
                    </td>
                `;
            });
        }
    } catch(error) {
        console.error('Load admin users error:', error);
    }
}

// ========== FORM BUILDER ==========

let draggedElement = null;

function dragStart(e){
    draggedElement = e.target;
    e.dataTransfer.effectAllowed = "copy";
}

function allowDrop(e){
    e.preventDefault();
}

function drop(e){
    e.preventDefault();
    
    let canvas = document.getElementById("formCanvas");
    let fieldType = draggedElement.dataset.type;
    
    let emptyMsg = document.getElementById("canvasEmpty");
    if(emptyMsg) emptyMsg.remove();
    
    let element = document.createElement("div");
    element.className = "form-element";
    
    let removeBtn = document.createElement("button");
    removeBtn.type = "button";
    removeBtn.className = "remove-element";
    removeBtn.innerText = "✕";
    removeBtn.onclick = function(){ element.remove(); };
    
    element.appendChild(removeBtn);

    // Text Fields
    if(fieldType === "name"){
        let label = document.createElement("label");
        label.innerText = "Full Name";
        let input = document.createElement("input");
        input.type = "text";
        input.placeholder = "Enter your full name";
        element.appendChild(label);
        element.appendChild(input);
    }
    else if(fieldType === "fathername"){
        let label = document.createElement("label");
        label.innerText = "Father's Name";
        let input = document.createElement("input");
        input.type = "text";
        input.placeholder = "Enter father's name";
        element.appendChild(label);
        element.appendChild(input);
    }
    else if(fieldType === "age"){
        let label = document.createElement("label");
        label.innerText = "Age";
        let input = document.createElement("input");
        input.type = "number";
        input.placeholder = "Enter your age";
        element.appendChild(label);
        element.appendChild(input);
    }
    else if(fieldType === "dob"){
        let label = document.createElement("label");
        label.innerText = "Date of Birth";
        let input = document.createElement("input");
        input.type = "date";
        element.appendChild(label);
        element.appendChild(input);
    }
    else if(fieldType === "cnic"){
        let label = document.createElement("label");
        label.innerText = "CNIC Number";
        let input = document.createElement("input");
        input.type = "text";
        input.placeholder = "Enter CNIC number";
        element.appendChild(label);
        element.appendChild(input);
    }
    else if(fieldType === "phone"){
        let label = document.createElement("label");
        label.innerText = "Phone Number";
        let input = document.createElement("input");
        input.type = "tel";
        input.placeholder = "Enter phone number";
        element.appendChild(label);
        element.appendChild(input);
    }
    else if(fieldType === "email"){
        let label = document.createElement("label");
        label.innerText = "Email Address";
        let input = document.createElement("input");
        input.type = "email";
        input.placeholder = "Enter email address";
        element.appendChild(label);
        element.appendChild(input);
    }
    else if(fieldType === "education"){
        let label = document.createElement("label");
        label.innerText = "Education";
        let select = document.createElement("select");
        select.innerHTML = `
            <option>Select Education Level</option>
            <option>Primary</option>
            <option>Secondary</option>
            <option>Intermediate</option>
            <option>Bachelor</option>
            <option>Master</option>
            <option>PhD</option>
        `;
        element.appendChild(label);
        element.appendChild(select);
    }
    else if(fieldType === "address"){
        let label = document.createElement("label");
        label.innerText = "Address";
        let textarea = document.createElement("textarea");
        textarea.placeholder = "Enter your address";
        textarea.style.height = "70px";
        element.appendChild(label);
        element.appendChild(textarea);
    }
    // Checkboxes
    else if(fieldType === "survey_questions"){
        let label = document.createElement("label");
        label.innerText = "Survey Questions (Select all that apply)";
        element.appendChild(label);
        
        let questions = [
            "Very Satisfied",
            "Satisfied",
            "Neutral",
            "Dissatisfied",
            "Very Dissatisfied"
        ];
        
        let container = document.createElement("div");
        container.className = "checkbox-group";
        
        questions.forEach(q => {
            let item = document.createElement("div");
            item.className = "checkbox-item";
            item.innerHTML = `
                <input type="checkbox" id="q_${Math.random()}">
                <label>${q}</label>
            `;
            container.appendChild(item);
        });
        element.appendChild(container);
    }
    else if(fieldType === "feedback_questions"){
        let label = document.createElement("label");
        label.innerText = "Feedback Questions";
        element.appendChild(label);
        
        let questions = [
            "Product Quality",
            "Customer Service",
            "Delivery Time",
            "Value for Money",
            "Overall Experience"
        ];
        
        let container = document.createElement("div");
        container.className = "checkbox-group";
        
        questions.forEach(q => {
            let item = document.createElement("div");
            item.className = "checkbox-item";
            item.innerHTML = `
                <input type="checkbox" id="fb_${Math.random()}">
                <label>${q}</label>
            `;
            container.appendChild(item);
        });
        element.appendChild(container);
    }
    else if(fieldType === "custom_checkbox"){
        let label = document.createElement("label");
        label.innerText = "Add Custom Questions";
        element.appendChild(label);
        
        let input = document.createElement("input");
        input.type = "text";
        input.placeholder = "Enter question (comma separated for multiple options)";
        element.appendChild(input);
        
        let addBtn = document.createElement("button");
        addBtn.type = "button";
        addBtn.className = "btn btn-sm btn-primary";
        addBtn.innerText = "➕ Add Questions";
        addBtn.onclick = function(e){
            e.preventDefault();
            let text = input.value;
            if(text){
                let options = text.split(',').map(o => o.trim());
                input.style.display = "none";
                addBtn.style.display = "none";
                
                let container = document.createElement("div");
                container.className = "checkbox-group";
                
                options.forEach(opt => {
                    let item = document.createElement("div");
                    item.className = "checkbox-item";
                    item.innerHTML = `
                        <input type="checkbox" id="custom_${Math.random()}">
                        <label>${opt}</label>
                    `;
                    container.appendChild(item);
                });
                element.appendChild(container);
            }
        };
        element.appendChild(addBtn);
    }
    // Radio Buttons
    else if(fieldType === "gender"){

    let label = document.createElement("label");
    label.innerText = "Gender";
    element.appendChild(label);

    let container = document.createElement("div");
    container.className = "radio-group";

    // SAME name for whole group
    let groupName = "gender_" + Date.now();

    ["Male", "Female", "Other"].forEach(opt => {

        let item = document.createElement("div");
        item.className = "radio-item";

        item.innerHTML = `
            <input type="radio" name="${groupName}" value="${opt}">
            <label>${opt}</label>
        `;

        container.appendChild(item);
    });

    element.appendChild(container);
}
    else if(fieldType === "experience"){

    let label = document.createElement("label");
    label.innerText = "Experience Level";
    element.appendChild(label);

    let container = document.createElement("div");
    container.className = "radio-group";

    let groupName = "experience_" + Date.now();

    ["Fresher", "1-2 Years", "2-5 Years", "5-10 Years", "10+ Years"].forEach(opt => {

        let item = document.createElement("div");
        item.className = "radio-item";

        item.innerHTML = `
            <input type="radio" name="${groupName}" value="${opt}">
            <label>${opt}</label>
        `;

        container.appendChild(item);
    });

    element.appendChild(container);
}
    else if(fieldType === "custom_radio"){
        let label = document.createElement("label");
        label.innerText = "Add Custom Options";
        element.appendChild(label);
        
        let input = document.createElement("input");
        input.type = "text";
        input.placeholder = "Enter options (comma separated)";
        element.appendChild(input);
        
        let addBtn = document.createElement("button");
        addBtn.type = "button";
        addBtn.className = "btn btn-sm btn-primary";
        addBtn.innerText = "➕ Add Options";
        addBtn.onclick = function(e){
            e.preventDefault();
            let text = input.value;
            if(text){
                let options = text.split(',').map(o => o.trim());
                input.style.display = "none";
                addBtn.style.display = "none";
                
                let container = document.createElement("div");
                container.className = "radio-group";
                
                options.forEach(opt => {
                    let item = document.createElement("div");
                    item.className = "radio-item";
                    item.innerHTML = `
                        <input type="radio" name="custom_${Math.random()}" value="${opt}">
                        <label>${opt}</label>
                    `;
                    container.appendChild(item);
                });
                element.appendChild(container);
            }
        };
        element.appendChild(addBtn);
    }

    canvas.appendChild(element);
}

async function saveForm(){
    let formName = document.getElementById("formName").value;
    let formDesc = document.getElementById("formDesc").value;
    let currentUser = JSON.parse(localStorage.getItem("currentUser"));
    
    if(!formName){
        alert("❌ Enter form name!");
        return;
    }

    try {
        const formData = new FormData();
        formData.append('action', 'save_form');
        formData.append('title', formName);
        formData.append('description', formDesc);
        formData.append('user_id', currentUser.id);
        formData.append('fields', JSON.stringify(getFormFields()));

        const response = await fetch(DASHBOARD_API, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if(data.success) {
            alert("✅ Form saved successfully!");
            document.getElementById("formName").value = "";
            document.getElementById("formDesc").value = "";
            document.getElementById("formCanvas").innerHTML = '<div class="canvas-empty" id="canvasEmpty">🎯 Drag fields here</div>';
        } else {
            alert("❌ Failed to save form!");
        }
    } catch(error) {
        console.error('Save form error:', error);
        alert("❌ Error saving form!");
    }
}

function getFormFields(){
    let fields = [];
    document.querySelectorAll(".form-element").forEach(el => {
        let fieldData = {};
        let label = el.querySelector("label");
        if(label) {
            fieldData.label = label.innerText;
            fieldData.type = el.querySelector("input")?.type || el.querySelector("select")?.tagName || "textarea";
        }
        fields.push(fieldData);
    });
    return fields;
}

// Update time
function updateAdminTime(){
    let now = new Date();
    document.getElementById('admin-time').textContent = now.toLocaleTimeString('en-US', {hour: '2-digit', minute:'2-digit'});
}

setInterval(updateAdminTime, 1000);

// Auto-load user on refresh
window.addEventListener("load", async function(){
    let currentUser = JSON.parse(localStorage.getItem("currentUser"));
    if(currentUser){
        // Verify session with server
        try {
            const formData = new FormData();
            formData.append('action', 'check_session');

            const response = await fetch(API_BASE, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if(data.success) {
                document.getElementById("authPage").classList.remove("active");
                document.getElementById("dashboardPage").classList.add("active");
                initializeDashboard(currentUser);
            } else {
                localStorage.removeItem("currentUser");
                showSignup();
            }
        } catch(error) {
            console.error('Session check error:', error);
        }
    }
});