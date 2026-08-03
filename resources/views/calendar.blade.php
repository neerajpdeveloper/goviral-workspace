<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Workspace Calendar</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FullCalendar CSS CDN -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
    <style>
        .fc {
            --fc-border-color: rgba(51, 65, 85, 0.4);
            --fc-page-bg-color: transparent;
            --fc-neutral-bg-color: rgba(15, 23, 42, 0.4);
            --fc-today-bg-color: rgba(99, 102, 241, 0.15);
            font-size: 0.8rem;
            height: 100% !important;
        }
        .fc-toolbar {
            margin-bottom: 0.5rem !important;
        }
        .fc-toolbar-title {
            font-size: 1rem !important;
            font-weight: 800;
            background: linear-gradient(to right, #818cf8, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .fc-button {
            background: linear-gradient(135deg, #3b82f6, #6366f1) !important;
            border: none !important;
            color: #ffffff !important;
            font-size: 0.7rem !important;
            font-weight: 600 !important;
            padding: 0.3rem 0.6rem !important;
            border-radius: 0.5rem !important;
            box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3) !important;
        }
        .fc-button:hover {
            transform: translateY(-1px);
        }
        .fc-button-active {
            background: linear-gradient(135deg, #4f46e5, #9333ea) !important;
        }
        /* Weekday Header Styling */
        .fc-col-header-cell {
            background-color: rgba(30, 41, 59, 0.6);
            padding: 4px 0 !important;
        }
        .fc-col-header-cell-cushion {
            color: #cbd5e1 !important;
            text-decoration: none !important;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
        }
        /* Sunday Column Highlight */
        .fc-day-sun {
            background-color: rgba(239, 68, 68, 0.05) !important;
        }
        .fc-col-header-cell.fc-day-sun .fc-col-header-cell-cushion {
            color: #f87171 !important;
        }
        .fc-day-sun .fc-daygrid-day-number {
            color: #f87171 !important;
            font-weight: 700;
        }
        /* Normal Days & Compact Cell Sizing */
        .fc-daygrid-day-frame {
            min-height: 0 !important;
        }
        .fc-daygrid-day-number {
            color: #94a3b8 !important;
            text-decoration: none !important;
            font-weight: 600;
            padding: 4px 6px !important;
            font-size: 0.75rem;
        }
        .fc-day-today .fc-daygrid-day-number {
            background: #6366f1;
            color: #ffffff !important;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 3px;
        }
        /* Holiday Event Badge Styling */
        .fc-event {
            background: linear-gradient(135deg, #ef4444, #f97316) !important;
            border: none !important;
            border-radius: 4px !important;
            padding: 2px 4px !important;
            font-size: 0.68rem !important;
            font-weight: 600 !important;
            color: #ffffff !important;
        }
        .fc-view-harness {
            flex-grow: 1;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 h-full m-0 p-1.5 flex flex-col overflow-hidden">

    <div class="w-full h-full flex flex-col bg-gradient-to-br from-slate-900/95 via-slate-900/80 to-indigo-950/30 border border-slate-800/80 p-2.5 rounded-2xl shadow-2xl backdrop-blur-md">
        <!-- Calendar View Container -->
        <div id="calendar" class="flex-1 w-full h-full"></div>
    </div>

    <!-- FullCalendar JS CDN -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: '100%',
                handleWindowResize: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek'
                },
                // Fetching live holidays via Laravel backend route
                events: function(fetchInfo, successCallback, failureCallback) {
                    let year = fetchInfo.start.getFullYear();
                    
                    fetch(`/api/holidays/${year}`)
                        .then(response => response.json())
                        .then(data => {
                            successCallback(data);
                        })
                        .catch(error => {
                            console.error('Error fetching live holidays:', error);
                            failureCallback(error);
                        });
                }
            });
            calendar.render();
        });
    </script>
</body>
</html>