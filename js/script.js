// View Entry - NO MORE formatDate()
function viewEntry(entry) {
    document.getElementById('viewTitle').textContent = entry.title;
    
    // Use pre-formatted date from PHP
    document.getElementById('viewDate').innerHTML = `<i class="far fa-calendar"></i> ${entry.formatted_date}`;
    
    document.getElementById('viewContent').textContent = entry.content;
    
    const viewModal = new bootstrap.Modal(document.getElementById('viewEntryModal'));
    viewModal.show();
}

// Edit Entry
function editEntry(entry) {
    document.getElementById('editId').value = entry.id;
    document.getElementById('editTitle').value = entry.title;
    document.getElementById('editContent').value = entry.content;
    
    const editModal = new bootstrap.Modal(document.getElementById('editEntryModal'));
    editModal.show();
}
// Delete Entry - CUSTOMIZED NOTIFICATIONS
function deleteEntry(id) {
    Swal.fire({
        title: 'Delete this entry? 🗑️',
        html: '<p style="font-family: \'Patrick Hand\', cursive; font-size: 1.2rem; color: #666;">You won\'t be able to get it back!</p>',
        icon: 'warning',
        iconColor: '#fab1a0',
        showCancelButton: true,
        confirmButtonColor: '#ff6b9d',
        cancelButtonColor: '#95a5a6',
        confirmButtonText: '✓ Yes, delete it!',
        cancelButtonText: '✕ Cancel',
        background: '#fffef7',
        customClass: {
            popup: 'diary-popup',
            title: 'diary-title',
            confirmButton: 'diary-button',
            cancelButton: 'diary-button'
        },
        showClass: {
            popup: 'animate__animated animate__bounceIn'
        },
        hideClass: {
            popup: 'animate__animated animate__bounceOut'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Send delete request
            fetch('./includes/delete.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id=' + id
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Deleted! 🎉',
                        html: '<p style="font-family: \'Patrick Hand\', cursive; font-size: 1.2rem; color: #666;">Your journal entry has been deleted.</p>',
                        icon: 'success',
                        iconColor: '#55efc4',
                        confirmButtonColor: '#ff6b9d',
                        confirmButtonText: 'Okay! ✨',
                        background: '#fffef7',
                        customClass: {
                            popup: 'diary-popup',
                            title: 'diary-title',
                            confirmButton: 'diary-button'
                        },
                        showClass: {
                            popup: 'animate__animated animate__tada'
                        },
                        timer: 2000,
                        timerProgressBar: true
                    }).then(() => {
                        // Reload without URL parameters
                        window.location.href = window.location.pathname;
                    });
                } else {
                    Swal.fire({
                        title: 'Oops! 😕',
                        html: '<p style="font-family: \'Patrick Hand\', cursive; font-size: 1.2rem; color: #666;">Something went wrong. Try again!</p>',
                        icon: 'error',
                        iconColor: '#fab1a0',
                        confirmButtonColor: '#ff6b9d',
                        confirmButtonText: 'Okay',
                        background: '#fffef7',
                        customClass: {
                            popup: 'diary-popup',
                            title: 'diary-title',
                            confirmButton: 'diary-button'
                        }
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error! ❌',
                    html: '<p style="font-family: \'Patrick Hand\', cursive; font-size: 1.2rem; color: #666;">Something went wrong!</p>',
                    icon: 'error',
                    iconColor: '#fab1a0',
                    confirmButtonColor: '#ff6b9d',
                    confirmButtonText: 'Okay',
                    background: '#fffef7',
                    customClass: {
                        popup: 'diary-popup',
                        title: 'diary-title',
                        confirmButton: 'diary-button'
                    }
                });
            });
        }
    });
}

// Format Date
// Format Date - FIXED VERSION
function formatDate(dateString) {
    // Handle null or undefined
    if (!dateString) {
        return 'No date';
    }
    
    // Replace space with 'T' for better JavaScript parsing
    // Changes "2025-02-16 14:30:00" to "2025-02-16T14:30:00"
    const normalizedDate = dateString.replace(' ', 'T');
    
    // Try to create a date object
    const date = new Date(normalizedDate);
    
    // Check if date is valid
    if (isNaN(date.getTime())) {
        // If still invalid, try parsing manually
        const parts = dateString.split(/[- :]/);
        const year = parseInt(parts[0]);
        const month = parseInt(parts[1]) - 1; // Months are 0-indexed
        const day = parseInt(parts[2]);
        
        const manualDate = new Date(year, month, day);
        
        if (isNaN(manualDate.getTime())) {
            return 'Invalid date';
        }
        
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return manualDate.toLocaleDateString('en-US', options);
    }
    
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('en-US', options);
}
// Success Messages - CUSTOMIZED
window.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('success')) {
        const success = urlParams.get('success');
        let title = '';
        let message = '';
        let emoji = '';
        
        switch(success) {
            case 'created':
                title = 'Entry Saved!';
                message = 'Your new journal entry has been saved! ✨';
                emoji = '📝';
                break;
            case 'updated':
                title = 'Entry Updated!';
                message = 'Your journal entry has been updated! 🎉';
                emoji = '✏️';
                break;
        }
        
        if (title) {
            Swal.fire({
                title: emoji + ' ' + title,
                html: '<p style="font-family: \'Patrick Hand\', cursive; font-size: 1.2rem; color: #666;">' + message + '</p>',
                icon: 'success',
                iconColor: '#55efc4',
                confirmButtonColor: '#ff6b9d',
                confirmButtonText: 'Yay! 💕',
                background: '#fffef7',
                customClass: {
                    popup: 'diary-popup',
                    title: 'diary-title',
                    confirmButton: 'diary-button'
                },
                showClass: {
                    popup: 'animate__animated animate__bounceIn'
                },
                timer: 2500,
                timerProgressBar: true
            });
            
            // Clear URL parameters to prevent message on refresh
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    }
});