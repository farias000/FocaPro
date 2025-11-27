// Estado inicial da aplicação
let appState = {
    currentMode: 'work',
    timeLeft: 25 * 60,
    totalTime: 25 * 60,
    isRunning: false,
    currentCycle: 1,
    totalCycles: 4,
    completedCycles: 0,
    completedPomodoros: 0,
    completedTasks: 0,
    streak: 0,
    timer: null,
    selectedTaskId: null,
    tasks: [],
    settings: {
        workTime: 25,
        shortBreak: 5,
        longBreak: 15,
        cycles: 4,
        sound: true,
        notifications: true,
        autoStart: false,
        backgroundSound: 'none'
    },
    onboardingStep: 0
};

// Áudios
const sounds = {
    tick: new Audio('https://www.soundjay.com/buttons/sounds/button-1.mp3'),
    complete: new Audio('https://www.soundjay.com/buttons/sounds/button-2.mp3'),
    background: {
        rain: new Audio('https://www.soundjay.com/nature/sounds/rain-01.mp3'),
        forest: new Audio('https://www.soundjay.com/nature/sounds/forest-01.mp3'),
        coffee: new Audio('https://www.soundjay.com/ambience/sounds/coffee-shop-01.mp3'),
        ocean: new Audio('https://www.soundjay.com/nature/sounds/ocean-waves-01.mp3')
    }
};

// Funções de inicialização
function initializeApp() {
    loadSettings();
    updateTimerDisplay();
    renderTasks();
    renderStats();
    if (!localStorage.getItem('onboardingCompleted')) {
        document.getElementById('onboarding').style.display = 'flex';
    }
}

// Funções do temporizador
function toggleTimer() {
    if (appState.isRunning) {
        clearInterval(appState.timer);
        appState.isRunning = false;
        document.getElementById('playPauseBtn').innerHTML = '<i class="fas fa-play"></i>';
    } else {
        appState.isRunning = true;
        document.getElementById('playPauseBtn').innerHTML = '<i class="fas fa-pause"></i>';
        appState.timer = setInterval(updateTimer, 1000);
    }
}

function updateTimer() {
    if (appState.timeLeft <= 0) {
        completeTimer();
        return;
    }
    appState.timeLeft--;
    updateTimerDisplay();
    if (appState.settings.sound) {
        sounds.tick.play();
    }
}

function updateTimerDisplay() {
    const minutes = Math.floor(appState.timeLeft / 60);
    const seconds = appState.timeLeft % 60;
    document.getElementById('timerTime').textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    const progress = ((appState.totalTime - appState.timeLeft) / appState.totalTime) * 360;
    document.getElementById('timerCircle').style.background = `conic-gradient(var(--primary-color) ${progress}deg, var(--bg-secondary) ${progress}deg)`;
}

function completeTimer() {
    clearInterval(appState.timer);
    appState.isRunning = false;
    document.getElementById('playPauseBtn').innerHTML = '<i class="fas fa-play"></i>';
    
    if (appState.settings.sound) {
        sounds.complete.play();
    }
    if (appState.settings.notifications) {
        showNotification(`${appState.currentMode === 'work' ? 'Trabalho' : 'Pausa'} concluído!`);
    }
    
    if (appState.currentMode === 'work') {
        appState.completedPomodoros++;
        appState.completedCycles++;
        updateTaskPomodoros();
        appState.streak++;
        if (appState.completedCycles >= appState.totalCycles) {
            setMode('longBreak');
            appState.completedCycles = 0;
            appState.currentCycle = 1;
        } else {
            setMode('shortBreak');
            appState.currentCycle++;
        }
    } else {
        setMode('work');
    }
    
    updateStats();
    saveSettings();
    if (appState.settings.autoStart) {
        toggleTimer();
    }
}

function resetTimer() {
    clearInterval(appState.timer);
    appState.isRunning = false;
    document.getElementById('playPauseBtn').innerHTML = '<i class="fas fa-play"></i>';
    setMode(appState.currentMode);
}

function skipTimer() {
    completeTimer();
}

function setMode(mode) {
    appState.currentMode = mode;
    document.getElementById('timerSection').className = `timer-section ${mode}`;
    document.getElementById('timerLabel').textContent = mode === 'work' ? 'TRABALHO' : mode === 'shortBreak' ? 'PAUSA CURTA' : 'PAUSA LONGA';
    
    const modeButtons = document.querySelectorAll('.mode-btn');
    modeButtons.forEach(btn => btn.classList.remove('active'));
    document.querySelector(`.mode-btn[onclick="setMode('${mode}')"]`).classList.add('active');
    
    appState.totalTime = appState.settings[mode === 'work' ? 'workTime' : mode === 'shortBreak' ? 'shortBreak' : 'longBreak'] * 60;
    appState.timeLeft = appState.totalTime;
    updateTimerDisplay();
}

// Funções de predefinições
function selectPreset(preset) {
    const presets = {
        classic: { workTime: 25, shortBreak: 5, longBreak: 15, cycles: 4 },
        intense: { workTime: 50, shortBreak: 10, longBreak: 30, cycles: 4 },
        short: { workTime: 15, shortBreak: 3, longBreak: 10, cycles: 4 }
    };
    
    appState.settings = { ...appState.settings, ...presets[preset] };
    document.querySelectorAll('.preset-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`.preset-btn[onclick="selectPreset('${preset}')"]`).classList.add('active');
    
    updateSettingsInputs();
    setMode(appState.currentMode);
    saveSettings();
}

// Funções de tarefas
function addTask() {
    const taskInput = document.getElementById('taskInput');
    const taskText = taskInput.value.trim();
    if (taskText) {
        const newTask = {
            id: Date.now(),
            text: taskText,
            completed: false,
            pomodoros: 1,
            completedPomodoros: 0
        };
        appState.tasks.push(newTask);
        taskInput.value = '';
        renderTasks();
        saveSettings();
    }
}

function handleTaskInput(event) {
    if (event.key === 'Enter') {
        addTask();
    }
}

function renderTasks() {
    const taskList = document.getElementById('taskList');
    taskList.innerHTML = '';
    appState.tasks.forEach(task => {
        const taskItem = document.createElement('div');
        taskItem.className = `task-item ${task.completed ? 'completed' : ''} ${task.id === appState.selectedTaskId ? 'selected' : ''}`;
        taskItem.innerHTML = `
            <div class="task-checkbox ${task.completed ? 'checked' : ''}" onclick="toggleTask(${task.id})">
                ${task.completed ? '<i class="fas fa-check"></i>' : ''}
            </div>
            <div class="task-text" onclick="selectTask(${task.id})">${task.text}</div>
            <div class="task-pomodoros">
                <i class="fas fa-tomato"></i> ${task.completedPomodoros}/${task.pomodoros}
            </div>
            <button class="delete-task-btn" onclick="deleteTask(${task.id})">
                <i class="fas fa-trash"></i>
            </button>
        `;
        taskList.appendChild(taskItem);
    });
}

function toggleTask(id) {
    const task = appState.tasks.find(t => t.id === id);
    if (task) {
        task.completed = !task.completed;
        if (task.completed) {
            appState.completedTasks++;
            updateStats();
        }
        renderTasks();
        saveSettings();
    }
}

function selectTask(id) {
    appState.selectedTaskId = id;
    renderTasks();
}

function updateTaskPomodoros() {
    if (appState.selectedTaskId) {
        const task = appState.tasks.find(t => t.id === appState.selectedTaskId);
        if (task && !task.completed) {
            task.completedPomodoros++;
            if (task.completedPomodoros >= task.pomodoros) {
                task.completed = true;
                appState.completedTasks++;
            }
            renderTasks();
            updateStats();
            saveSettings();
        }
    }
}

function deleteTask(id) {
    appState.tasks = appState.tasks.filter(t => t.id !== id);
    if (appState.selectedTaskId === id) {
        appState.selectedTaskId = null;
    }
    renderTasks();
    saveSettings();
}

// Funções de configurações
function toggleSettings() {
    const settingsPanel = document.getElementById('settingsPanel');
    const settingsOverlay = document.getElementById('settingsOverlay');
    settingsPanel.classList.toggle('open');
    settingsOverlay.classList.toggle('active');
}

function updateSettings() {
    appState.settings.workTime = parseInt(document.getElementById('workTimeInput').value) || 25;
    appState.settings.shortBreak = parseInt(document.getElementById('shortBreakInput').value) || 5;
    appState.settings.longBreak = parseInt(document.getElementById('longBreakInput').value) || 15;
    appState.settings.cycles = parseInt(document.getElementById('cyclesInput').value) || 4;
    appState.totalCycles = appState.settings.cycles;
    document.getElementById('totalCycles').textContent = appState.totalCycles;
    setMode(appState.currentMode);
    saveSettings();
}

function updateSettingsInputs() {
    document.getElementById('workTimeInput').value = appState.settings.workTime;
    document.getElementById('shortBreakInput').value = appState.settings.shortBreak;
    document.getElementById('longBreakInput').value = appState.settings.longBreak;
    document.getElementById('cyclesInput').value = appState.settings.cycles;
}

function toggleSound() {
    appState.settings.sound = !appState.settings.sound;
    document.getElementById('soundToggle').classList.toggle('active');
    saveSettings();
}

function toggleNotifications() {
    appState.settings.notifications = !appState.settings.notifications;
    document.getElementById('notificationToggle').classList.toggle('active');
    saveSettings();
}

function toggleAutoStart() {
    appState.settings.autoStart = !appState.settings.autoStart;
    document.getElementById('autoStartToggle').classList.toggle('active');
    saveSettings();
}

function updateBackgroundSound() {
    const select = document.getElementById('backgroundSoundSelect');
    const newSound = select.value;
    
    if (appState.settings.backgroundSound !== 'none') {
        sounds.background[appState.settings.backgroundSound].pause();
    }
    
    appState.settings.backgroundSound = newSound;
    if (newSound !== 'none') {
        sounds.background[newSound].loop = true;
        sounds.background[newSound].volume = 0.5;
        sounds.background[newSound].play();
    }
    saveSettings();
}

// Funções de tema
function toggleTheme() {
    const body = document.body;
    const currentTheme = body.getAttribute('data-theme');
    body.setAttribute('data-theme', currentTheme === 'light' ? 'dark' : 'light');
    saveSettings();
}

// Funções de estatísticas
function updateStats() {
    document.getElementById('totalPomodoros').textContent = appState.completedPomodoros;
    document.getElementById('totalTime').textContent = `${Math.floor(appState.completedPomodoros * appState.settings.workTime / 60)}h ${appState.completedPomodoros * appState.settings.workTime % 60}m`;
    document.getElementById('streak').textContent = appState.streak;
    document.getElementById('completedTasks').textContent = appState.completedTasks;
    renderBadges();
}

function renderBadges() {
    const badgesContainer = document.getElementById('badges');
    badgesContainer.innerHTML = '';
    const achievements = [
        { condition: appState.completedPomodoros >= 10, text: '10 Pomodoros' },
        { condition: appState.streak >= 5, text: '5 Dias de Sequência' },
        { condition: appState.completedTasks >= 5, text: '5 Tarefas' }
    ];
    
    achievements.forEach(achievement => {
        if (achievement.condition) {
            const badge = document.createElement('div');
            badge.className = 'badge';
            badge.innerHTML = `<i class="fas fa-trophy"></i> ${achievement.text}`;
            badgesContainer.appendChild(badge);
        }
    });
}

// Funções de navegação
function showSection(section) {
    document.getElementById('timerSection').style.display = section === 'timer' ? 'block' : 'none';
    document.getElementById('tasksSection').style.display = section === 'tasks' ? 'block' : 'none';
    document.getElementById('statsSection').style.display = section === 'stats' ? 'block' : 'none';
    
    document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`.nav-btn[onclick="showSection('${section}')"]`).classList.add('active');
}

// Funções de onboarding
function nextOnboardingStep() {
    const steps = [
        {
            title: 'Bem-vindo ao FocusFlow!',
            content: 'Aumente sua produtividade com a técnica Pomodoro. Vamos começar com um tutorial rápido.'
        },
        {
            title: 'Como funciona',
            content: 'Trabalhe por períodos focados (geralmente 25 minutos) seguidos de pausas curtas. Após 4 ciclos, faça uma pausa longa.'
        },
        {
            title: 'Personalize sua experiência',
            content: 'Adicione tarefas, ajuste os tempos e personalize sons nas configurações. Vamos começar!'
        }
    ];
    
    appState.onboardingStep++;
    const onboardingContent = document.getElementById('onboarding-content');
    const dots = document.querySelectorAll('.step-dot');
    
    if (appState.onboardingStep < steps.length) {
        onboardingContent.innerHTML = `
            <h2>${steps[appState.onboardingStep].title}</h2>
            <p>${steps[appState.onboardingStep].content}</p>
            <button onclick="nextOnboardingStep()" class="control-btn primary" style="margin-top: 1rem;">
                <i class="fas fa-arrow-right"></i>
            </button>
        `;
        dots.forEach((dot, index) => dot.classList.toggle('active', index === appState.onboardingStep));
    } else {
        document.getElementById('onboarding').style.display = 'none';
        localStorage.setItem('onboardingCompleted', 'true');
    }
}

// Funções de notificação
function showNotification(message) {
    const notification = document.getElementById('notification');
    document.getElementById('notificationText').textContent = message;
    notification.classList.add('show');
    setTimeout(() => notification.classList.remove('show'), 3000);
}

// Funções de salvamento
function saveSettings() {
    localStorage.setItem('appState', JSON.stringify(appState));
}

function loadSettings() {
    const savedState = localStorage.getItem('appState');
    if (savedState) {
        appState = JSON.parse(savedState);
        setMode(appState.currentMode);
        updateSettingsInputs();
        document.getElementById('soundToggle').classList.toggle('active', appState.settings.sound);
        document.getElementById('notificationToggle').classList.toggle('active', appState.settings.notifications);
        document.getElementById('autoStartToggle').classList.toggle('active', appState.settings.autoStart);
        document.getElementById('backgroundSoundSelect').value = appState.settings.backgroundSound;
        document.body.setAttribute('data-theme', localStorage.getItem('theme') || 'light');
        updateBackgroundSound();
        renderTasks();
        updateStats();
    }
}

// Inicialização
document.addEventListener('DOMContentLoaded', initializeApp);