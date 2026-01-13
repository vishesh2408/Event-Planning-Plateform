{{-- @props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600']) }}>
        {{ $status }}
    </div>
@endif --}}







@props(['status'])

@if ($status)
    <!-- status component styles removed; convert to Tailwind utility classes in markup -->
    <div class="status-message-card" id="statusMessageCard">
        <div class="status-message-text">
            {{ $status }}
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const statusMessageCard = document.getElementById('statusMessageCard');
            if (statusMessageCard) {
                statusMessageCard.addEventListener('click', () => {
                    statusMessageCard.classList.add('hidden');
                    setTimeout(() => {
                        statusMessageCard.remove();
                    }, 200);
                });
            }
        });
    </script>
@endif
