<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto py-8">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">Welcome, <?php echo e(Auth::user()->name); ?></h1>
    <div class="flex items-center gap-3">
      <a href="<?php echo e(route('events.create')); ?>" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded shadow-sm hover:bg-indigo-700">Create Event</a>
      <a href="<?php echo e(route('events.index')); ?>" class="inline-flex items-center px-4 py-2 bg-white border rounded text-gray-700 hover:bg-gray-50">All Events</a>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="p-4 bg-white rounded-lg shadow">
      <div class="text-sm text-gray-500">Total Events</div>
      <div class="mt-2 text-2xl font-bold text-gray-800"><?php echo e($totalEvents); ?></div>
    </div>
    <div class="p-4 bg-white rounded-lg shadow">
      <div class="text-sm text-gray-500">Total Budget</div>
      <div class="mt-2 text-2xl font-bold text-gray-800">₹<?php echo e(number_format($totalBudget, 2)); ?></div>
    </div>
    <div class="p-4 bg-white rounded-lg shadow">
      <div class="text-sm text-gray-500">Upcoming</div>
      <div class="mt-2">
        <?php if($upcomingEvents->count()): ?>
          <ul class="space-y-2">
            <?php $__currentLoopData = $upcomingEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li class="flex items-center justify-between">
                <a class="text-gray-700 hover:underline" href="<?php echo e(route('events.show', $ev->id)); ?>"><?php echo e($ev->title ?? $ev->name); ?></a>
                <span class="text-sm text-gray-500"><?php echo e(optional($ev->event_date)->format('M j, Y') ?? '-'); ?></span>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        <?php else: ?>
          <div class="text-sm text-gray-500">No upcoming events.</div>
        <?php endif; ?>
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
            <?php $__empty_1 = true; $__currentLoopData = $recentEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($ev->title ?? $ev->name); ?></td>
                <td class="px-4 py-3 text-sm text-gray-500"><?php echo e(optional($ev->event_date)->format('Y-m-d') ?? '-'); ?></td>
                <td class="px-4 py-3 text-sm text-right text-gray-700"><?php echo e(isset($ev->budget) ? number_format($ev->budget) : '-'); ?></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr><td colspan="3" class="px-4 py-3 text-sm text-gray-500">No recent events.</td></tr>
            <?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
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
        labels: <?php echo json_encode($eventNames); ?>,
        datasets: [{ label: 'Budget (₹)', data: <?php echo json_encode($eventBudgets); ?>, backgroundColor: gradient }]
      },
      options: { scales: { y: { beginAtZero: true } } }
    });
  })();

  // Event type
  (function(){
    const el = document.getElementById('eventTypeChart');
    if (!el) return;
    new Chart(el, { type: 'pie', data: { labels: <?php echo json_encode($eventTypeLabels); ?>, datasets:[{ data: <?php echo json_encode($eventTypeCounts); ?>, backgroundColor: ['#0d6efd','#20c997','#ffc107','#dc3545','#6f42c1'] }] } });
  })();

  // Monthly trend
  (function(){
    const el = document.getElementById('monthlyTrendChart');
    if (!el) return;
    new Chart(el, { type: 'line', data: { labels: <?php echo json_encode($months); ?>, datasets:[{ label:'Events', data: <?php echo json_encode($monthlyEventCounts); ?>, borderColor:'#0d6efd', tension:0.3 }] }, options:{ responsive:true } });
  })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/dashboard.blade.php ENDPATH**/ ?>