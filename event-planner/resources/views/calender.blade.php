@extends('layouts.app')

@section('title', 'Calendar')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Calendar</h1>
        <div class="flex items-center gap-3">
            <button id="prev-month" class="px-3 py-2 bg-white dark:bg-gray-700 border rounded text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-600">
                <i class="bi bi-chevron-left"></i>
            </button>
            <span id="current-month" class="text-lg font-medium text-gray-900 dark:text-white">January 2024</span>
            <button id="next-month" class="px-3 py-2 bg-white dark:bg-gray-700 border rounded text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-600">
                <i class="bi bi-chevron-right"></i>
            </button>
            <button id="today" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Today
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <div class="lg:col-span-3">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <!-- Calendar Header -->
                <div class="grid grid-cols-7 bg-gray-50 dark:bg-gray-700 p-4">
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-300">Sun</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-300">Mon</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-300">Tue</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-300">Wed</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-300">Thu</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-300">Fri</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-300">Sat</div>
                </div>
                
                <!-- Calendar Grid -->
                <div id="calendar-grid" class="grid grid-cols-7 gap-1 p-4">
                    <!-- Calendar days will be populated by JavaScript -->
                </div>
            </div>
        </div>
        
        <div class="space-y-6">
            <!-- Add Event Form -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Add New Event</h3>
                <form id="add-event-form" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Event Title</label>
                        <input type="text" id="event-title" class="form-input w-full" placeholder="Enter event title">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date</label>
                        <input type="date" id="event-date" class="form-input w-full">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Time</label>
                        <input type="time" id="event-time" class="form-input w-full">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                        <select id="event-type" class="form-select w-full">
                            <option value="meeting">Meeting</option>
                            <option value="wedding">Wedding</option>
                            <option value="birthday">Birthday</option>
                            <option value="conference">Conference</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                        <textarea id="event-description" class="form-input w-full" rows="3" placeholder="Event description"></textarea>
                    </div>
                    <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Add Event
                    </button>
                </form>
            </div>

            <!-- Upcoming Events -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Upcoming Events</h3>
                <div id="upcoming-events" class="space-y-3">
                    @forelse($upcomingEvents ?? collect() as $event)
                    <div class="flex items-start p-3 bg-gray-50 dark:bg-gray-700 rounded">
                        <div class="flex-shrink-0 w-2 h-2 bg-indigo-500 rounded-full mt-2 mr-3"></div>
                        <div class="flex-1">
                            <div class="font-medium text-gray-900 dark:text-white">{{ $event->title ?? $event->name }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-300">
                                {{ optional($event->event_date)->format('M d, Y') ?? '-' }} • 
                                {{ optional($event->event_time)->format('h:i A') ?? '-' }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-gray-500 dark:text-gray-400">
                        No upcoming events
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Calendar Legend -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Event Types</h3>
                <div class="space-y-2">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-indigo-500 rounded mr-2"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Meeting</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-green-500 rounded mr-2"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Wedding</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-yellow-500 rounded mr-2"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Birthday</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-500 rounded mr-2"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Conference</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-purple-500 rounded mr-2"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Other</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Details Modal -->
    <div id="event-modal" class="modal hidden">
        <div class="modal-content">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modal-title" class="text-xl font-semibold text-gray-900 dark:text-white"></h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div id="modal-content" class="space-y-3">
                    <!-- Content will be populated by JavaScript -->
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <a id="view-event-btn" href="#" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        View Event
                    </a>
                    <a id="edit-event-btn" href="#" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calendar functionality
    let currentDate = new Date();
    let currentMonth = currentDate.getMonth();
    let currentYear = currentDate.getFullYear();
    
    // Event data (in a real app, this would come from an API)
    let events = [
        { id: 1, title: 'Team Meeting', date: new Date(currentYear, currentMonth, 15), time: '10:00 AM', type: 'meeting', description: 'Weekly team meeting' },
        { id: 2, title: 'Client Presentation', date: new Date(currentYear, currentMonth, 20), time: '2:00 PM', type: 'meeting', description: 'Presentation to client' },
        { id: 3, title: 'Sarah\'s Birthday', date: new Date(currentYear, currentMonth, 25), time: '6:00 PM', type: 'birthday', description: 'Sarah\'s birthday party' },
        { id: 4, title: 'Conference', date: new Date(currentYear, currentMonth, 28), time: '9:00 AM', type: 'conference', description: 'Annual industry conference' }
    ];

    // Initialize calendar
    renderCalendar(currentMonth, currentYear);
    
    // Navigation buttons
    document.getElementById('prev-month').addEventListener('click', function() {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar(currentMonth, currentYear);
    });
    
    document.getElementById('next-month').addEventListener('click', function() {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar(currentMonth, currentYear);
    });
    
    document.getElementById('today').addEventListener('click', function() {
        const today = new Date();
        currentMonth = today.getMonth();
        currentYear = today.getFullYear();
        renderCalendar(currentMonth, currentYear);
    });
    
    // Add event form
    document.getElementById('add-event-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const title = document.getElementById('event-title').value;
        const date = document.getElementById('event-date').value;
        const time = document.getElementById('event-time').value;
        const type = document.getElementById('event-type').value;
        const description = document.getElementById('event-description').value;
        
        if (title && date) {
            const eventDate = new Date(date);
            events.push({
                id: events.length + 1,
                title: title,
                date: eventDate,
                time: time,
                type: type,
                description: description
            });
            
            // Re-render calendar to show new event
            renderCalendar(currentMonth, currentYear);
            
            // Reset form
            this.reset();
        }
    });
    
    // Modal functionality
    document.getElementById('close-modal').addEventListener('click', function() {
        document.getElementById('event-modal').classList.add('hidden');
    });
    
    // Render calendar function
    function renderCalendar(month, year) {
        // Update month display
        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        document.getElementById('current-month').textContent = `${monthNames[month]} ${year}`;
        
        const calendarGrid = document.getElementById('calendar-grid');
        calendarGrid.innerHTML = '';
        
        // Get first day of month and number of days
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const daysInMonth = lastDay.getDate();
        
        // Get day of week for first day (0 = Sunday, 1 = Monday, etc.)
        const firstDayOfWeek = firstDay.getDay();
        
        // Add empty cells for days before the first day of the month
        for (let i = 0; i < firstDayOfWeek; i++) {
            const emptyCell = document.createElement('div');
            emptyCell.className = 'h-24 bg-gray-50 dark:bg-gray-700/50 rounded';
            calendarGrid.appendChild(emptyCell);
        }
        
        // Add cells for each day of the month
        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const dayCell = document.createElement('div');
            dayCell.className = 'h-24 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded p-2 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors';
            
            // Add date number
            const dateNumber = document.createElement('div');
            dateNumber.className = 'text-sm font-medium text-gray-900 dark:text-white';
            dateNumber.textContent = day;
            
            // Check if today
            const today = new Date();
            if (date.toDateString() === today.toDateString()) {
                dateNumber.classList.add('bg-indigo-500', 'text-white', 'w-6', 'h-6', 'rounded-full', 'flex', 'items-center', 'justify-center');
            }
            
            dayCell.appendChild(dateNumber);
            
            // Add events for this day
            const dayEvents = events.filter(event => 
                event.date.getDate() === day && 
                event.date.getMonth() === month && 
                event.date.getFullYear() === year
            );
            
            if (dayEvents.length > 0) {
                const eventsContainer = document.createElement('div');
                eventsContainer.className = 'mt-1 space-y-1 max-h-16 overflow-y-auto';
                
                dayEvents.forEach(event => {
                    const eventElement = document.createElement('div');
                    eventElement.className = `text-xs px-1 py-0.5 rounded truncate ${
                        event.type === 'meeting' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-200' :
                        event.type === 'wedding' ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-200' :
                        event.type === 'birthday' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-200' :
                        event.type === 'conference' ? 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-200' :
                        'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-200'
                    }`;
                    eventElement.textContent = event.title;
                    eventElement.addEventListener('click', (e) => {
                        e.stopPropagation();
                        showEventDetails(event);
                    });
                    eventsContainer.appendChild(eventElement);
                });
                
                dayCell.appendChild(eventsContainer);
            }
            
            // Add click event to show date details
            dayCell.addEventListener('click', function() {
                showDateDetails(date, dayEvents);
            });
            
            calendarGrid.appendChild(dayCell);
        }
    }
    
    // Show event details in modal
    function showEventDetails(event) {
        document.getElementById('modal-title').textContent = event.title;
        document.getElementById('modal-content').innerHTML = `
            <div class="flex items-center text-sm text-gray-600 dark:text-gray-300 mb-2">
                <i class="bi bi-calendar-event mr-2"></i>
                ${event.date.toLocaleDateString()}
            </div>
            <div class="flex items-center text-sm text-gray-600 dark:text-gray-300 mb-2">
                <i class="bi bi-clock mr-2"></i>
                ${event.time || 'All day'}
            </div>
            <div class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                <strong>Type:</strong> ${event.type.charAt(0).toUpperCase() + event.type.slice(1)}
            </div>
            <div class="text-sm text-gray-600 dark:text-gray-300">
                <strong>Description:</strong> ${event.description || 'No description'}
            </div>
        `;
        document.getElementById('view-event-btn').href = `/events/${event.id}`;
        document.getElementById('edit-event-btn').href = `/events/${event.id}/edit`;
        document.getElementById('event-modal').classList.remove('hidden');
    }
    
    // Show date details
    function showDateDetails(date, dayEvents) {
        if (dayEvents.length > 0) {
            // If there are events, show the first one
            showEventDetails(dayEvents[0]);
        } else {
            // If no events, show date details
            document.getElementById('modal-title').textContent = date.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            document.getElementById('modal-content').innerHTML = `
                <div class="text-center py-4 text-gray-500 dark:text-gray-400">
                    <i class="bi bi-calendar-plus text-4xl mb-2"></i>
                    <p>No events scheduled for this day.</p>
                    <p class="mt-2">
                        <button id="add-event-today" class="inline-flex items-center px-3 py-1 bg-indigo-600 text-white rounded text-sm">
                            <i class="bi bi-plus mr-1"></i> Add Event
                        </button>
                    </p>
                </div>
            `;
            
            // Add event for today functionality
            setTimeout(() => {
                document.getElementById('add-event-today').addEventListener('click', function() {
                    document.getElementById('event-date').value = date.toISOString().split('T')[0];
                    document.getElementById('event-modal').classList.add('hidden');
                    document.getElementById('event-title').focus();
                });
            }, 100);
            
            document.getElementById('view-event-btn').href = '#';
            document.getElementById('edit-event-btn').href = '#';
            document.getElementById('view-event-btn').parentElement.style.display = 'none';
            document.getElementById('event-modal').classList.remove('hidden');
        }
    }
});
</script>
@endsection