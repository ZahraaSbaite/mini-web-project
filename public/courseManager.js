// coursesManager.js — Manage courses in localStorage

// Default courses (only used if none exist)
const DEFAULT_COURSES = {
    "data-structures": { name: "Data Structures", desc: "Learn trees, graphs, and algorithms.", category: "major" },
    "algorithms": { name: "Algorithms", desc: "Master sorting, searching, and dynamic programming.", category: "major" },
    "networking": { name: "Networking", desc: "Understand TCP/IP, HTTP, and network protocols.", category: "major" },
    "database-systems": { name: "Database Systems", desc: "Design and query relational databases.", category: "major" },
    "operating-systems": { name: "Operating Systems", desc: "Processes, threads, memory, and file systems.", category: "major" },
    "computer-networks": { name: "Computer Networks", desc: "LAN, WAN, routing, and network security.", category: "major" },
    "software-engineering": { name: "Software Engineering", desc: "Agile, testing, and system design.", category: "major" },
    "web-development": { name: "Web Development", desc: "HTML, CSS, JavaScript, and modern frameworks.", category: "major" },
    "machine-learning": { name: "Machine Learning", desc: "Supervised/unsupervised learning and neural networks.", category: "major" },
    "cybersecurity": { name: "Cybersecurity", desc: "Encryption, firewalls, penetration testing, and ethics.", category: "major" },
    "programming-languages": { name: "Programming Languages", desc: "Compare Python, Java, C++, and functional paradigms.", category: "major" },
    "computer-architecture": { name: "Computer Architecture", desc: "CPU design, pipelining, caches, and assembly.", category: "major" },
    "programming-fundamentals": { name: "Programming Fundamentals", desc: "Intro to programming logic, variables, loops, and functions.", category: "remedial" },
    "discrete-math": { name: "Discrete Mathematics", desc: "Logic, sets, relations, combinatorics, and graph theory.", category: "remedial" },
    "technical-writing": { name: "Technical Writing", desc: "Write clear documentation, reports, and project proposals.", category: "english" },
    "modern-arabic": { name: "Modern Standard Arabic", desc: "Master formal Arabic used in education and media.", category: "arabic" }
};

// Save courses to localStorage
function saveCourses(courses) {
    localStorage.setItem('courses', JSON.stringify(courses));
}

// Get courses (initialize if empty)
function getCourses() {
    const stored = localStorage.getItem('courses');
    if (!stored || stored === '[]' || stored === '{}') {
        saveCourses(DEFAULT_COURSES);
        return DEFAULT_COURSES;
    }
    return JSON.parse(stored);
}

// Add new course
function addCourse(id, name, desc, category) {
    const courses = getCourses();
    if (courses[id]) {
        alert('Course ID already exists!');
        return false;
    }
    courses[id] = { name, desc, category };
    saveCourses(courses);
    return true;
}

// Update course
function updateCourse(id, name, desc, category) {
    const courses = getCourses();
    if (!courses[id]) return false;
    courses[id] = { name, desc, category };
    saveCourses(courses);
    return true;
}

// Delete course
function deleteCourse(id) {
    const courses = getCourses();
    if (!courses[id]) return false;
    delete courses[id];
    saveCourses(courses);
    return true;
}

// Render courses table
function renderCoursesTable() {
    const container = document.getElementById('coursesTable');
    if (!container) return;

    const courses = getCourses();
    const courseList = Object.entries(courses).map(([id, data]) => ({ id, ...data }));

    if (courseList.length === 0) {
        container.innerHTML = '<p>No courses found.</p>';
        return;
    }

    let html = `
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
    `;

    courseList.forEach(course => {
        html += `
            <tr>
                <td><code>${course.id}</code></td>
                <td>${course.name}</td>
                <td>${categoryLabel(course.category)}</td>
                <td>
                    <button onclick="openEditModal('${course.id}', '${course.name.replace(/'/g, "\\'")}', '${course.desc.replace(/'/g, "\\'")}', '${course.category}')">Edit</button>
                    <button class="delete-btn" onclick="handleDeleteCourse('${course.id}')">Delete</button>
                </td>
            </tr>
        `;
    });

    html += `</tbody></table>`;
    container.innerHTML = html;
}

// Helper: Get readable category name
function categoryLabel(cat) {
    const labels = {
        major: 'Major',
        remedial: 'Remedial',
        english: 'English',
        arabic: 'Arabic'
    };
    return labels[cat] || cat;
}

// Event Handlers
function handleAddCourse(e) {
    e.preventDefault();
    const id = document.getElementById('courseId').value.trim().toLowerCase().replace(/\s+/g, '-');
    const name = document.getElementById('courseName').value;
    const desc = document.getElementById('courseDesc').value;
    const category = document.getElementById('courseCategory').value;

    if (!id || !/^[a-z0-9-]+$/.test(id)) {
        alert('Course ID must contain only lowercase letters, numbers, and hyphens.');
        return;
    }

    if (addCourse(id, name, desc, category)) {
        document.getElementById('addCourseForm').reset();
        renderCoursesTable();
        alert('✅ Course added successfully!');
    }
}

function handleEditCourse(e) {
    e.preventDefault();
    const id = document.getElementById('edit-course-id').value;
    const name = document.getElementById('edit-course-name').value;
    const desc = document.getElementById('edit-course-desc').value;
    const category = document.getElementById('edit-course-category').value;

    if (updateCourse(id, name, desc, category)) {
        closeEditModal();
        renderCoursesTable();
        alert('✅ Course updated!');
    }
}

function handleDeleteCourse(id) {
    if (confirm(`Delete course "${id}"? This cannot be undone.`)) {
        deleteCourse(id);
        renderCoursesTable();
        alert('🗑️ Course deleted.');
    }
}

function openEditModal(id, name, desc, category) {
    document.getElementById('edit-course-id').value = id;
    document.getElementById('edit-course-name').value = name;
    document.getElementById('edit-course-desc').value = desc;
    document.getElementById('edit-course-category').value = category;
    document.getElementById('edit-modal').style.display = 'block';
}

function closeEditModal() {
    document.getElementById('edit-modal').style.display = 'none';
}

// Load courses on page load
function loadCourses() {
    renderCoursesTable();
    document.getElementById('addCourseForm')?.addEventListener('submit', handleAddCourse);
    document.getElementById('editCourseForm')?.addEventListener('submit', handleEditCourse);

    // Close modal on outside click
    document.getElementById('edit-modal')?.addEventListener('click', (e) => {
        if (e.target.id === 'edit-modal') closeEditModal();
    });
}

// Expose globally
window.handleDeleteCourse = handleDeleteCourse;
window.openEditModal = openEditModal;
window.closeEditModal = closeEditModal;