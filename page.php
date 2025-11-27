<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocaPro - Pomodoro Moderno</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="loginfoca.jpg">
</head>
    <style>
        :root {
            --primary-color: #1c5068;
            --secondary-color: #4ecdc4;
            --accent-color: #45b7d1;
            --success-color: #96ceb4;
            --warning-color: #ffeaa7;
            --bg-primary: #ffffff;
            --bg-secondary: #f8f9fa;
            --text-primary: #2d3436;
            --text-secondary: #636e72;
            --border-color: #ddd;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        /* From Uiverse.io by gharsh11032000 */ 
.animated-button {
  position: relative;
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 16px 36px;
  border: 4px solid;
  border-color: transparent;
  font-size: 16px;
  background-color: inherit;
  border-radius: 100px;
  font-weight: 600;
  color: greenyellow;
  box-shadow: 0 0 0 2px greenyellow;
  cursor: pointer;
  overflow: hidden;
  transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
}

.animated-button svg {
  position: absolute;
  width: 24px;
  fill: greenyellow;
  z-index: 9;
  transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
}

.animated-button .arr-1 {
  right: 16px;
}

.animated-button .arr-2 {
  left: -25%;
}

.animated-button .circle {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 20px;
  height: 20px;
  background-color: greenyellow;
  border-radius: 50%;
  opacity: 0;
  transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
}

.animated-button .text {
  position: relative;
  z-index: 1;
  transform: translateX(-12px);
  transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
}

.animated-button:hover {
  box-shadow: 0 0 0 12px transparent;
  color: #212121;
  border-radius: 12px;
}

.animated-button:hover .arr-1 {
  right: -25%;
}

.animated-button:hover .arr-2 {
  left: 16px;
}

.animated-button:hover .text {
  transform: translateX(12px);
}

.animated-button:hover svg {
  fill: #212121;
}

.animated-button:active {
  scale: 0.95;
  box-shadow: 0 0 0 4px greenyellow;
}

.animated-button:hover .circle {
  width: 220px;
  height: 220px;
  opacity: 1;
}


        [data-theme="dark"] {
            --bg-primary: #1a1a1a;
            --bg-secondary: #2d2d2d;
            --text-primary: #ffffff;
            --text-secondary: #b2b2b2;
            --border-color: #404040;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-secondary);
            color: var(--text-primary);
            transition: all 0.3s ease;
            overflow-x: hidden;
        }

        /* Onboarding */
        .onboarding-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .onboarding-modal {
            background: var(--bg-primary);
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            max-width: 500px;
            margin: 1rem;
            box-shadow: var(--shadow-lg);
        }

        .onboarding-steps {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .step-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--border-color);
            transition: all 0.3s ease;
        }

        .step-dot.active {
            background: var(--primary-color);
            transform: scale(1.2);
        }

        /* Header */
        .header {
            background: var(--bg-primary);
            padding: 1rem 2rem;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-buttons {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            justify-content: flex-end;
            flex: 1;
            min-width: 280px;
        }

        .nav-btn {
            background: none;
            border: none;
            padding: 0.5rem;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--text-secondary);
            font-size: 1.2rem;
        }

        .nav-btn:hover, .nav-btn.active {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        /* Layout Principal */
        .main-container {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 0.8fr);
            gap: clamp(1.25rem, 2vw, 2rem);
            padding: clamp(1rem, 4vw, 2.5rem);
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* Timer Section */
        .timer-section {
            background: var(--bg-primary);
            border-radius: 20px;
            padding: clamp(1.5rem, 4vw, 3rem);
            text-align: center;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
            min-width: 0;
        }

        .timer-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .mode-selector {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .mode-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            background: var(--bg-secondary);
            color: var(--text-secondary);
        }

        .mode-btn.active {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .timer-display {
            position: relative;
            width: min(320px, 70vw);
            aspect-ratio: 1;
            margin: clamp(1.5rem, 4vw, 2.5rem) auto;
        }

        .timer-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: conic-gradient(var(--primary-color) 0deg, var(--bg-secondary) 0deg);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: inset 0 0 50px rgba(0, 0, 0, 0.1);
        }

        .timer-inner {
            width: min(250px, 80%);
            aspect-ratio: 1;
            border-radius: 50%;
            background: var(--bg-primary);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
            margin: auto;
        }

        .timer-time {
            font-size: 3rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .timer-label {
            font-size: 1rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cycle-info {
            margin: 1rem 0;
            font-size: 1.1rem;
            color: var(--text-secondary);
        }

        .timer-controls {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .control-btn {
            width: 60px;
            height: 60px;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: var(--shadow);
        }

        .control-btn.primary {
            background: var(--primary-color);
            color: white;
        }

        .control-btn.secondary {
            background: var(--bg-secondary);
            color: var(--text-secondary);
        }

        .control-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        /* Preset Buttons */
        .preset-selector {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
        }

        .preset-btn {
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--border-color);
            border-radius: 15px;
            background: var(--bg-primary);
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            color: var(--text-primary);
        }

        .preset-btn.active {
            border-color: var(--primary-color);
            background: var(--primary-color);
            color: rgb(255, 255, 255);
        }

        .preset-name {
            font-weight: bold;
            margin-bottom: 0.25rem;
            color: inherit;
        }

        .preset-times {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .preset-btn.active .preset-name {
            color: rgb(255, 255, 255);
        }

        .preset-btn.active .preset-times {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Sidebar */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            min-width: 0;
        }

        .sidebar-section {
            background: var(--bg-primary);
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-color);
        }

        /* Tasks */
        .task-input {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .task-input input {
            flex: 1 1 200px;
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            background: var(--bg-secondary);
            color: var(--text-primary);
            outline: none;
            transition: border-color 0.3s ease;
        }

        .task-input input:focus {
            border-color: var(--primary-color);
        }

        .add-task-btn {
            padding: 0.75rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .add-task-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .task-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: var(--bg-secondary);
            border-radius: 10px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .task-item.selected {
            border-color: var(--primary-color);
            background: rgba(255, 107, 107, 0.1);
        }

        .task-item.completed {
            opacity: 0.6;
        }

        .task-checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid var(--border-color);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .task-checkbox.checked {
            background: var(--success-color);
            border-color: var(--success-color);
            color: white;
        }

        .task-text {
            flex: 1;
            cursor: pointer;
        }

        .task-pomodoros {
            font-size: 0.8rem;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .delete-task-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 0.25rem;
            transition: color 0.3s ease;
        }

        .delete-task-btn:hover {
            color: var(--primary-color);
        }

        /* Settings Panel */
        .settings-panel {
            position: fixed;
            top: 0;
            right: -400px;
            width: min(400px, 90vw);
            height: 100vh;
            background: var(--bg-primary);
            box-shadow: var(--shadow-lg);
            transition: right 0.3s ease;
            z-index: 200;
            overflow-y: auto;
            padding: clamp(1.25rem, 4vw, 2rem);
        }

        .settings-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .settings-close {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 1.2rem;
            padding: 0.4rem;
            border-radius: 50%;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .settings-close:hover {
            background: rgba(0, 0, 0, 0.05);
            color: var(--primary-color);
        }

        .settings-panel.open {
            right: 0;
        }

        .settings-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 150;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .settings-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .settings-group {
            margin-bottom: 2rem;
        }

        .settings-group h3 {
            margin-bottom: 1rem;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.75rem;
            background: var(--bg-secondary);
            border-radius: 10px;
        }

        .setting-input {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .setting-input input[type="number"] {
            width: 60px;
            padding: 0.5rem;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            background: var(--bg-primary);
            color: var(--text-primary);
            text-align: center;
        }

        .toggle-switch {
            position: relative;
            width: 50px;
            height: 25px;
            background: var(--border-color);
            border-radius: 25px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .toggle-switch.active {
            background: var(--primary-color);
        }

        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 21px;
            height: 21px;
            background: white;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }

        .toggle-switch.active::after {
            transform: translateX(25px);
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--bg-secondary);
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .achievement-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .badge {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.5rem 0.75rem;
            background: var(--success-color);
            color: white;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Notifications */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--primary-color);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: var(--shadow-lg);
            z-index: 1000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
        }

        .notification.show {
            transform: translateX(0);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-container {
                grid-template-columns: 1fr;
                max-width: 900px;
            }
            
            .sidebar {
                order: 2;
            }
            
            .header {
                position: static;
                padding: 1rem;
            }
            
            .nav-buttons {
                justify-content: center;
                max-width: 100%;
                width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .timer-display {
                width: min(260px, 70vw);
            }
            
            .timer-time {
                font-size: 2.5rem;
            }
            
            .mode-selector,
            .preset-selector,
            .timer-controls {
                flex-wrap: wrap;
                gap: 0.5rem;
            }
            
            .preset-selector {
                flex-direction: column;
            }
            
            .timer-section,
            .sidebar-section {
                padding: 1.5rem;
            }
            
            .nav-buttons {
                gap: 0.5rem;
            }
            
            .nav-btn {
                flex: 1 1 calc(33.33% - 0.5rem);
                border-radius: 12px;
            }
            
            .settings-panel {
                width: 100%;
                right: -100%;
            }
        }
        
        @media (max-width: 560px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .user-greeting {
                justify-content: flex-start;
                width: 100%;
                margin: 0;
            }
            
            .nav-buttons {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 0.5rem;
            }
            
            .nav-buttons::-webkit-scrollbar {
                height: 6px;
            }
            
            .nav-buttons::-webkit-scrollbar-thumb {
                background: var(--primary-color);
                border-radius: 999px;
            }
            
            .nav-btn {
                flex: 0 0 auto;
            }
            
            .task-input input {
                flex: 1 1 100%;
            }
            
            .task-input button {
                width: 100%;
            }

            .study-section {
                padding: 1.5rem;
            }
        }

        /* Animações */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        .bounce {
            animation: bounce 1s ease-in-out;
        }

        /* Background Patterns */
        .timer-section.work {
            background: linear-gradient(135deg, #07c8d6 0%, #ffffff 100%);
            color: white;
        }

        .timer-section.work .timer-inner {
            background: rgba(255, 255, 255, 0.95);
            color: var(--text-primary);
        }

        .timer-section.shortBreak {
            background: linear-gradient(135deg, #4ecdc4 0%, #7de3db 100%);
            color: white;
        }

        .timer-section.shortBreak .timer-inner {
            background: rgba(255, 255, 255, 0.95);
            color: var(--text-primary);
        }

        .timer-section.longBreak {
            background: linear-gradient(135deg, #45b7d1 0%, #73c7e3 100%);
            color: white;
        }

        .timer-section.longBreak .timer-inner {
            background: rgba(255, 255, 255, 0.95);
            color: var(--text-primary);
        }
        .logo {
    display: flex;
    align-items: center;
    gap: 10px; /* Espaço entre a logo e texto */
}

        .logo-main {
    height: 50px;
    width: 50px;
    border-radius: 50%;
    object-fit: cover;
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
    filter: contrast(1.1) brightness(1.05);
    border: 2px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

        .user-greeting {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 1;
    margin: 0 1rem;
        }

        .user-greeting span {
    font-size: 1rem;
    color: var(--text-primary);
    font-weight: 500;
    opacity: 0.9;
        }

        /* Calendar Styles */
        .calendar-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .calendar-nav button {
            background: none;
            border: none;
            color: var(--primary-color);
            cursor: pointer;
            font-size: 1.2rem;
            padding: 0.4rem;
            border-radius: 8px;
            transition: background 0.2s ease;
        }

        .calendar-nav button:hover {
            background: rgba(102, 126, 234, 0.1);
        }

        .calendar-nav span {
            font-weight: 600;
            font-size: 1.05rem;
            color: var(--text-primary);
        }

        #calendarContainer {
            background: var(--bg-secondary);
            padding: 1rem;
            border-radius: 15px;
            margin-bottom: 1rem;
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 0.5rem;
        }

        .calendar-grid-header {
            text-align: center;
            font-weight: bold;
            padding: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.85rem;
        }

        .calendar-day {
            aspect-ratio: 1/1;
            border-radius: 8px;
            background: var(--bg-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid transparent;
        }

        .calendar-day:hover {
            background: rgba(102, 126, 234, 0.1);
            transform: scale(1.02);
        }

        .calendar-day.today {
            background: var(--primary-color);
            color: white;
            font-weight: bold;
        }

        .calendar-day.calendar-empty {
            visibility: hidden;
            pointer-events: none;
        }

        #agendamentosList {
            max-height: 400px;
            overflow-y: auto;
        }

        #agendamentosList::-webkit-scrollbar {
            width: 6px;
        }

        #agendamentosList::-webkit-scrollbar-track {
            background: var(--bg-secondary);
            border-radius: 10px;
        }

        #agendamentosList::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        #agendamentosList::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-color);
        }

        /* Study Hub */
        .study-section {
            grid-column: 1 / -1;
            background: var(--bg-primary);
            border-radius: 20px;
            padding: clamp(1.5rem, 4vw, 2.5rem);
            box-shadow: var(--shadow-lg);
            display: none;
            flex-direction: column;
            gap: 2rem;
        }

        .study-hero {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, rgba(69, 183, 209, 0.1), rgba(76, 205, 196, 0.15));
            border-radius: 16px;
            padding: 1.5rem;
        }

        .study-hero h2 {
            font-size: clamp(1.6rem, 4vw, 2.1rem);
            color: var(--primary-color);
        }

        .study-hero p {
            color: var(--text-secondary);
            max-width: 480px;
        }

        .study-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .study-quick-btn {
            border: none;
            border-radius: 999px;
            padding: 0.6rem 1.4rem;
            background: var(--primary-color);
            color: #fff;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .study-quick-btn.secondary {
            background: var(--bg-secondary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .study-quick-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .study-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
        }

        .study-card {
            background: var(--bg-secondary);
            border-radius: 18px;
            padding: 1.25rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .study-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .study-card h3 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
            color: var(--primary-color);
        }

        .study-card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            flex: 1;
        }

        .study-card .badge {
            background: rgba(76, 205, 196, 0.15);
            color: var(--primary-color);
            font-size: 0.75rem;
            width: fit-content;
        }

        .study-card button {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 0.8rem;
            background: var(--primary-color);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s ease;
        }

        .study-card button:hover {
            opacity: 0.9;
        }

        /* Melhorias visuais gerais */
        .sidebar-section {
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .sidebar-section:hover {
            box-shadow: var(--shadow-lg);
        }

        .nav-btn:hover {
            transform: translateY(-2px) scale(1.1);
        }

        .task-item:hover {
            transform: translateX(5px);
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px) scale(1.02);
        }

        /* Streak Fire Icon */
        .streak-fire {
            color: #ff6b35;
            font-size: 1.5rem;
            margin-right: 0.5rem;
            animation: fireFlicker 1.5s ease-in-out infinite;
            filter: drop-shadow(0 0 3px rgba(255, 107, 53, 0.5));
        }

        @keyframes fireFlicker {
            0%, 100% {
                transform: scale(1) rotate(0deg);
                color: #ff6b35;
            }
            25% {
                transform: scale(1.1) rotate(-2deg);
                color: #ff8c42;
            }
            50% {
                transform: scale(0.95) rotate(2deg);
                color: #ff4500;
            }
            75% {
                transform: scale(1.05) rotate(-1deg);
                color: #ff6b35;
            }
        }

        #streak {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        #streakNumber {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }
    </style>
</head>
<body data-theme="light">
    <!-- Onboarding -->
    <div id="onboarding" class="onboarding-overlay">
        <div class="onboarding-modal">
            <div class="onboarding-steps">
                <div class="step-dot active"></div>
                <div class="step-dot"></div>
                <div class="step-dot"></div>
            </div>
            <div id="onboarding-content">
                <h2>Bem-vindo ao FocaPro!</h2>
                <p>Aumente sua produtividade com a técnica Pomodoro. Vamos começar com um tutorial rápido.</p>
                <button onclick="nextOnboardingStep()" class="control-btn primary" style="margin-top: 1rem;">
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

    <div vw class="enabled">
        <div vw-access-button class="active"></div>
        <div vw-plugin-wrapper>
            <div class="vw-plugin-top-wrapper"></div>
        </div>
    </div>

    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script>
        new window.VLibras.Widget('https://vlibras.gov.br/app');
    </script>

   <!-- Header -->
<header class="header">
    <div class="logo">
        <img src="loginfoca.jpg" alt="FocaPro Logo" class="logo-main">
        <span>FocaPro</span>
    </div>
    <div class="user-greeting">
        <span id="userName">Olá, Usuário</span>
    </div>
    <div class="nav-buttons">
        <button class="nav-btn active" onclick="showSection('timer')" title="Timer">
            <i class="fas fa-clock"></i>
        </button>
        <button class="nav-btn" onclick="showSection('tasks')" title="Tarefas">
            <i class="fas fa-tasks"></i>
        </button>
        <button class="nav-btn" onclick="showSection('calendar')" title="Agenda">
            <i class="fas fa-calendar"></i>
        </button>
        <button class="nav-btn" onclick="showSection('stats')" title="Estatísticas">
            <i class="fas fa-chart-bar"></i>
        </button>
        <button class="nav-btn" onclick="showSection('profile')" title="Perfil">
            <i class="fas fa-user"></i>
        </button>
        <button class="nav-btn" onclick="showSection('study')" title="Estudos">
            <i class="fas fa-book"></i>
        </button>
        <button class="nav-btn" onclick="toggleSettings()" title="Configurações">
            <i class="fas fa-cog"></i>
        </button>
        <button class="nav-btn" onclick="toggleTheme()" title="Tema">
            <i class="fas fa-moon"></i>
        </button>
        <button class="nav-btn" onclick="logout()" title="Sair" style="color: #dc3545;">
            <i class="fas fa-sign-out-alt"></i>
        </button>
    </div>
</header>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Timer Section -->
        <div class="timer-section work" id="timerSection">
            <!-- Preset Selector -->
            <div class="preset-selector">
                <div class="preset-btn active" onclick="selectPreset('classic')">
                    <div class="preset-name">Clássico</div>
                    <div class="preset-times">25/5/15 min</div>
                </div>
                <div class="preset-btn" onclick="selectPreset('intense')">
                    <div class="preset-name">Intenso</div>
                    <div class="preset-times">50/10/30 min</div>
                </div>
                <div class="preset-btn" onclick="selectPreset('short')">
                    <div class="preset-name">Curto</div>
                    <div class="preset-times">15/3/10 min</div>
                </div>
            </div>

            <!-- Mode Selector -->
            <div class="mode-selector">
                <button class="mode-btn active" onclick="setMode('work')">Trabalho</button>
                <button class="mode-btn" onclick="setMode('shortBreak')">Pausa Curta</button>
                <button class="mode-btn" onclick="setMode('longBreak')">Pausa Longa</button>
            </div>

            <!-- Timer Display -->
            <div class="timer-display">
                <div class="timer-circle" id="timerCircle">
                    <div class="timer-inner">
                        <div class="timer-time" id="timerTime">25:00</div>
                        <div class="timer-label" id="timerLabel">TRABALHO</div>
                    </div>
                </div>
            </div>

            <!-- Cycle Info -->
            <div class="cycle-info">
                Ciclo <span id="currentCycle">1</span> de <span id="totalCycles">4</span>
            </div>

            <!-- Controls -->
            <div class="timer-controls">
                <button class="control-btn secondary" onclick="resetTimer()" title="Reiniciar">
                    <i class="fas fa-redo"></i>
                </button>
                <button class="control-btn primary" id="playPauseBtn" onclick="toggleTimer()" title="Iniciar">
                    <i class="fas fa-play"></i>
                </button>
                <button class="control-btn secondary" onclick="skipTimer()" title="Pular">
                    <i class="fas fa-forward"></i>
                </button>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Tasks Section -->
            <div class="sidebar-section" id="tasksSection">
                <div class="section-title">
                    <i class="fas fa-tasks"></i>
                    Tarefas
                </div>
                <div class="task-input">
                    <input type="text" id="taskInput" placeholder="Adicionar nova tarefa..." onkeypress="handleTaskInput(event)">
                    <button class="add-task-btn" onclick="addTask()">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="task-list" id="taskList">
                    <!-- Tasks will be populated here -->
                </div>

                

            </div>

            <!-- buttom by fariasfullstack.com --> 
            <button class="animated-button" onclick="window.open('https://open.spotify.com/', '_blank')">
                <svg viewBox="0 0 24 24" class="arr-2" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"
                  ></path>
                </svg>
                <span class="text">Spotify</span>
                <span class="circle"></span>
                <svg viewBox="0 0 24 24" class="arr-1" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"
                  ></path>
                </svg>
              </button>

            <!-- Calendar Section -->
            <div class="sidebar-section" id="calendarSection" style="display: none;">
                <div class="section-title">
                    <i class="fas fa-calendar"></i>
                    Agenda
                </div>
                <div id="calendarContainer" style="margin-bottom: 1.5rem;"></div>
                <div style="margin-top: 1rem;">
                    <input type="text" id="eventTitle" placeholder="Título do evento" style="width: 100%; padding: 0.75rem; border: 2px solid var(--border-color); border-radius: 10px; margin-bottom: 0.5rem; background: var(--bg-secondary); color: var(--text-primary); outline: none;">
                    <input type="date" id="eventDate" style="width: 100%; padding: 0.75rem; border: 2px solid var(--border-color); border-radius: 10px; margin-bottom: 0.5rem; background: var(--bg-secondary); color: var(--text-primary); outline: none;">
                    <input type="time" id="eventTime" style="width: 100%; padding: 0.75rem; border: 2px solid var(--border-color); border-radius: 10px; margin-bottom: 0.5rem; background: var(--bg-secondary); color: var(--text-primary); outline: none;">
                    <textarea id="eventDescription" placeholder="Descrição (opcional)" style="width: 100%; padding: 0.75rem; border: 2px solid var(--border-color); border-radius: 10px; margin-bottom: 0.5rem; background: var(--bg-secondary); color: var(--text-primary); min-height: 80px; resize: vertical; outline: none; font-family: inherit;"></textarea>
                    <button onclick="adicionarAgendamento()" class="add-task-btn" style="width: 100%;">
                        <i class="fas fa-plus"></i> Adicionar Agendamento
                    </button>
                </div>
                <div id="agendamentosList" style="margin-top: 1.5rem;">
                    <!-- Agendamentos serão listados aqui -->
                </div>
            </div>

            <!-- Profile Section -->
            <div class="sidebar-section" id="profileSection" style="display: none;">
                <div class="section-title">
                    <i class="fas fa-user"></i>
                    Meu Perfil
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label for="profileNome" style="display: block; margin-bottom: 0.5rem; color: var(--text-primary); font-weight: 500;">Nome Completo</label>
                        <input type="text" id="profileNome" placeholder="Seu nome completo" style="width: 100%; padding: 0.75rem; border: 2px solid var(--border-color); border-radius: 10px; background: var(--bg-secondary); color: var(--text-primary); outline: none;">
                    </div>
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label for="profileApelido" style="display: block; margin-bottom: 0.5rem; color: var(--text-primary); font-weight: 500;">Apelido (como quer ser chamado)</label>
                        <input type="text" id="profileApelido" placeholder="Seu apelido" style="width: 100%; padding: 0.75rem; border: 2px solid var(--border-color); border-radius: 10px; background: var(--bg-secondary); color: var(--text-primary); outline: none;">
                        <small style="color: var(--text-secondary); font-size: 0.85rem; margin-top: 0.25rem; display: block;">Este nome aparecerá no header ao lado do logo</small>
                    </div>
                    <button onclick="salvarPerfil()" class="add-task-btn" style="width: 100%;">
                        <i class="fas fa-save"></i> Salvar Alterações
                    </button>
                    <div id="profileResponse" style="margin-top: 1rem; padding: 0.75rem; border-radius: 10px; display: none;"></div>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="sidebar-section" id="statsSection" style="display: none;">
                <div class="section-title">
                    <i class="fas fa-chart-bar"></i>
                    Estatísticas
                </div>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number" id="totalPomodoros">0</div>
                        <div class="stat-label">Pomodoros Hoje</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="totalTime">0h</div>
                        <div class="stat-label">Tempo Focado</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="streak">
                            <i class="fas fa-fire streak-fire"></i>
                            <span id="streakNumber">0</span>
                        </div>
                        <div class="stat-label">Sequência</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="completedTasks">0</div>
                        <div class="stat-label">Tarefas Concluídas</div>
                    </div>
                </div>
                <div class="achievement-badges" id="badges">
                    <!-- Badges will be populated here -->
                </div>
            </div>
        </div>

        <!-- Study Section -->
        <section class="study-section" id="studySection">
            <div class="study-hero">
                <div>
                    <h2>Central de Estudos</h2>
                    <p>Tenha acesso rápido às principais plataformas de cursos, vídeos e documentações para continuar evoluindo durante suas sessões de foco.</p>
                </div>
                <div class="study-actions">
                    <button class="study-quick-btn" onclick="window.open('https://www.alura.com.br/', '_blank')" type="button">
                        <i class="fas fa-graduation-cap"></i> Alura
                    </button>
                    <button class="study-quick-btn secondary" onclick="window.open('https://www.youtube.com/', '_blank')" type="button">
                        <i class="fab fa-youtube"></i> YouTube
                    </button>
                    <button class="study-quick-btn secondary" onclick="window.open('https://www.khanacademy.org/', '_blank')" type="button">
                        <i class="fas fa-lightbulb"></i> Khan Academy
                    </button>
                    <button class="study-quick-btn secondary" onclick="window.open('https://www.coursera.org/', '_blank')" type="button">
                        <i class="fas fa-certificate"></i> Coursera
                    </button>
                </div>
            </div>

            <div class="study-grid">
                <div class="study-card">
                    <span class="badge">Programação</span>
                    <h3><i class="fas fa-laptop-code"></i> Rocketseat</h3>
                    <p>Trilhas modernas para devs focadas em JavaScript, React, Node e o ecossistema web moderno.</p>
                    <button type="button" onclick="window.open('https://www.rocketseat.com.br/', '_blank')">Ir para Rocketseat</button>
                </div>
                <div class="study-card">
                    <span class="badge">Documentação</span>
                    <h3><i class="fas fa-book-open"></i> MDN Web Docs</h3>
                    <p>Referência oficial e exemplos práticos de HTML, CSS, JavaScript e APIs web.</p>
                    <button type="button" onclick="window.open('https://developer.mozilla.org/pt-BR/', '_blank')">Acessar MDN</button>
                </div>
                <div class="study-card">
                    <span class="badge">Produtividade</span>
                    <h3><i class="fas fa-brain"></i> YouTube Study Playlist</h3>
                    <p>Músicas Lo-Fi, dicas de foco, resumos e aulas rápidas para complementar o Pomodoro.</p>
                    <button type="button" onclick="window.open('https://www.youtube.com/results?search_query=study+playlist', '_blank')">Abrir no YouTube</button>
                </div>
                <div class="study-card">
                    <span class="badge">Certificações</span>
                    <h3><i class="fas fa-award"></i> Coursera</h3>
                    <p>Cursos internacionais com certificados reconhecidos, cobrindo tecnologia, gestão e design.</p>
                    <button type="button" onclick="window.open('https://www.coursera.org/', '_blank')">Explorar Coursera</button>
                </div>
                <div class="study-card">
                    <span class="badge">Idiomas</span>
                    <h3><i class="fas fa-language"></i> Duolingo</h3>
                    <p>Pratique idiomas em sessões rápidas, mantendo o ritmo entre as suas tarefas.</p>
                    <button type="button" onclick="window.open('https://www.duolingo.com/', '_blank')">Abrir Duolingo</button>
                </div>
                <div class="study-card">
                    <span class="badge">Comunidade</span>
                    <h3><i class="fas fa-users"></i> Discord Pomodoro</h3>
                    <p>Entre em salas de estudo compartilhadas para manter a motivação com outros estudantes.</p>
                    <button type="button" onclick="window.open('https://discord.com/app', '_blank')">Entrar no Discord</button>
                </div>
            </div>
        </section>
    </div>

    <!-- Settings Panel -->
    <div class="settings-overlay" id="settingsOverlay" onclick="closeSettings()"></div>
    <div class="settings-panel" id="settingsPanel" aria-hidden="true">
        <div class="settings-panel-header">
            <h2 style="color: var(--primary-color);">
                <i class="fas fa-cog"></i> Configurações
            </h2>
            <button class="settings-close" onclick="closeSettings()" aria-label="Fechar configurações">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="settings-group">
            <h3>Tempos (minutos)</h3>
            <div class="setting-item">
                <span>Trabalho</span>
                <div class="setting-input">
                    <input type="number" id="workTimeInput" min="1" max="60" value="25" onchange="updateSettings()">
                    <span>min</span>
                </div>
            </div>
            <div class="setting-item">
                <span>Pausa Curta</span>
                <div class="setting-input">
                    <input type="number" id="shortBreakInput" min="1" max="30" value="5" onchange="updateSettings()">
                    <span>min</span>
                </div>
            </div>
            <div class="setting-item">
                <span>Pausa Longa</span>
                <div class="setting-input">
                    <input type="number" id="longBreakInput" min="1" max="60" value="15" onchange="updateSettings()">
                    <span>min</span>
                </div>
            </div>
            <div class="setting-item">
                <span>Ciclos antes da pausa longa</span>
                <div class="setting-input">
                    <input type="number" id="cyclesInput" min="2" max="8" value="4" onchange="updateSettings()">
                </div>
            </div>
        </div>

        <div class="settings-group">
            <h3>Notificações</h3>
            <div class="setting-item">
                <span>Sons</span>
                <div class="toggle-switch active" id="soundToggle" onclick="toggleSound()"></div>
            </div>
            <div class="setting-item">
                <span>Notificações do navegador</span>
                <div class="toggle-switch active" id="notificationToggle" onclick="toggleNotifications()"></div>
            </div>
            <div class="setting-item">
                <span>Início automático</span>
                <div class="toggle-switch" id="autoStartToggle" onclick="toggleAutoStart()"></div>
            </div>
        </div>

        <div class="settings-group">
            <h3>Sons Ambiente</h3>
            <div class="setting-item">
                <span>Som de fundo</span>
                <select id="backgroundSoundSelect" onchange="updateBackgroundSound()" style="padding: 0.5rem; border-radius: 5px; border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-primary);">
                    <option value="none">Nenhum</option>
                    <option value="rain">Chuva</option>
                    <option value="forest">Floresta</option>
                    <option value="ocean">Oceano</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div class="notification" id="notification">
        <span id="notificationText"></span>
    </div>

    <script>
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
            lastAccessDate: null,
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
            tick: new Audio(''),
            complete: new Audio(''),
            background: {
                rain: new Audio('https://www.soundjay.com/nature/sounds/rain-01.mp3'),
                forest: new Audio('https://www.soundjay.com/nature/campfire-1.mp3'),
                coffee: new Audio('https://www.soundjay.com/ambience/sounds/coffee-shop-01.mp3'),
                ocean: new Audio('https://www.soundjay.com/nature/lake-waves-lapping-gently-on-the-beach-01.mp3')
            }
        };

        // Variáveis globais
        let currentUser = null;
        let currentCalendarMonth = new Date().getMonth() + 1;
        let currentCalendarYear = new Date().getFullYear();

        // Funções de inicialização
        async function initializeApp() {
            // Verificar sessão
            const sessionCheck = await verificarSessao();
            if (!sessionCheck.logged_in) {
                window.location.href = 'index.html';
                return;
            }
            
            currentUser = sessionCheck;
            // Mostrar apelido se existir, senão mostrar nome completo
            const nomeExibido = currentUser.apelido || currentUser.user_name;
            document.getElementById('userName').textContent = `Olá, ${nomeExibido}`;
            
            await loadSettings();
            
            // Verificar e atualizar streak baseado na última data de acesso
            verificarEAtualizarStreak();
            
            updateTimerDisplay();
            renderTasks();
            renderStats();
            renderCalendar();
            if (!localStorage.getItem('onboardingCompleted')) {
                document.getElementById('onboarding').style.display = 'flex';
            }
        }

        // Verificar e atualizar streak
        function verificarEAtualizarStreak() {
            const hoje = new Date();
            hoje.setHours(0, 0, 0, 0);
            const hojeStr = hoje.toISOString().split('T')[0];
            
            if (!appState.lastAccessDate) {
                // Primeira vez - inicializar
                appState.lastAccessDate = hojeStr;
                appState.streak = 1;
            } else {
                const ultimaData = new Date(appState.lastAccessDate);
                ultimaData.setHours(0, 0, 0, 0);
                const diffDias = Math.floor((hoje - ultimaData) / (1000 * 60 * 60 * 24));
                
                if (diffDias === 0) {
                    // Mesmo dia - manter streak
                    // Não fazer nada, streak continua o mesmo
                } else if (diffDias === 1) {
                    // Dia seguinte - incrementar streak
                    appState.streak++;
                    appState.lastAccessDate = hojeStr;
                } else {
                    // Mais de 1 dia - resetar streak
                    appState.streak = 1;
                    appState.lastAccessDate = hojeStr;
                }
            }
            
            // Salvar após atualizar
            saveSettings();
        }

        // Verificar sessão
        async function verificarSessao() {
            try {
                const response = await fetch('verificar_sessao.php');
                return await response.json();
            } catch (error) {
                console.error('Erro ao verificar sessão:', error);
                return { logged_in: false };
            }
        }

        // Logout
        function logout() {
            if (confirm('Tem certeza que deseja sair?')) {
                window.location.href = 'logout.php';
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
                // Streak é atualizado apenas ao entrar no site, não ao completar pomodoros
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
        function toggleSettings(forceState) {
            const settingsPanel = document.getElementById('settingsPanel');
            const settingsOverlay = document.getElementById('settingsOverlay');
            const isOpen = settingsPanel.classList.contains('open');
            const shouldOpen = typeof forceState === 'boolean' ? forceState : !isOpen;
            
            if (shouldOpen) {
                settingsPanel.classList.add('open');
                settingsOverlay.classList.add('active');
                settingsPanel.setAttribute('aria-hidden', 'false');
            } else {
                settingsPanel.classList.remove('open');
                settingsOverlay.classList.remove('active');
                settingsPanel.setAttribute('aria-hidden', 'true');
            }
        }

        function closeSettings() {
            toggleSettings(false);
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
            localStorage.setItem('theme', currentTheme === 'light' ? 'dark' : 'light');
            saveSettings();
        }

        // Funções de estatísticas
        function updateStats() {
            document.getElementById('totalPomodoros').textContent = appState.completedPomodoros;
            document.getElementById('totalTime').textContent = `${Math.floor(appState.completedPomodoros * appState.settings.workTime / 60)}h ${appState.completedPomodoros * appState.settings.workTime % 60}m`;
            document.getElementById('streakNumber').textContent = appState.streak;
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
            closeSettings();
            const isStudy = section === 'study';
            const studySection = document.getElementById('studySection');
            const sidebar = document.querySelector('.sidebar');
            
            if (studySection) {
                studySection.style.display = isStudy ? 'flex' : 'none';
            }
            if (sidebar) {
                sidebar.style.display = isStudy ? 'none' : 'flex';
            }
            
            document.getElementById('timerSection').style.display = section === 'timer' ? 'block' : 'none';
            document.getElementById('tasksSection').style.display = section === 'tasks' ? 'block' : 'none';
            document.getElementById('calendarSection').style.display = section === 'calendar' ? 'block' : 'none';
            document.getElementById('profileSection').style.display = section === 'profile' ? 'block' : 'none';
            document.getElementById('statsSection').style.display = section === 'stats' ? 'block' : 'none';
            
            document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));
            const btn = document.querySelector(`.nav-btn[onclick="showSection('${section}')"]`);
            if (btn) btn.classList.add('active');
            
            if (section === 'calendar') {
                renderCalendar();
                carregarAgendamentos();
            } else if (section === 'profile') {
                carregarDadosPerfil();
            }
        }

        // Funções de perfil
        async function carregarDadosPerfil() {
            try {
                const response = await fetch('verificar_sessao.php');
                const userData = await response.json();
                
                if (userData.logged_in) {
                    document.getElementById('profileNome').value = userData.user_name || '';
                    document.getElementById('profileApelido').value = userData.apelido || '';
                }
            } catch (error) {
                console.error('Erro ao carregar dados do perfil:', error);
            }
        }

        async function salvarPerfil() {
            const nome = document.getElementById('profileNome').value.trim();
            const apelido = document.getElementById('profileApelido').value.trim();
            const responseBox = document.getElementById('profileResponse');
            
            if (!nome) {
                responseBox.textContent = 'Por favor, preencha o nome completo!';
                responseBox.style.display = 'block';
                responseBox.style.background = 'rgba(220, 53, 69, 0.1)';
                responseBox.style.borderLeft = '4px solid #dc3545';
                responseBox.style.color = '#dc3545';
                return;
            }
            
            try {
                const response = await fetch('atualizar_perfil.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        nome_completo: nome,
                        apelido: apelido
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    responseBox.textContent = result.message;
                    responseBox.style.display = 'block';
                    responseBox.style.background = 'rgba(40, 167, 69, 0.1)';
                    responseBox.style.borderLeft = '4px solid #28a745';
                    responseBox.style.color = '#28a745';
                    
                    // Atualizar nome no header
                    const nomeExibido = result.apelido || result.nome_completo;
                    document.getElementById('userName').textContent = `Olá, ${nomeExibido}`;
                    
                    // Atualizar sessão
                    currentUser.user_name = result.nome_completo;
                    currentUser.apelido = result.apelido;
                    
                    setTimeout(() => {
                        responseBox.style.display = 'none';
                    }, 3000);
                } else {
                    responseBox.textContent = result.message || 'Erro ao atualizar perfil';
                    responseBox.style.display = 'block';
                    responseBox.style.background = 'rgba(220, 53, 69, 0.1)';
                    responseBox.style.borderLeft = '4px solid #dc3545';
                    responseBox.style.color = '#dc3545';
                }
            } catch (error) {
                console.error('Erro:', error);
                responseBox.textContent = 'Erro ao atualizar perfil';
                responseBox.style.display = 'block';
                responseBox.style.background = 'rgba(220, 53, 69, 0.1)';
                responseBox.style.borderLeft = '4px solid #dc3545';
                responseBox.style.color = '#dc3545';
            }
        }

        // Funções de onboarding
        function nextOnboardingStep() {
            const steps = [
                {
                    title: 'Bem-vindo ao FocaPro!',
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
        async function saveSettings() {
            try {
                await fetch('salvar_dados.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(appState)
                });
            } catch (error) {
                console.error('Erro ao salvar dados:', error);
                // Fallback para localStorage
                localStorage.setItem('appState', JSON.stringify(appState));
            }
        }

        async function loadSettings() {
            try {
                const response = await fetch('carregar_dados.php');
                const savedState = await response.json();
                
                if (savedState && Object.keys(savedState).length > 0) {
                    appState = { ...appState, ...savedState };
                } else {
                    // Tentar localStorage como fallback
                    const localState = localStorage.getItem('appState');
                    if (localState) {
                        const parsed = JSON.parse(localState);
                        appState = { ...appState, ...parsed };
                    }
                }
                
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
            } catch (error) {
                console.error('Erro ao carregar dados:', error);
                // Fallback para localStorage
                const localState = localStorage.getItem('appState');
                if (localState) {
                    const parsed = JSON.parse(localState);
                    appState = { ...appState, ...parsed };
                    setMode(appState.currentMode);
                    updateSettingsInputs();
                    renderTasks();
                    updateStats();
                }
            }
        }

        // Funções do calendário
        function renderCalendar() {
            const container = document.getElementById('calendarContainer');
            const date = new Date(currentCalendarYear, currentCalendarMonth - 1, 1);
            const firstDay = date.getDay();
            const daysInMonth = new Date(currentCalendarYear, currentCalendarMonth, 0).getDate();
            
            const monthNames = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
            const dayNames = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
            
            let html = `
                <div class="calendar-nav">
                    <button type="button" onclick="changeMonth(-1)" aria-label="Mês anterior">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <span>${monthNames[currentCalendarMonth - 1]} ${currentCalendarYear}</span>
                    <button type="button" onclick="changeMonth(1)" aria-label="Próximo mês">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                <div class="calendar-grid">
            `;
            
            // Cabeçalho dos dias
            dayNames.forEach(day => {
                html += `<div class="calendar-grid-header">${day}</div>`;
            });
            
            // Dias vazios no início
            for (let i = 0; i < firstDay; i++) {
                html += `<div class="calendar-day calendar-empty"></div>`;
            }
            
            // Dias do mês
            const today = new Date();
            const isCurrentMonth = today.getMonth() + 1 === currentCalendarMonth && today.getFullYear() === currentCalendarYear;
            
            for (let day = 1; day <= daysInMonth; day++) {
                const dayDate = `${currentCalendarYear}-${String(currentCalendarMonth).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const isToday = isCurrentMonth && day === today.getDate();
                html += `
                    <div class="calendar-day ${isToday ? 'today' : ''}" data-date="${dayDate}" onclick="selectDate('${dayDate}')">
                        ${day}
                    </div>
                `;
            }
            
            html += `</div>`;
            container.innerHTML = html;
            
            // Carregar agendamentos após renderizar o calendário
            setTimeout(() => {
                carregarAgendamentos();
            }, 100);
        }

        function changeMonth(direction) {
            currentCalendarMonth += direction;
            if (currentCalendarMonth < 1) {
                currentCalendarMonth = 12;
                currentCalendarYear--;
            } else if (currentCalendarMonth > 12) {
                currentCalendarMonth = 1;
                currentCalendarYear++;
            }
            renderCalendar();
            carregarAgendamentos();
        }

        function selectDate(date) {
            document.getElementById('eventDate').value = date;
            carregarAgendamentos();
        }

        async function adicionarAgendamento() {
            const titulo = document.getElementById('eventTitle').value.trim();
            const data = document.getElementById('eventDate').value;
            const hora = document.getElementById('eventTime').value;
            const descricao = document.getElementById('eventDescription').value.trim();
            
            if (!titulo || !data) {
                showNotification('Preencha pelo menos o título e a data!');
                return;
            }
            
            try {
                const response = await fetch('salvar_agendamento.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        titulo,
                        data,
                        hora,
                        descricao
                    })
                });
                
                const result = await response.json();
                if (result.success) {
                    showNotification('Agendamento adicionado com sucesso!');
                    document.getElementById('eventTitle').value = '';
                    document.getElementById('eventDate').value = '';
                    document.getElementById('eventTime').value = '';
                    document.getElementById('eventDescription').value = '';
                    carregarAgendamentos();
                    renderCalendar();
                } else {
                    showNotification('Erro ao adicionar agendamento: ' + result.message);
                }
            } catch (error) {
                console.error('Erro:', error);
                showNotification('Erro ao adicionar agendamento');
            }
        }

        async function carregarAgendamentos() {
            try {
                const response = await fetch(`carregar_agendamentos.php?mes=${currentCalendarMonth}&ano=${currentCalendarYear}`);
                const agendamentos = await response.json();
                
                // Marcar dias com agendamentos no calendário
                agendamentos.forEach(ag => {
                    const dayElement = document.querySelector(`.calendar-day[data-date="${ag.data_agendamento}"]`);
                    if (dayElement && !dayElement.classList.contains('today')) {
                        dayElement.style.background = 'rgba(102, 126, 234, 0.2)';
                        dayElement.style.borderColor = 'var(--primary-color)';
                    } else if (dayElement && dayElement.classList.contains('today')) {
                        dayElement.style.borderColor = 'rgba(255, 255, 255, 0.5)';
                        dayElement.style.borderWidth = '3px';
                    }
                });
                
                // Listar agendamentos
                const listContainer = document.getElementById('agendamentosList');
                if (agendamentos.length === 0) {
                    listContainer.innerHTML = '<p style="text-align: center; color: var(--text-secondary); padding: 1rem;">Nenhum agendamento para este mês</p>';
                } else {
                    listContainer.innerHTML = agendamentos.map(ag => `
                        <div style="background: var(--bg-secondary); padding: 1rem; border-radius: 10px; margin-bottom: 0.75rem; border-left: 4px solid var(--primary-color);">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div style="flex: 1;">
                                    <div style="font-weight: bold; margin-bottom: 0.25rem; color: var(--primary-color);">${ag.titulo}</div>
                                    <div style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                        <i class="fas fa-calendar"></i> ${new Date(ag.data_agendamento).toLocaleDateString('pt-BR')}
                                        ${ag.hora_agendamento ? ` <i class="fas fa-clock"></i> ${ag.hora_agendamento}` : ''}
                                    </div>
                                    ${ag.descricao ? `<div style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.5rem;">${ag.descricao}</div>` : ''}
                                </div>
                                <button onclick="deletarAgendamento(${ag.id})" style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0.25rem; margin-left: 0.5rem;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('');
                }
            } catch (error) {
                console.error('Erro ao carregar agendamentos:', error);
            }
        }

        async function deletarAgendamento(id) {
            if (!confirm('Tem certeza que deseja deletar este agendamento?')) {
                return;
            }
            
            try {
                const response = await fetch('deletar_agendamento.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id })
                });
                
                const result = await response.json();
                if (result.success) {
                    showNotification('Agendamento deletado com sucesso!');
                    carregarAgendamentos();
                    renderCalendar();
                } else {
                    showNotification('Erro ao deletar agendamento');
                }
            } catch (error) {
                console.error('Erro:', error);
                showNotification('Erro ao deletar agendamento');
            }
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeSettings();
            }
        });

        // Inicialização
        document.addEventListener('DOMContentLoaded', initializeApp);
    </script>
</body>
</html>