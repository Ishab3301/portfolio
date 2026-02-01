// 🕒 Clock update
function updateClock() {
    const now = new Date();
    const hours = now.getHours();
    const minutes = now.getMinutes().toString().padStart(2, "0");
    const suffix = hours >= 12 ? "PM" : "AM";
    const hour12 = ((hours + 11) % 12 + 1);
    document.getElementById("clock").textContent = `${hour12}:${minutes} ${suffix}`;
}
setInterval(updateClock, 1000);
updateClock();

// 🎬 Start Menu toggle
const startBtn = document.getElementById("start-button");
const startMenu = document.getElementById("start-menu");

startBtn.addEventListener("click", () => {
    startMenu.classList.toggle("hidden");
});
document.addEventListener("click", (e) => {
    if (!startMenu.contains(e.target) && !startBtn.contains(e.target)) {
        startMenu.classList.add("hidden");
    }
});

// 🖱 Handle icon/start menu clicks
document.querySelectorAll('[data-window]').forEach(el => {
    el.addEventListener("dblclick", () => openWindow(el.dataset.window));
    el.addEventListener("click", () => openWindow(el.dataset.window));
});

// 🔲 Window management
let highestZ = 10000;

function bringToFront(el) {
    highestZ++;
    el.style.zIndex = highestZ;
}

function makeDraggable(el) {
    const titleBar = el.querySelector('.title-bar');
    let offsetX, offsetY, startX, startY;
    let isDragging = false;

    titleBar.addEventListener('mousedown', (e) => {
        e.preventDefault();
        isDragging = true;
        startX = e.clientX;
        startY = e.clientY;

        const rect = el.getBoundingClientRect();
        offsetX = startX - rect.left;
        offsetY = startY - rect.top;

        bringToFront(el);
    });

    window.addEventListener('mouseup', () => {
        isDragging = false;
    });

    window.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        let newX = e.clientX - offsetX;
        let newY = e.clientY - offsetY;

        const winWidth = el.offsetWidth;
        const winHeight = el.offsetHeight;
        const maxX = window.innerWidth - winWidth;
        const maxY = window.innerHeight - winHeight - 35;

        newX = Math.min(Math.max(0, newX), maxX);
        newY = Math.min(Math.max(0, newY), maxY);

        el.style.left = newX + 'px';
        el.style.top = newY + 'px';
    });
}

function addResizeHandle(el) {
    const resizer = document.createElement('div');
    resizer.className = 'resize-handle';
    el.appendChild(resizer);

    let isResizing = false;
    let startWidth, startHeight, startX, startY;

    resizer.addEventListener('mousedown', (e) => {
        e.preventDefault();
        isResizing = true;
        startX = e.clientX;
        startY = e.clientY;
        startWidth = el.offsetWidth;
        startHeight = el.offsetHeight;

        bringToFront(el);
    });

    window.addEventListener('mousemove', (e) => {
        if (!isResizing) return;
        const newWidth = Math.max(700, startWidth + e.clientX - startX);
        const newHeight = Math.max(500, startHeight + e.clientY - startY);

        el.style.width = newWidth + 'px';
        el.style.height = newHeight + 'px';
    });

    window.addEventListener('mouseup', () => {
        isResizing = false;
    });
}

// 🚩 SET YOUR PROJECT BASE PATH HERE
const basePath = '/Portfolio'; // e.g. '/Portfolio', or '' if at root

// 📂 Open window with PHP iframe
function openWindow(windowName) {
    const container = document.getElementById("window-container");

    if (document.getElementById(`window-${windowName}`)) {
        bringToFront(document.getElementById(`window-${windowName}`));
        return;
    }

    const win = document.createElement("div");
    win.className = "window";
    win.id = `window-${windowName}`;

    // Use absolute paths relative to basePath
    let iframeSrc = (windowName === "admin-dashboard")
        ? `${basePath}/admin/admin_dashboard.php`
        : `${basePath}/windows/${windowName}.php`;

    win.innerHTML = `
        <div class="title-bar">
            <span>${windowName.charAt(0).toUpperCase() + windowName.slice(1)}</span>
            <button aria-label="Close window" title="Close">✕</button>
        </div>
        <iframe src="${iframeSrc}" loading="lazy"></iframe>
    `;

    win.style.width = '700px';
    win.style.height = '500px';

    container.appendChild(win);

    win.querySelector('button').addEventListener('click', () => {
        container.removeChild(win);
    });

    makeDraggable(win);
    addResizeHandle(win);
    bringToFront(win);
}

// ✨ Notification system
function showNotification(title, message = '', duration = 5000) {
    const container = document.getElementById('notification-area');

    const note = document.createElement('div');
    note.className = 'notification';
    note.innerHTML = `
        <div class="title">${title}</div>
        <div class="message">${message}</div>
        <div class="close-btn">✕</div>
    `;

    note.querySelector('.close-btn').addEventListener('click', () => {
        fadeOut(note);
    });

    container.appendChild(note);
    setTimeout(() => fadeOut(note), duration);
}

function fadeOut(element) {
    element.classList.add('fade-out');
    setTimeout(() => {
        if (element && element.parentElement) {
            element.remove();
        }
    }, 600);
}

// 🚀 Show welcome
window.addEventListener("load", () => {
    setTimeout(() => {
        showNotification("👋 Hi, I'm Ishab. (Cool Dude)");
    }, 3000);

    if (sessionStorage.getItem('restarted') === 'true') {
        showNotification('🔁 Restarted', 'System restarted successfully.');
        sessionStorage.removeItem('restarted');
    }
});

// 🎮 Start menu links
document.getElementById('admin-login').addEventListener('click', () => {
    openWindow('admin-login');
    startMenu.classList.add('hidden');
});
document.getElementById('my-profile').addEventListener('click', () => {
    openWindow('profile');
    startMenu.classList.add('hidden');
});
document.getElementById('restart').addEventListener('click', () => {
    startMenu.classList.add('hidden');
    sessionStorage.setItem('restarted', 'true');
    location.reload();
});
document.getElementById('shutdown').addEventListener('click', () => {
    startMenu.classList.add('hidden');
    if (document.getElementById('shutdown-message')) return;
    const modal = document.createElement('div');
    modal.id = 'shutdown-message';
    modal.textContent = "Haha Very Funny Trying to close other's retro portfolio! 😄\n\n(Click to close)";
    modal.addEventListener('click', () => modal.remove());
    document.body.appendChild(modal);
});

// 📝 Open admin dashboard from notepad
function openAdminDashboardFromNotepad() {
    const notepadWin = document.getElementById('window-notepad');
    if (notepadWin) notepadWin.remove();
    openWindow('admin-dashboard');
}
