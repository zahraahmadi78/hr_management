// Custom Chart JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects and interactions for the custom chart
    const chartBars = document.querySelectorAll('.chart-bar');
    
    chartBars.forEach(bar => {
        bar.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.15)';
        });
        
        bar.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
            this.style.boxShadow = 'none';
        });
    });
    
    // Add click events for chart bars (optional)
    chartBars.forEach(bar => {
        bar.addEventListener('click', function() {
            const tooltip = this.querySelector('.chart-tooltip');
            if (tooltip) {
                console.log('Clicked:', tooltip.textContent);
                // You can add custom click functionality here
            }
        });
    });
});

// Calendar JavaScript
class Calendar {
    constructor() {
        this.currentDate = new Date();
        this.selectedDate = new Date();
        this.init();
    }

    init() {
        this.renderCalendar();
        this.setupEventListeners();
        this.updateSelectedDate();
    }

    renderCalendar() {
        const year = this.currentDate.getFullYear();
        const month = this.currentDate.getMonth();
        
        // Update title
        const title = document.getElementById('calendarTitle');
        if (title) {
            title.textContent = new Date(year, month).toLocaleDateString('en-US', { 
                month: 'long', 
                year: 'numeric' 
            });
        }

        // Get first day of month and number of days
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        // Generate calendar HTML
        let calendarHTML = '';
        let dayCount = 1;
        let nextMonthDay = 1;

        // Calculate weeks needed
        const totalDays = firstDay + daysInMonth;
        const weeks = Math.ceil(totalDays / 7);

        for (let week = 0; week < weeks; week++) {
            calendarHTML += '<div class="calendar-week">';
            
            for (let day = 0; day < 7; day++) {
                if (week === 0 && day < firstDay) {
                    // Previous month days
                    const prevDay = daysInPrevMonth - firstDay + day + 1;
                    calendarHTML += `<div class="calendar-day text-muted">${prevDay}</div>`;
                } else if (dayCount <= daysInMonth) {
                    // Current month days
                    const isToday = this.isToday(year, month, dayCount);
                    const isSelected = this.isSelected(year, month, dayCount);
                    const hasEvent = this.hasEvent(year, month, dayCount);
                    
                    let classes = 'calendar-day';
                    if (isToday) classes += ' bg-primary text-white';
                    if (isSelected && !isToday) classes += ' bg-light';
                    if (hasEvent) classes += ' has-event';
                    
                    calendarHTML += `<div class="${classes}" data-date="${year}-${String(month + 1).padStart(2, '0')}-${String(dayCount).padStart(2, '0')}">${dayCount}</div>`;
                    dayCount++;
                } else {
                    // Next month days
                    calendarHTML += `<div class="calendar-day text-muted">${nextMonthDay}</div>`;
                    nextMonthDay++;
                }
            }
            
            calendarHTML += '</div>';
        }

        // Update calendar body
        const calendarBody = document.getElementById('calendarBody');
        if (calendarBody) {
            calendarBody.innerHTML = calendarHTML;
        }

        // Add click events to calendar days
        this.addCalendarDayEvents();
    }

    setupEventListeners() {
        const prevBtn = document.getElementById('prevMonth');
        const nextBtn = document.getElementById('nextMonth');

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                this.currentDate.setMonth(this.currentDate.getMonth() - 1);
                this.renderCalendar();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                this.currentDate.setMonth(this.currentDate.getMonth() + 1);
                this.renderCalendar();
            });
        }
    }

    addCalendarDayEvents() {
        const calendarDays = document.querySelectorAll('.calendar-day');
        
        calendarDays.forEach(day => {
            day.addEventListener('click', (e) => {
                // Remove previous selection
                document.querySelectorAll('.calendar-day').forEach(d => {
                    d.classList.remove('bg-light', 'border', 'border-primary');
                });

                // Add selection to clicked day
                if (!day.classList.contains('bg-primary')) {
                    day.classList.add('bg-light', 'border', 'border-primary');
                }

                // Update selected date
                const dateStr = day.getAttribute('data-date');
                if (dateStr) {
                    const [year, month, day] = dateStr.split('-');
                    this.selectedDate = new Date(year, month - 1, day);
                    this.updateSelectedDate();
                }
            });
        });
    }

    isToday(year, month, day) {
        const today = new Date();
        return today.getFullYear() === year && 
               today.getMonth() === month && 
               today.getDate() === day;
    }

    isSelected(year, month, day) {
        return this.selectedDate.getFullYear() === year && 
               this.selectedDate.getMonth() === month && 
               this.selectedDate.getDate() === day;
    }

    hasEvent(year, month, day) {
        // Sample events - you can replace this with real data
        const events = [
            '2024-12-06', '2024-12-07', '2024-12-08', '2024-12-15', '2024-12-20'
        ];
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        return events.includes(dateStr);
    }

    updateSelectedDate() {
        const selectedDateElement = document.getElementById('selectedDate');
        if (selectedDateElement) {
            const isToday = this.isToday(
                this.selectedDate.getFullYear(),
                this.selectedDate.getMonth(),
                this.selectedDate.getDate()
            );
            
            if (isToday) {
                selectedDateElement.textContent = 'Today';
            } else {
                selectedDateElement.textContent = this.selectedDate.toLocaleDateString('en-US', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            }
        }

        // Update schedule items based on selected date
        this.updateScheduleItems();
    }

    updateScheduleItems() {
        const scheduleItems = document.getElementById('scheduleItems');
        if (!scheduleItems) return;

        // Sample schedule data - you can replace this with real data
        const schedules = {
            '2024-12-06': [
                { time: '09:30', title: 'UI/UX Designer', desc: 'Practical Task Review' },
                { time: '12:00', title: 'Magento Developer', desc: 'Resume Review' },
                { time: '01:30', title: 'Sales Manager', desc: 'Final HR Round' }
            ],
            '2024-12-07': [
                { time: '09:30', title: 'Front end Developer', desc: 'Practical Task Review' },
                { time: '11:00', title: 'React JS', desc: 'TL Meeting' }
            ],
            '2024-12-08': [
                { time: '10:00', title: 'Project Review', desc: 'Weekly Standup' },
                { time: '02:00', title: 'Client Meeting', desc: 'Requirements Discussion' }
            ]
        };

        const dateStr = this.selectedDate.toISOString().split('T')[0];
        const daySchedule = schedules[dateStr] || [];

        if (daySchedule.length === 0) {
            scheduleItems.innerHTML = '<div class="text-muted small">No events scheduled for this day</div>';
        } else {
            scheduleItems.innerHTML = daySchedule.map(item => `
                <div class="d-flex align-items-start mb-2 schedule-item">
                    <span class="fw-bold me-2 small">${item.time}</span>
                    <div class="flex-grow-1">
                        <div class="fw-bold small">${item.title}</div>
                        <div class="text-muted small">${item.desc}</div>
                    </div>
                </div>
            `).join('');
        }
    }
}

// Initialize calendar when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize calendar
    window.calendar = new Calendar();
});

// Theme toggle functionality is now handled by theme-manager.js
// The existing buttons will work with the new theme manager 