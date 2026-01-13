// seating.js
// Vanilla JS controller for the seating arrangements page.
// Relies on `window.__SEATING_DATA` injected from Blade.

(function(){
    class SeatingBoard {
        constructor(root){
            this.root = root;
            this.data = window.__SEATING_DATA || {};
            this.eventId = this.data.eventId || null;
            this.assignEndpoint = this.data.assignEndpoint || null;
            this.capacity = this.data.capacity || parseInt(root.getAttribute('data-seat-capacity'), 10) || 12;
            this.draggedGuest = null;
            this.guestList = root.querySelector('[data-guest-list]');
            this.emptyState = root.querySelector('[data-guest-empty]');
            this.seats = Array.from(root.querySelectorAll('[data-seat-id]'));
            this.bindEvents();
            this.updateGuestState();
        }

        bindEvents(){
            if (this.guestList){
                this.guestList.addEventListener('dragstart', (event) => this.handleGuestDragStart(event));
                this.guestList.addEventListener('dragend', () => this.handleGuestDragEnd());
            }

            this.seats.forEach((seat) => {
                seat.addEventListener('dragover', (event) => event.preventDefault());
                seat.addEventListener('drop', (event) => this.handleDrop(event, seat));
                seat.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter'){
                        event.preventDefault();
                        this.promptAssignment(seat);
                    }
                });
            });

            this.root.addEventListener('click', (event) => {
                const trigger = event.target.closest('[data-seat-clear]');
                if (!trigger) return;
                const seatEl = trigger.closest('[data-seat-id]');
                if (seatEl){
                    this.clearSeat(seatEl);
                }
            });
        }

        handleGuestDragStart(event){
            const item = event.target.closest('[data-guest-id]');
            if (!item) return;
            const guest = this.extractGuestFromElement(item);
            if (!guest) return;
            this.draggedGuest = { ...guest, element: item };
            try {
                event.dataTransfer?.setData('text/plain', JSON.stringify({ id: guest.id, name: guest.name }));
            } catch (_) {}
        }

        handleGuestDragEnd(){
            this.draggedGuest = null;
        }

        extractGuestFromElement(element){
            if (!element) return null;
            const id = parseInt(element.getAttribute('data-guest-id'), 10);
            const name = element.getAttribute('data-guest-name') || element.textContent?.trim() || '';
            if (!id || !name) return null;
            return { id, name };
        }

        extractGuestFromSeat(seatEl){
            if (!seatEl || !seatEl.getAttribute('data-guest-id')) return null;
            return {
                id: parseInt(seatEl.getAttribute('data-guest-id'), 10),
                name: seatEl.getAttribute('data-guest-name') || ''
            };
        }

        extractGuestFromTransfer(event){
            try {
                const payload = event.dataTransfer?.getData('text/plain');
                if (!payload) return null;
                const parsed = JSON.parse(payload);
                if (parsed && parsed.id) return parsed;
            } catch (_) {}
            return null;
        }

        seatHasGuest(seatEl){
            return Boolean(seatEl?.getAttribute('data-guest-id'));
        }

        validateSeatCapacity(seatId){
            const match = (seatId || '').toString().match(/^seat-(\d+)$/i);
            if (!match) return true;
            const index = parseInt(match[1], 10);
            return index >= 1 && index <= this.capacity;
        }

        async handleDrop(event, seatEl){
            event.preventDefault();
            const guest = this.draggedGuest || this.extractGuestFromTransfer(event);
            if (!guest) return;
            const sourceElement = this.draggedGuest?.element || this.findGuestElement(guest.id);
            await this.assignGuestToSeat(seatEl, guest, sourceElement || null);
            this.draggedGuest = null;
        }

        async promptAssignment(seatEl){
            const options = this.getGuestOptions();
            if (!options.length){
                alert('No unassigned guests available');
                return;
            }
            const list = options.map((guest) => `${guest.id}: ${guest.name}`).join('\n');
            const choice = window.prompt('Enter the guest id to assign to this seat (choose from):\n' + list);
            if (!choice) return;
            const id = parseInt(choice, 10);
            const guest = options.find((candidate) => candidate.id === id);
            if (!guest){
                alert('Invalid guest id');
                return;
            }
            const sourceElement = this.findGuestElement(guest.id);
            await this.assignGuestToSeat(seatEl, guest, sourceElement || null);
        }

        getGuestOptions(){
            if (!this.guestList) return [];
            return Array.from(this.guestList.querySelectorAll('[data-guest-id]')).map((el) => this.extractGuestFromElement(el)).filter(Boolean);
        }

        findGuestElement(guestId){
            if (!this.guestList) return null;
            return this.guestList.querySelector(`[data-guest-id="${guestId}"]`);
        }

        async assignGuestToSeat(seatEl, guest, sourceElement){
            if (!seatEl || !guest) return;
            if (!this.validateSeatCapacity(seatEl.getAttribute('data-seat-id'))){
                alert('Cannot assign: seat number exceeds event capacity.');
                return;
            }
            if (this.seatHasGuest(seatEl)){
                alert('Clear this seat before assigning a new guest.');
                return;
            }

            if (sourceElement){
                sourceElement.remove();
            }

            this.setSeatGuest(seatEl, guest);
            this.updateGuestState();

            try {
                const response = await this.persistAssignment(guest.id, seatEl.getAttribute('data-seat-id'));
                if (!response.ok) throw new Error('Failed to assign seat');
            } catch (error){
                if (sourceElement && this.guestList){
                    this.guestList.appendChild(sourceElement);
                }
                this.setSeatGuest(seatEl, null);
                this.updateGuestState();
                alert('Failed to save seat. Try again.');
            }
        }

        setSeatGuest(seatEl, guest){
            const guestWrap = seatEl.querySelector('[data-seat-guest]');
            const guestName = seatEl.querySelector('[data-seat-guest-name]');
            const emptyState = seatEl.querySelector('[data-seat-empty]');
            const clearButton = seatEl.querySelector('[data-seat-clear]');

            if (guest){
                seatEl.setAttribute('data-guest-id', guest.id);
                seatEl.setAttribute('data-guest-name', guest.name);
                if (guestWrap) guestWrap.removeAttribute('hidden');
                if (guestName) guestName.textContent = guest.name;
                if (emptyState) emptyState.setAttribute('hidden', 'true');
                if (clearButton) clearButton.removeAttribute('hidden');
            } else {
                seatEl.removeAttribute('data-guest-id');
                seatEl.removeAttribute('data-guest-name');
                if (guestWrap) guestWrap.setAttribute('hidden', 'true');
                if (emptyState) emptyState.removeAttribute('hidden');
                if (clearButton) clearButton.setAttribute('hidden', 'true');
            }
        }

        async persistAssignment(guestId, seatId){
            if (!this.assignEndpoint){
                throw new Error('Missing assignment endpoint');
            }
            const token = window.getCsrfToken();
            return fetch(this.assignEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ guest_id: guestId, seat_number: seatId })
            });
        }

        async clearSeat(seatEl){
            const guest = this.extractGuestFromSeat(seatEl);
            if (!guest) return;
            this.setSeatGuest(seatEl, null);
            try {
                const response = await window.clearSeatAjax(this.eventId, seatEl.getAttribute('data-seat-id'));
                if (!response.ok) throw new Error('Failed');
                this.addGuestToList(guest);
                this.updateGuestState();
            } catch (error){
                this.setSeatGuest(seatEl, guest);
                alert('Failed to clear seat');
            }
        }

        addGuestToList(guest){
            if (!this.guestList) return;
            const existing = this.findGuestElement(guest.id);
            if (existing) return;
            const item = this.createGuestElement(guest);
            this.guestList.appendChild(item);
        }

        createGuestElement(guest){
            const li = document.createElement('li');
            li.textContent = guest.name;
            li.setAttribute('data-guest-id', guest.id);
            li.setAttribute('data-guest-name', guest.name);
            li.setAttribute('draggable', 'true');
            li.style.padding = '6px';
            li.style.borderBottom = '1px solid #f0f0f0';
            li.style.cursor = 'grab';
            return li;
        }

        updateGuestState(){
            if (!this.guestList || !this.emptyState) return;
            const hasGuests = this.guestList.querySelector('[data-guest-id]');
            if (hasGuests){
                this.guestList.removeAttribute('hidden');
                this.emptyState.setAttribute('hidden', 'true');
            }else{
                this.guestList.setAttribute('hidden', 'true');
                this.emptyState.removeAttribute('hidden');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const root = document.querySelector('[data-seating-root]');
        if (root){
            window.seatingBoard = new SeatingBoard(root);
        }

        const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
        if (confirmDeleteBtn){
            confirmDeleteBtn.addEventListener('click', () => {
                if (window._pendingDelete){
                    performTableDelete(window._pendingDelete);
                }
            });
        }
    });

    async function performTableDelete(tableId){
        const card = document.querySelector(`[data-table-card="${tableId}"]`);
        if (!card) return;
        const url = card.getAttribute('data-delete-url');
        const token = window.getCsrfToken();
        try {
            const response = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                }
            });
            if (!response.ok) throw new Error('Failed');
            card.remove();
            if (typeof window.showSnackbar === 'function'){
                window.showSnackbar('Table deleted');
            }
            window.closeDeleteModal();
        } catch (error){
            alert('Failed to delete table. Try again.');
        }
    }

    window.performTableDelete = performTableDelete;

    window.submitEditModal = async function(event){
        event.preventDefault();
        const tableId = document.getElementById('edit-table-id')?.value;
        if (!tableId){
            alert('Missing table identifier');
            return;
        }
        const card = document.querySelector(`[data-table-card="${tableId}"]`);
        if (!card){
            alert('Unable to locate the selected table');
            return;
        }
        const url = card.getAttribute('data-update-url');
        const name = document.getElementById('edit-table-name')?.value || '';
        const seats = parseInt(document.getElementById('edit-table-seats')?.value, 10) || 0;
        if (seats < 1){
            alert('Seat count must be at least 1');
            return;
        }
        const token = window.getCsrfToken();
        try {
            const response = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ name, seats_count: seats })
            });
            if (!response.ok) throw new Error('Failed');
            window.location.reload();
        } catch (error){
            alert('Failed to update table. Try again.');
        }
    };

    window.clearSeatAjax = function(eventId, seatId) {
        const tokenEl = document.querySelector('input[name="_token"]');
        const token = tokenEl ? tokenEl.value : null;
        const base = window.__SEATING_DATA && window.__SEATING_DATA.baseUrl ? window.__SEATING_DATA.baseUrl : '';
        return fetch(`${base}/events/${eventId}/seating/remove`, {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN': token},
            body: JSON.stringify({seat_number: seatId})
        });
    };

    window.getCsrfToken = function(){
        const el = document.querySelector('input[name="_token"]');
        return el ? el.value : null;
    };

    window.openEditModal = function(tableId, currentName, currentSeats) {
        const modal = document.getElementById('table-edit-modal');
        if(!modal) return;
        modal.style.display = 'flex';
        const idEl = document.getElementById('edit-table-id'); if(idEl) idEl.value = tableId;
        const nameEl = document.getElementById('edit-table-name'); if(nameEl) nameEl.value = currentName || '';
        const seatsEl = document.getElementById('edit-table-seats'); if(seatsEl) seatsEl.value = currentSeats || 8;
        setTimeout(()=>{ if(nameEl) nameEl.focus(); },50);
        attachModalHandlers('table-edit-modal','table-edit-dialog');
    };

    window.closeEditModal = function(){ const modal = document.getElementById('table-edit-modal'); if (modal) modal.style.display='none'; detachModalHandlers(); };

    window.openDeleteModal = function(tableId){ window._pendingDelete = tableId; const m = document.getElementById('table-delete-modal'); if(m) m.style.display='flex'; attachModalHandlers('table-delete-modal'); };
    window.closeDeleteModal = function(){ window._pendingDelete = null; const m = document.getElementById('table-delete-modal'); if(m) m.style.display='none'; detachModalHandlers(); };

    window.showSnackbar = function(text, onUndo){ const s = document.getElementById('undo-snackbar'); if(!s) return; const t = document.getElementById('snack-text'); if(t) t.textContent = text; s.style.display='flex'; let timer = setTimeout(()=>{ s.style.display='none'; }, 6000); const undoBtn = document.getElementById('snack-undo'); function cleanup(){ clearTimeout(timer); s.style.display='none'; undoBtn.removeEventListener('click', onClick); } function onClick(){ cleanup(); if(onUndo) onUndo(); } if(undoBtn) undoBtn.addEventListener('click', onClick); };

    window._modalKeyHandler = null;
    window.attachModalHandlers = function(modalId, dialogId) {
        const modal = document.getElementById(modalId);
        const dialog = dialogId ? document.getElementById(dialogId) : modal && (modal.querySelector('[role="dialog"]') || modal.firstElementChild);
        if (!modal || !dialog) return;
        const focusableSelector = 'a[href], area[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), button:not([disabled]), [tabindex]:not([tabindex="-1"])';
        const focusables = Array.from(dialog.querySelectorAll(focusableSelector));
        const first = focusables[0] || dialog;
        const last = focusables[focusables.length-1] || dialog;
        first.focus();

        window._modalKeyHandler = function(e) {
            if (e.key === 'Escape') { if (modalId === 'table-edit-modal') window.closeEditModal(); else if (modalId === 'table-delete-modal') window.closeDeleteModal(); return; }
            if (e.key === 'Tab') {
                if (focusables.length === 0) { e.preventDefault(); return; }
                if (e.shiftKey) { if (document.activeElement === first) { e.preventDefault(); last.focus(); } }
                else { if (document.activeElement === last) { e.preventDefault(); first.focus(); } }
            }
        };
        document.addEventListener('keydown', window._modalKeyHandler);
        modal.setAttribute('aria-hidden', 'false');
    };

    window.detachModalHandlers = function() { if (window._modalKeyHandler) { document.removeEventListener('keydown', window._modalKeyHandler); window._modalKeyHandler = null; } ['table-edit-modal','table-delete-modal'].forEach(id => { const m = document.getElementById(id); if (m) m.setAttribute('aria-hidden','true'); }); };

})();
