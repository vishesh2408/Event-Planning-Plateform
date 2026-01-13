@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-8">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">Welcome, {{ Auth::user()->name }}</h1>
    <div class="flex items-center gap-3">
      <a href="{{ route('events.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded shadow-sm hover:bg-indigo-700">Create Event</a>
      <a href="{{ route('events.index') }}" class="inline-flex items-center px-4 py-2 bg-white border rounded text-gray-700 hover:bg-gray-50">All Events</a>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="p-4 bg-white rounded-lg shadow">
      <div class="text-sm text-gray-500">Total Events</div>
      <div class="mt-2 text-2xl font-bold text-gray-800">{{ $totalEvents }}</div>
    </div>
    <div class="p-4 bg-white rounded-lg shadow">
      <div class="text-sm text-gray-500">Total Budget</div>
      <div class="mt-2 text-2xl font-bold text-gray-800">₹{{ number_format($totalBudget, 2) }}</div>
    </div>
    <div class="p-4 bg-white rounded-lg shadow">
      <div class="text-sm text-gray-500">Upcoming</div>
      <div class="mt-2">
        @if($upcomingEvents->count())
          <ul class="space-y-2">
            @foreach($upcomingEvents as $ev)
              <li class="flex items-center justify-between">
                <a class="text-gray-700 hover:underline" href="{{ route('events.show', $ev->id) }}">{{ $ev->title ?? $ev->name }}</a>
                <span class="text-sm text-gray-500">{{ optional($ev->event_date)->format('M j, Y') ?? '-' }}</span>
              </li>
            @endforeach
          </ul>
        @else
          <div class="text-sm text-gray-500">No upcoming events.</div>
        @endif
      </div>
    </div>
  </div>

  <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="col-span-2 bg-white rounded-lg shadow p-5">
      <h3 class="text-lg font-medium text-gray-800">Recent Events</h3>
      <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Name</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Date</th>
              <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Budget (₹)</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-100">
            @forelse($recentEvents as $ev)
              <tr>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $ev->title ?? $ev->name }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ optional($ev->event_date)->format('Y-m-d') ?? '-' }}</td>
                <td class="px-4 py-3 text-sm text-right text-gray-700">{{ isset($ev->budget) ? number_format($ev->budget) : '-' }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="px-4 py-3 text-sm text-gray-500">No recent events.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow p-5">
      <h3 class="text-lg font-medium text-gray-800">Budget Distribution</h3>
      <div class="mt-4">
        <canvas id="budgetChart" height="220"></canvas>
      </div>
    </div>
  </div>

  <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-5">
      <h3 class="text-lg font-medium text-gray-800">Event Type Distribution</h3>
      <div class="mt-4">
        <canvas id="eventTypeChart"></canvas>
      </div>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
      <h3 class="text-lg font-medium text-gray-800">Monthly Events Trend</h3>
      <div class="mt-4">
        <canvas id="monthlyTrendChart" height="180"></canvas>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Budget chart
  (function(){
    const ctx = document.getElementById('budgetChart')?.getContext('2d');
    if (!ctx) return;
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(99,102,241,0.9)');
    gradient.addColorStop(1, 'rgba(99,102,241,0.3)');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: {!! json_encode($eventNames) !!},
        datasets: [{ label: 'Budget (₹)', data: {!! json_encode($eventBudgets) !!}, backgroundColor: gradient }]
      },
      options: { scales: { y: { beginAtZero: true } } }
    });
  })();

  // Event type
  (function(){
    const el = document.getElementById('eventTypeChart');
    if (!el) return;
    new Chart(el, { type: 'pie', data: { labels: {!! json_encode($eventTypeLabels) !!}, datasets:[{ data: {!! json_encode($eventTypeCounts) !!}, backgroundColor: ['#0d6efd','#20c997','#ffc107','#dc3545','#6f42c1'] }] } });
  })();

  // Monthly trend
  (function(){
    const el = document.getElementById('monthlyTrendChart');
    if (!el) return;
    new Chart(el, { type: 'line', data: { labels: {!! json_encode($months) !!}, datasets:[{ label:'Events', data: {!! json_encode($monthlyEventCounts) !!}, borderColor:'#0d6efd', tension:0.3 }] }, options:{ responsive:true } });
  })();
</script>
@endsection
