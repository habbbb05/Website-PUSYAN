document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    
    // Tentukan path events berdasarkan halaman
    const isAdmin = window.location.pathname.includes('/admin/');
    const eventsPath = isAdmin ? '../admin/kalender_data.php' : '../user/kalender_data.php';

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        height: 'auto',
        eventMaxStack: 1, // Mencegah event menumpuk

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        events: eventsPath,

        eventDisplay: 'block',
        displayEventTime: true,
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },

        // Event click untuk modal detail
        eventClick: function(info) {
            const event = info.event;
            const modal = document.getElementById('eventDetailModal');
            
            document.getElementById('modalTitle').textContent = event.title;
            document.getElementById('modalJenis').textContent = event.extendedProps.jenis || '-';
            document.getElementById('modalItem').textContent = event.extendedProps.nama_item || '-';
            document.getElementById('modalUser').textContent = event.extendedProps.username || '-';
            document.getElementById('modalTanggal').textContent = 
                event.extendedProps.tanggal_pinjam + ' - ' + event.extendedProps.tanggal_kembali;
            document.getElementById('modalJam').textContent = 
                (event.extendedProps.jam_pinjam || '-') + ' - ' + (event.extendedProps.jam_kembali || '-');
            document.getElementById('modalStatus').textContent = event.extendedProps.status || '-';
            document.getElementById('modalKeterangan').textContent = event.extendedProps.keterangan || '-';
            
            // Set badge color berdasarkan status
            const statusBadge = document.getElementById('modalStatusBadge');
            const status = (event.extendedProps.status || '').toLowerCase();
            statusBadge.className = 'badge ';
            if (status === 'menunggu') statusBadge.className += 'bg-warning';
            else if (status === 'disetujui') statusBadge.className += 'bg-success';
            else if (status === 'dipinjam') statusBadge.className += 'bg-primary';
            else statusBadge.className += 'bg-secondary';
            
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        },

        eventDidMount: function(info) {
            // Styling event agar tidak menumpuk
            info.el.style.fontSize = '11px';
            info.el.style.fontWeight = '600';
            info.el.style.textAlign = 'left';
            info.el.style.padding = '2px 4px';
            info.el.style.cursor = 'pointer';
            info.el.style.whiteSpace = 'nowrap';
            info.el.style.overflow = 'hidden';
            info.el.style.textOverflow = 'ellipsis';
            
            // Tooltip dengan detail
            info.el.setAttribute('title', 
                info.event.title + '\n' +
                'Jenis: ' + (info.event.extendedProps.jenis || '-') + '\n' +
                'Item: ' + (info.event.extendedProps.nama_item || '-') + '\n' +
                'User: ' + (info.event.extendedProps.username || '-')
            );
        }
    });

    calendar.render();

    // REALTIME UPDATE setiap 5 detik
    setInterval(() => {
        calendar.refetchEvents();
    }, 5000);
});