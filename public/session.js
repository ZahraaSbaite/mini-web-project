// sessions.js — Complete session management with Teacher Selection

// Course details for info display
const courseDetails = {
    "data-structures": "Learn trees, graphs, and algorithms.",
    "algorithms": "Master sorting, searching, and dynamic programming.",
    "networking": "Understand TCP/IP, HTTP, and network protocols.",
    "database-systems": "Design and query relational databases.",
    "operating-systems": "Processes, threads, memory, and file systems.",
    "computer-networks": "LAN, WAN, routing, and network security.",
    "software-engineering": "Agile, testing, and system design.",
    "web-development": "HTML, CSS, JavaScript, and modern frameworks.",
    "machine-learning": "Supervised/unsupervised learning and neural networks.",
    "cybersecurity": "Encryption, firewalls, penetration testing, and ethics.",
    "programming-languages": "Compare Python, Java, C++, and functional paradigms.",
    "computer-architecture": "CPU design, pipelining, caches, and assembly."
};

// Utility: Format course name for display
function formatCourseName(key) {
    if (!key) return '';
    return key
        .replace(/-/g, ' ')
        .replace(/\b\w/g, char => char.toUpperCase());
}

// Save all sessions to localStorage
function saveSessions(sessions) {
    localStorage.setItem('studyingSessions', JSON.stringify(sessions));
}

// Get all sessions from localStorage
function getSessions() {
    try {
        return JSON.parse(localStorage.getItem('studyingSessions') || '[]');
    } catch (e) {
        console.warn('Corrupted session data. Resetting.');
        localStorage.removeItem('studyingSessions');
        return [];
    }
}

// Get sessions for CURRENT STUDENT only
function getUserSessions() {
    const user = getCurrentUser(); 
    if (!user) return [];
    return getSessions().filter(s => s.studentEmail === user.email);
}

// Get ALL pending sessions (for teachers)
function getAllPendingSessions() {
    return getSessions().filter(s => s.status === 'Pending');
}

// ✅ UPDATED: Student books a session including Teacher
function bookSession(course, date, teacher) {
    const user = getCurrentUser();
    if (!user || user.role !== 'student') {
        console.error('❌ Only students can book sessions');
        return false;
    }

    const sessions = getSessions();
    const newSession = {
        id: Date.now().toString(),
        studentEmail: user.email,
        studentName: user.name,
        course: course,
        date: date,
        teacher: teacher,                // ✅ New Field
        status: 'Pending',
        createdAt: new Date().toISOString()
    };

    sessions.push(newSession);
    saveSessions(sessions);
    console.log('✅ Session booked:', newSession);
    return true;
}

// Teacher accepts a session
function acceptSession(id) {
    const sessions = getSessions();
    const session = sessions.find(s => s.id === id);
    if (session && session.status === 'Pending') {
        session.status = 'Accepted';
        session.teacherEmail = getCurrentUser()?.email;
        saveSessions(sessions);
        return true;
    }
    return false;
}

// Teacher rejects a session
function rejectSession(id) {
    const sessions = getSessions();
    const session = sessions.find(s => s.id === id);
    if (session && session.status === 'Pending') {
        session.status = 'Rejected';
        session.teacherEmail = getCurrentUser()?.email;
        saveSessions(sessions);
        return true;
    }
    return false;
}

// ✅ UPDATED: Update session (includes teacher)
function updateSession(id, course, date, teacher) {
    const user = getCurrentUser();
    const sessions = getSessions();
    const index = sessions.findIndex(s => 
        s.id === id && 
        s.studentEmail === user.email && 
        s.status === 'Pending'
    );
    
    if (index === -1) {
        console.error('❌ Cannot update: session not found or not pending');
        return false;
    }

    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const selectedDate = new Date(date);
    selectedDate.setHours(0, 0, 0, 0);

    if (selectedDate < today) {
        alert('❌ Cannot update session to a past date.');
        return false;
    }

    sessions[index].course = course;
    sessions[index].date = date;
    sessions[index].teacher = teacher;   // ✅ Update teacher
    sessions[index].status = 'Pending'; 
    saveSessions(sessions);
    return true;
}

// Delete session
function deleteSession(id) {
    const user = getCurrentUser();
    const sessions = getSessions().filter(s => 
        !(s.id === id && s.studentEmail === user.email && s.status === 'Pending')
    );
    saveSessions(sessions);
}

// Auto-mark past sessions as "Expired"
function updateSessionStatuses() {
    const sessions = getSessions();
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    let updated = false;
    
    for (const session of sessions) {
        if (session.status === 'Pending' || session.status === 'Accepted') {
            const sessionDate = new Date(session.date);
            sessionDate.setHours(0, 0, 0, 0);
            
            if (sessionDate < today) {
                session.status = 'Expired';
                updated = true;
            }
        }
    }
    
    if (updated) {
        saveSessions(sessions);
    }
}

// Set up course info listeners
function setupCourseInfo() {
    const courseSelect = document.getElementById('course');
    const courseInfo = document.getElementById('course-info');
    if (courseSelect && courseInfo) {
        const updateInfo = () => {
            courseInfo.textContent = courseDetails[courseSelect.value] || '';
        };
        updateInfo();
        courseSelect.addEventListener('change', updateInfo);
    }

    const courseUpdate = document.getElementById('course_update');
    const courseInfoUpdate = document.getElementById('course-info-update');
    if (courseUpdate && courseInfoUpdate) {
        const updateInfo = () => {
            courseInfoUpdate.textContent = courseDetails[courseUpdate.value] || '';
        };
        updateInfo();
        courseUpdate.addEventListener('change', updateInfo);
    }
}

// ✅ UPDATED: Render student table with Teacher column
function renderUserSessions(containerId = 'sessions-container') {
    const container = document.getElementById(containerId);
    if (!container) return;

    const sessions = getUserSessions();

    if (sessions.length === 0) {
        container.innerHTML = '<p>You have no booked sessions.</p>';
        return;
    }

    let html = `
        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Teacher</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
    `;

    sessions.forEach(session => {
        const isPending = session.status === 'Pending';
        const isExpired = session.status === 'Expired';
        html += `
            <tr class="${isExpired ? 'status-expired' : ''}">
                <td>${formatCourseName(session.course)}</td>
                <td>${session.teacher || 'Not Assigned'}</td>
                <td>${session.date}</td>
                <td>${session.status}</td>
                <td>
                    ${isPending ? 
                        `<button onclick="openUpdateModal('${session.id}', '${session.course}', '${session.date}', '${session.teacher}')">Update</button>` : 
                        '<span>—</span>'
                    }
                    ${isPending ? 
                        `<button class="delete-btn" onclick="handleDelete('${session.id}')">Delete</button>` : 
                        '<span>—</span>'
                    }
                </td>
            </tr>
        `;
    });

    html += `</tbody></table>`;
    container.innerHTML = html;
}

// ✅ UPDATED: Render teacher table with Teacher column (to see who was requested)
function renderPendingSessions(containerId = 'sessions-container') {
    const container = document.getElementById(containerId);
    if (!container) return;

    const sessions = getAllPendingSessions();

    if (sessions.length === 0) {
        container.innerHTML = '<p>No pending sessions from students.</p>';
        return;
    }

    let html = `
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Requested Teacher</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
    `;

    sessions.forEach(session => {
        html += `
            <tr>
                <td>${session.studentName || 'Unknown'}</td>
                <td>${formatCourseName(session.course)}</td>
                <td>${session.teacher || 'Any'}</td>
                <td>${session.date}</td>
                <td>
                    <button onclick="acceptSessionUI('${session.id}')">Accept</button>
                    <button class="delete-btn" onclick="rejectSessionUI('${session.id}')">Reject</button>
                </td>
            </tr>
        `;
    });

    html += `</tbody></table>`;
    container.innerHTML = html;
}

// Event handlers
function handleDelete(id) {
    if (confirm('Are you sure you want to delete this session?')) {
        deleteSession(id);
        renderUserSessions();
        alert('Session deleted successfully.');
    }
}

// ✅ UPDATED: Open Modal includes teacher value
function openUpdateModal(id, course, date, teacher) {
    document.getElementById('session-id-update').value = id;
    document.getElementById('course_update').value = course;
    document.getElementById('date_update').value = date;
    
    // Ensure you have an element with id 'teacher_update' in your HTML modal
    const teacherSelect = document.getElementById('teacher_update');
    if (teacherSelect) teacherSelect.value = teacher;

    const info = document.getElementById('course-info-update');
    if (info) info.textContent = courseDetails[course] || '';
    document.getElementById('update-modal').style.display = 'block';
}

function closeUpdateModal() {
    document.getElementById('update-modal').style.display = 'none';
}

function acceptSessionUI(id) {
    if (acceptSession(id)) {
        renderPendingSessions();
        alert('✅ Session accepted!');
    } else {
        alert('❌ Failed to accept session.');
    }
}

function rejectSessionUI(id) {
    if (rejectSession(id)) {
        renderPendingSessions();
        alert('🗑️ Session rejected.');
    } else {
        alert('❌ Failed to reject session.');
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function () {
    if (typeof localStorage === 'undefined') {
        alert('❌ Your browser does not support localStorage.');
        return;
    }

    if (
        document.getElementById('bookForm') || 
        document.getElementById('sessions-container') ||
        document.getElementById('sessions-list')
    ) {
        updateSessionStatuses();
        setupCourseInfo();
        
        if (document.getElementById('sessions-container')) {
            if (typeof isTeacher === 'function' && isTeacher()) {
                renderPendingSessions();
            } else if (typeof isStudent === 'function' && isStudent()) {
                renderUserSessions();
            }
        }
    }
});

// Expose functions globally
window.handleDelete = handleDelete;
window.openUpdateModal = openUpdateModal;
window.closeUpdateModal = closeUpdateModal;
window.acceptSessionUI = acceptSessionUI;
window.rejectSessionUI = rejectSessionUI;
window.renderUserSessions = renderUserSessions;
window.renderPendingSessions = renderPendingSessions;
window.bookSession = bookSession;
window.updateSession = updateSession;
window.deleteSession = deleteSession;